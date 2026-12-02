<?php

namespace App\Http\Controllers;

use App\Models\Billet;
use App\Models\User;
use App\Services\JournalAuditService;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BilletController extends Controller
{
    /**
     * Vérifie si l'utilisateur connecté possède un rôle.
     */
    private function possedeRole(string $role): bool
    {
        $user = Auth::user();

        return $user instanceof User
            && $user->roles()
                ->where('libelle_role', $role)
                ->exists();
    }

    /**
     * Détermine le rôle principal.
     *
     * Priorité :
     * administrateur > organisateur > client > agent_controle.
     */
    private function rolePrincipal(): ?string
    {
        if ($this->possedeRole('administrateur')) {
            return 'administrateur';
        }

        if ($this->possedeRole('organisateur')) {
            return 'organisateur';
        }

        if ($this->possedeRole('client')) {
            return 'client';
        }

        if ($this->possedeRole('agent_controle')) {
            return 'agent_controle';
        }

        return null;
    }

    /**
     * Informations du billet à enregistrer dans le journal d'audit.
     *
     * Le QR token est volontairement exclu.
     */
    private function champsAudit(Billet $billet): array
    {
        return [
            'id_billet' => $billet->id_billet,
            'id_ligne' => $billet->id_ligne,
            'code_unique' => $billet->code_unique,
            'statut_billet' => $billet->statut_billet,
        ];
    }

    /**
     * Retourne les billets accessibles selon le rôle.
     *
     * @return EloquentBuilder<Billet>
     */
    private function accessibleQuery(): EloquentBuilder
    {
        $query = Billet::with([
            'ligneCommande.commande',
            'ligneCommande.categorieBillet.evenement',
        ]);

        $role = $this->rolePrincipal();

        // Administrateur : accès à tous les billets.
        if ($role === 'administrateur') {
            return $query;
        }

        // Client : uniquement ses propres billets.
        if ($role === 'client') {
            return $query->whereHas(
                'ligneCommande.commande',
                fn ($q) => $q->where('id_client', Auth::id())
            );
        }

        // Organisateur : uniquement les billets de ses événements.
        if ($role === 'organisateur') {
            return $query->whereHas(
                'ligneCommande.categorieBillet.evenement',
                fn ($q) => $q->where(
                    'id_organisateur',
                    Auth::id()
                )
            );
        }

        // Agent : billets des événements auxquels il est affecté.
        if ($role === 'agent_controle') {
            return $query->whereHas(
                'ligneCommande.categorieBillet.evenement.affectationsAgents',
                fn ($q) => $q->where(
                    'id_utilisateur',
                    Auth::id()
                )
            );
        }

        abort(403, 'Vous n\'êtes pas autorisé à consulter ces billets.');
    }

    /**
     * Vérifie l'accès à un billet précis.
     */
    private function verifierAcces(Billet $billet): void
    {
        $this->accessibleQuery()
            ->whereKey($billet->getKey())
            ->firstOrFail();
    }

    /**
     * Détermine la vue utilisée selon le rôle.
     */
    private function vueListe(): string
    {
        return $this->rolePrincipal() === 'client'
            ? 'mes-billets.index'
            : 'billets.index';
    }

    /**
     * Détermine la vue de détail selon le rôle.
     */
    private function vueDetail(): string
    {
        return $this->rolePrincipal() === 'client'
            ? 'mes-billets.show'
            : 'billets.show';
    }

    /**
     * Liste des billets accessibles.
     */
    public function index(): View
    {
        $billets = $this->accessibleQuery()
            ->orderByDesc('id_billet')
            ->paginate(10);

        return view($this->vueListe(), [
            'items' => $billets,
            'billets' => $billets,
            'isAdmin' => $this->rolePrincipal() === 'administrateur',
            'isClient' => $this->rolePrincipal() === 'client',
        ]);
    }

    /**
     * Afficher les détails d'un billet.
     */
    public function show(Billet $billet): View
    {
        $billet = $this->accessibleQuery()
            ->whereKey($billet->getKey())
            ->firstOrFail();

        $billet->load([
            'ligneCommande.commande',
            'ligneCommande.categorieBillet.evenement',
        ]);

        return view($this->vueDetail(), [
            'billet' => $billet,
            'isAdmin' => $this->rolePrincipal() === 'administrateur',
            'isClient' => $this->rolePrincipal() === 'client',
        ]);
    }

    /**
     * Télécharger un billet au format PDF avec son QR Code.
     */
    public function pdf(Billet $billet)
    {
        // Vérifier les droits d'accès au billet.
        $billet = $this->accessibleQuery()
            ->whereKey($billet->getKey())
            ->firstOrFail();

        $billet->load([
            'ligneCommande.commande',
            'ligneCommande.categorieBillet.evenement',
        ]);

        $ligneCommande = $billet->ligneCommande;

        abort_unless(
            $ligneCommande,
            404,
            'Ligne de commande introuvable.'
        );

        // Le téléchargement est autorisé uniquement après paiement.
        $commande = $ligneCommande->commande;

        abort_unless(
            $commande && $commande->statut_commande === 'payee',
            403,
            'Ce billet ne peut pas être téléchargé car la commande n\'est pas payée.'
        );

        $categorie = $ligneCommande->categorieBillet;

        abort_unless(
            $categorie,
            404,
            'Catégorie de billet introuvable.'
        );

        $evenement = $categorie->evenement;

        abort_unless(
            $evenement,
            404,
            'Événement introuvable.'
        );

        abort_if(
            empty($billet->qr_token),
            500,
            'Le token QR de ce billet est manquant.'
        );

        // Le QR Code contient uniquement une URL avec un token opaque.
        $qrContent = route('billets.verification', [
            'token' => $billet->qr_token,
        ]);

        // Génération du QR Code.
        $result = (new Builder(
            writer: new PngWriter(),
            data: $qrContent,
            size: 300,
            margin: 10
        ))->build();

        $qrCodeBase64 = base64_encode($result->getString());

        // Génération du PDF.
        $pdf = Pdf::loadView('billets.pdf', [
            'billet' => $billet,
            'evenement' => $evenement,
            'categorie' => $categorie,
            'qrCodeBase64' => $qrCodeBase64,
        ])->setPaper('a5', 'portrait');

        return $pdf->download(
            'billet-eventpredict-' . $billet->code_unique . '.pdf'
        );
    }

    /**
     * Formulaire de modification.
     * Administrateur uniquement.
     */
    public function edit(Billet $billet): View
    {
        $this->requireRole('administrateur');

        $billet = $this->accessibleQuery()
            ->whereKey($billet->getKey())
            ->firstOrFail();

        return view('billets.edit', [
            'billet' => $billet,
            'isAdmin' => true,
        ]);
    }

    /**
     * Modifier le statut d'un billet.
     * Administrateur uniquement.
     */
    public function update(
        Request $request,
        Billet $billet
    ): RedirectResponse {

        $this->requireRole('administrateur');

        $data = $request->validate([
            'statut_billet' => [
                'required',
                'in:valide,utilise,annule,expire',
            ],
        ]);

        try {
            DB::transaction(function () use ($data, $billet) {

                // Verrouiller le billet pendant la modification.
                $billet = Billet::whereKey($billet->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                // Un billet utilisé ne peut pas redevenir valide.
                if (
                    $billet->statut_billet === 'utilise'
                    && $data['statut_billet'] === 'valide'
                ) {
                    throw new \RuntimeException(
                        'Un billet déjà utilisé ne peut pas redevenir valide.'
                    );
                }

                $anciennesValeurs = $this->champsAudit($billet);

                $billet->statut_billet = $data['statut_billet'];
                $billet->save();

                $billet->refresh();

                $nouvellesValeurs = $this->champsAudit($billet);

                // Seuls les administrateurs et organisateurs sont journalisés
                // par le service, conformément à la règle du projet.
                JournalAuditService::modification(
                    'billets',
                    (int) $billet->id_billet,
                    $anciennesValeurs,
                    $nouvellesValeurs,
                    'Modification du statut du billet #' . $billet->id_billet . '.'
                );
            }, 3);

        } catch (\RuntimeException $e) {

            return back()
                ->withInput()
                ->withErrors([
                    'statut_billet' => $e->getMessage(),
                ]);
        }

        return back()->with(
            'success',
            'Statut du billet modifié avec succès.'
        );
    }
}
