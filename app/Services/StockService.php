<?php

namespace App\Services;

use App\Models\Billet;
use App\Models\CategorieBillet;
use App\Models\Commande;
use App\Models\Evenement;
use App\Models\LigneCommande;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Gestion atomique du stock de billets (cahier des charges §4.3, §8.1).
 *
 * Invariant : tant qu'une commande est « en_attente », la quantité de
 * chacune de ses lignes est comptée dans categorie_billet.quantite_reservee.
 *  - paiement réussi  : réservé  -> vendu
 *  - expiration       : réservé  -> libéré
 *  - annulation       : réservé  -> libéré
 *
 * Toutes les méthodes DOIVENT être appelées à l'intérieur d'une
 * DB::transaction() : les verrous (lockForUpdate) ne sont tenus que
 * pendant la transaction.
 */
class StockService
{
    /** Durée de la réservation (règle proposée, ajustable). */
    public const DUREE_RESERVATION_MINUTES = 15;

    /* ------------------------------------------------------------------
     |  Réservation
     * ------------------------------------------------------------------ */

    /**
     * Réserve $quantite billets de $categorie pour $commande (verrou + test
     * de disponibilité + incrément, de façon atomique).
     */
    public function reserver(Commande $commande, int $idCategorie, int $quantite): CategorieBillet
{
    if ($quantite < 1) {
        throw ValidationException::withMessages([
            'billets' => 'La quantité à réserver doit être supérieure à zéro.',
        ]);
    }

    // Libérer les réservations périmées concernant cette catégorie.
    $this->expirerCommandesPerimees([$idCategorie], $commande->id_commande);

    // Identifier l'événement auquel appartient la catégorie.
    $idEvenement = CategorieBillet::whereKey($idCategorie)
        ->value('id_evenement');

    if (!$idEvenement) {
        throw ValidationException::withMessages([
            'billets' => 'La catégorie sélectionnée est introuvable.',
        ]);
    }

    // Verrouiller l'événement pour sérialiser les réservations
    // effectuées sur ses différentes catégories.
    $evenement = Evenement::whereKey($idEvenement)
        ->lockForUpdate()
        ->firstOrFail();

    // Verrouiller ensuite la catégorie.
    $categorie = CategorieBillet::whereKey($idCategorie)
        ->lockForUpdate()
        ->firstOrFail();

    if ((int) $categorie->id_evenement !== (int) $evenement->id_evenement) {
        throw ValidationException::withMessages([
            'billets' => 'La catégorie sélectionnée ne correspond plus à cet événement.',
        ]);
    }

    if ($evenement->statut !== 'publie') {
        throw ValidationException::withMessages([
            'billets' => 'Cet événement n’est pas ouvert à la réservation.',
        ]);
    }

    if ($evenement->date_fin->isPast()) {
        throw ValidationException::withMessages([
            'billets' => 'Cet événement est terminé.',
        ]);
    }

    // Vérifier le stock de la catégorie.
    $disponible = (int) $categorie->quantite_totale
        - (int) $categorie->quantite_reservee
        - (int) $categorie->quantite_vendue;

    if ($quantite > $disponible) {
        throw ValidationException::withMessages([
            'billets' => $disponible > 0
                ? "Il ne reste que {$disponible} billet(s) disponible(s) dans cette catégorie."
                : 'Cette catégorie est complète.',
        ]);
    }

    // Vérifier la capacité globale de l'événement.
    $engage = (int) CategorieBillet::where(
        'id_evenement',
        $evenement->id_evenement
    )
        ->selectRaw(
            'COALESCE(SUM(quantite_reservee + quantite_vendue), 0) as total'
        )
        ->value('total');

    if ($engage + $quantite > (int) $evenement->capacite) {
        throw ValidationException::withMessages([
            'billets' => 'La capacité maximale de cet événement serait dépassée.',
        ]);
    }

    // Effectuer la réservation.
    $categorie->quantite_reservee += $quantite;
    $categorie->save();

    return $categorie;
}

    /** Libère $quantite billets réservés (suppression de ligne, etc.). */
    public function libererQuantite(int $idCategorie, int $quantite): void
    {
        $categorie = CategorieBillet::whereKey($idCategorie)->lockForUpdate()->first();

        if (!$categorie) {
            return;
        }

        $categorie->quantite_reservee = max(0, $categorie->quantite_reservee - $quantite);
        $categorie->save();
    }

