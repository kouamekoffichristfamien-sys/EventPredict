<?php

namespace App\Http\Controllers;

use App\Models\Billet;
use App\Models\ControleBillet;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ControleBilletController extends Controller
{
    /**
     * Afficher l'historique des contrôles.
     */
    public function index(): View
    {
        $query = ControleBillet::with(['billet', 'agent']);

        // L'administrateur consulte tous les contrôles.
        // L'agent consulte uniquement ses propres contrôles.
        if (!$this->isAdmin()) {
            $query->where('id_agent', Auth::id());
        }

        $controles = $query
            ->orderByDesc('date_controle')
            ->paginate(15);

        return view('controles_billets.index', [
            'items' => $controles,
            'controles' => $controles,
        ]);
    }

    /**
     * Afficher le formulaire de contrôle d'un billet.
     */
    public function create(): View
    {
        abort_unless(
            Auth::check() && ($this->isAdmin() || $this->isAgent()),
            403,
            'Vous n\'êtes pas autorisé à contrôler les billets.'
        );

        return view('controles_billets.create');
    }

    /**
     * Afficher les détails d'un contrôle enregistré.
     * Les informations sont consultables en lecture seule.
     */
    public function show(ControleBillet $controleBillet): View
    {
        abort_unless(
            $this->isAdmin() ||
            (int) $controleBillet->id_agent === (int) Auth::id(),
            403,
            'Vous n\'êtes pas autorisé à consulter ce contrôle.'
        );

        $controleBillet->load(['billet', 'agent']);

        return view('controles_billets.show', [
            'controle' => $controleBillet,
        ]);
    }

    /**
     * Afficher les détails d'un contrôle.
     * Aucun contrôle ne peut être modifié.
     */
    public function edit(ControleBillet $controleBillet): View
    {
        // Un agent ne peut consulter que ses propres contrôles.
        abort_unless(
            $this->isAdmin() ||
            (int) $controleBillet->id_agent === (int) Auth::id(),
            403,
            'Vous n\'êtes pas autorisé à consulter ce contrôle.'
        );

        $controleBillet->load(['billet', 'agent']);

        return view('controles_billets.edit', [
            'controle' => $controleBillet,
        ]);
    }

    /**
     * Vérifier un billet et enregistrer chaque tentative de contrôle.
     *
     * Conditions d'acceptation :
     * - Le billet existe.
     * - La commande est payée.
     * - L'événement est publié.
     * - L'agent est affecté à l'événement (sauf administrateur).
     * - La date actuelle est comprise entre date_debut et date_fin.
     * - Le billet possède le statut valide.
     * - Le billet n'a jamais été utilisé.
     *
     * Chaque tentative est enregistrée dans controle_billet,
     * qu'elle soit acceptée ou refusée.
     *
     * Le verrouillage transactionnel empêche les doubles validations.
     */
    public function store(Request $request): RedirectResponse
    {
        // Seuls l'administrateur et l'agent de contrôle peuvent scanner.
        abort_unless(
            Auth::check() && ($this->isAdmin() || $this->isAgent()),
            403,
            'Vous n\'êtes pas autorisé à contrôler les billets.'
        );

        $data = $request->validate([
            'qr_token' => [
                'required',
                'string',
                'max:255',
            ],
            'commentaire' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $token = trim($data['qr_token']);

        // On ne conserve pas le token brut dans l'historique.
        $tokenHash = hash('sha256', $token);

        $agentId = Auth::id();
        $estAdministrateur = $this->isAdmin();

        // Effectuer toutes les vérifications dans une transaction.
        $resultat = DB::transaction(function () use (
            $token,
            $tokenHash,
            $agentId,
            $estAdministrateur,
            $data
        ) {
            // Rechercher et verrouiller le billet.
            $billet = Billet::where('qr_token', $token)
                ->lockForUpdate()
                ->first();

            /*
             * CAS 1 : QR CODE INCONNU
             *
             * On enregistre quand même la tentative de contrôle.
             * id_billet doit donc accepter NULL dans la base de données.
             */
            if (!$billet) {
                ControleBillet::create([
                    'id_billet' => null,
                    'token_hash' => $tokenHash,
                    'id_agent' => $agentId,
                    'date_controle' => now(),
                    'resultat_controle' => 'refuse',
                    'commentaire' => $data['commentaire']
                        ?? 'QR Code inconnu ou inexistant.',
                ]);

                return [
                    'accepte' => false,
                    'message' => 'QR Code inconnu. Aucun billet correspondant.',
                ];
            }

            /*
             * CAS 2 : QR CODE CONNU
             */

            // Charger les relations nécessaires.
            $billet->load([
                'ligneCommande.commande',
                'ligneCommande.categorieBillet.evenement',
            ]);

            $ligneCommande = $billet->ligneCommande;
            $categorie = $ligneCommande?->categorieBillet;
            $evenement = $categorie?->evenement;
            $commande = $ligneCommande?->commande;

            $maintenant = now();

            $accepte = false;
            $motif = '';

            // Vérifier l'intégrité des relations.
            if (!$ligneCommande || !$categorie || !$evenement) {
                $motif = 'Informations du billet incomplètes.';

            // Vérifier l'affectation de l'agent.
            } elseif (
                !$estAdministrateur &&
                !$this->eventIsAssigned($evenement->id_evenement)
            ) {
                $motif = 'Vous n\'êtes pas affecté à cet événement.';

            // Vérifier l'état de l'événement.
            } elseif ($evenement->statut === 'annule') {
                $motif = 'Événement annulé.';

            } elseif ($evenement->statut !== 'publie') {
                $motif = 'Événement non publié ou non valide.';

            // Vérifier le paiement.
            } elseif (!$commande || $commande->statut_commande !== 'payee') {
                $motif = 'Commande non payée ou annulée.';

            // Vérifier la date de début.
            } elseif ($maintenant->lt($evenement->date_debut)) {
                $motif = 'Billet non encore utilisable. L\'événement n\'a pas commencé.';

            // Vérifier la date de fin.
            } elseif ($maintenant->gte($evenement->date_fin)) {
                $motif = 'Billet expiré. L\'événement est terminé.';

            // Vérifier si le billet a déjà été utilisé.
            } elseif ($billet->statut_billet === 'utilise') {
                $motif = 'Billet déjà utilisé.';

            } elseif ($billet->statut_billet === 'annule') {
                $motif = 'Billet annulé.';

            } elseif ($billet->statut_billet === 'expire') {
                $motif = 'Billet expiré.';

            // Accepter uniquement un billet valide.
            } elseif ($billet->statut_billet === 'valide') {
                $billet->statut_billet = 'utilise';
                $billet->date_utilisation = $maintenant;
                $billet->save();

                $accepte = true;
                $motif = 'Billet accepté. Entrée autorisée.';

            } else {
                $motif = 'Statut du billet invalide.';
            }

            /*
             * ENREGISTRER LE RÉSULTAT DU CONTRÔLE
             *
             * Le hash est calculé à partir du token reçu.
             * On ne stocke jamais le token brut.
             */
            ControleBillet::create([
                'id_billet' => $billet->id_billet,
                'token_hash' => $tokenHash,
                'id_agent' => $agentId,
                'date_controle' => $maintenant,
                'resultat_controle' => $accepte ? 'accepte' : 'refuse',
                'commentaire' => $data['commentaire'] ?? $motif,
            ]);

            return [
                'accepte' => $accepte,
                'message' => $motif,
            ];
        });

        // Retourner le résultat à l'agent.
        return back()->with(
            $resultat['accepte'] ? 'success' : 'error',
            $resultat['message']
        );
    }
}