    /** Libère toute la réservation d'une commande « en_attente ». */
    public function libererCommande(Commande $commande): void
    {
        $lignes = $commande->lignes()->orderBy('id_categorie')->get();

        foreach ($lignes as $ligne) {
            $this->libererQuantite($ligne->id_categorie, $ligne->quantite);
        }
    }

    /* ------------------------------------------------------------------
     |  Paiement confirmé
     * ------------------------------------------------------------------ */

    /** Transforme la réservation en vente (réservé -> vendu). */
    public function confirmerVente(Commande $commande): void
    {
        $lignes = $commande->lignes()->orderBy('id_categorie')->get();

        foreach ($lignes as $ligne) {
            $categorie = CategorieBillet::whereKey($ligne->id_categorie)->lockForUpdate()->firstOrFail();
            $categorie->quantite_reservee = max(0, $categorie->quantite_reservee - $ligne->quantite);
            $categorie->quantite_vendue += $ligne->quantite;
            $categorie->save();
        }
    }

    /* ------------------------------------------------------------------
     |  Expiration
     * ------------------------------------------------------------------ */

    /**
     * Fait expirer une commande dont la réservation est écoulée.
     * Retourne true si la commande a effectivement été expirée.
     * La commande doit déjà être verrouillée par l'appelant.
     */
    public function expirerSiNecessaire(Commande $commande): bool
    {
        if (!$commande->estExpiree()) {
            return false;
        }

        $this->libererCommande($commande);
        $commande->statut_commande = 'expiree';
        $commande->save();

        return true;
    }

    /**
     * Fait expirer toutes les commandes périmées (optionnellement limitées
     * aux commandes qui contiennent l'une des catégories données).
     * Retourne le nombre de commandes expirées.
     */
    public function expirerCommandesPerimees(array $idCategories = [], ?int $ignorerCommande = null): int
    {
        $requete = Commande::query()
            ->where('statut_commande', 'en_attente')
            ->whereNotNull('date_expiration')
            ->where('date_expiration', '<', now());

        if ($ignorerCommande !== null) {
            $requete->where('id_commande', '!=', $ignorerCommande);
        }

        if (!empty($idCategories)) {
            $requete->whereHas('lignes', fn ($q) => $q->whereIn('id_categorie', $idCategories));
        }

        $nombre = 0;

        foreach ($requete->pluck('id_commande') as $idCommande) {
            DB::transaction(function () use ($idCommande, &$nombre) {
                $commande = Commande::whereKey($idCommande)->lockForUpdate()->first();

                if ($commande && $this->expirerSiNecessaire($commande)) {
                    $nombre++;
                }
            });
        }

        return $nombre;
    }

    /* ------------------------------------------------------------------
     |  Annulation d'un événement (cahier des charges §4.2)
     * ------------------------------------------------------------------ */

    /**
     * - plus aucune nouvelle commande (le statut « annule » bloque la réservation) ;
     * - commandes en attente : réservations libérées, commande annulée ;
     * - commandes payées : conservées pour l'historique, marquées « annulee »
     *   (le remboursement reste manuel : aucun remboursement automatique) ;
     * - billets non utilisés : invalidés (statut « annule »).
     */
    public function annulerEvenement(Evenement $evenement): array
    {
        $idCategories = CategorieBillet::where('id_evenement', $evenement->id_evenement)
            ->orderBy('id_categorie')
            ->pluck('id_categorie');

        $commandes = Commande::whereHas('lignes', fn ($q) => $q->whereIn('id_categorie', $idCategories))
            ->orderBy('id_commande')
            ->lockForUpdate()
            ->get();

        $enAttente = 0;
        $payees = 0;

        foreach ($commandes as $commande) {
            if ($commande->statut_commande === 'en_attente') {
                $this->libererCommande($commande);
                $commande->statut_commande = 'annulee';
                $commande->save();
                $enAttente++;
            } elseif ($commande->statut_commande === 'payee') {
                $commande->statut_commande = 'annulee';
                $commande->save();
                $payees++;
            }
        }

        $idLignes = LigneCommande::whereIn('id_categorie', $idCategories)->pluck('id_ligne');

        $billets = Billet::whereIn('id_ligne', $idLignes)
            ->whereIn('statut_billet', ['valide', 'expire'])
            ->update(['statut_billet' => 'annule']);

        return [
            'commandes_en_attente' => $enAttente,
            'commandes_payees' => $payees,
            'billets_invalides' => $billets,
        ];
    }
}
