<?php

namespace App\Http\Controllers;

use App\Models\AffectationAgent;
use App\Models\User;
use App\Models\Evenement;
use App\Services\JournalAuditService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AffectationAgentController extends Controller
{
    /**
     * Informations d'une affectation à enregistrer dans le journal d'audit.
     */
    private function champsAudit(AffectationAgent $affectation): array
    {
        return [
            'id_utilisateur' => $affectation->id_utilisateur,
            'id_evenement' => $affectation->id_evenement,
            'date_affectation' => $affectation->date_affectation,
        ];
    }

    /**
     * Afficher la liste des affectations.
     */
    public function index(): View
    {
        $this->requireRole('administrateur');

        $affectations = AffectationAgent::with([
            'agent',
            'evenement',
        ])
            ->orderByDesc('date_affectation')
            ->paginate(10);

        return view('affectations_agents.index', [
            'items' => $affectations,
            'affectations' => $affectations,
        ]);
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create(): View
    {
        $this->requireRole('administrateur');

        $agents = User::whereHas('roles', function ($query) {
            $query->where('libelle_role', 'agent_controle');
        })
            ->orderBy('nom')
            ->get();

        $evenements = Evenement::orderBy('titre')->get();

        return view('affectations_agents.create', compact(
            'agents',
            'evenements'
        ));
    }

    /**
     * Enregistrer une nouvelle affectation.
     */
    public function store(Request $request): RedirectResponse
    {
        $this->requireRole('administrateur');

        $data = $request->validate([
            'id_utilisateur' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'id_evenement' => [
                'required',
                'integer',
                'exists:evenement,id_evenement',
            ],
        ]);

        $agent = User::findOrFail($data['id_utilisateur']);

        // Vérifier le rôle de l'utilisateur.
        $estAgentControle = $agent->roles()
            ->where('libelle_role', 'agent_controle')
            ->exists();

        if (!$estAgentControle) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_utilisateur' =>
                        'Cet utilisateur ne possède pas le rôle agent_controle.',
                ]);
        }

        // Éviter une double affectation.
        $existe = AffectationAgent::where(
            'id_utilisateur',
            $agent->id
        )
            ->where('id_evenement', $data['id_evenement'])
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_utilisateur' =>
                        'Cet agent est déjà affecté à cet événement.',
                ]);
        }

        DB::transaction(function () use ($agent, $data) {

            $affectation = AffectationAgent::create([
                'id_utilisateur' => $agent->id,
                'id_evenement' => $data['id_evenement'],
                'date_affectation' => now(),
            ]);

            // Enregistrer la création dans le journal d'audit.
            JournalAuditService::creation(
                'affectations_agents',
                (int) $affectation->id_utilisateur,
                $this->champsAudit($affectation),
                'Affectation d’un agent de contrôle à un événement.'
            );
        });

        return redirect()
            ->route('affectations-agents.index')
            ->with('success', 'Agent de contrôle affecté avec succès.');
    }

    /**
     * Afficher les détails d'une affectation.
     */
    public function show(int $evenement, int $agent): View
    {
        $this->requireRole('administrateur');

        $affectation = $this->trouverAffectation($evenement, $agent);

        return view('affectations_agents.show', compact('affectation'));
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(int $evenement, int $agent): View
    {
        $this->requireRole('administrateur');

        $affectation = $this->trouverAffectation($evenement, $agent);

        $agents = User::whereHas('roles', function ($query) {
            $query->where('libelle_role', 'agent_controle');
        })
            ->orderBy('nom')
            ->get();

        $evenements = Evenement::orderBy('titre')->get();

        return view('affectations_agents.edit', compact(
            'affectation',
            'agents',
            'evenements'
        ));
    }

    /**
     * Mettre à jour une affectation.
     */
    public function update(
        Request $request,
        int $evenement,
        int $agent
    ): RedirectResponse {

        $this->requireRole('administrateur');

        $data = $request->validate([
            'id_utilisateur' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'id_evenement' => [
                'required',
                'integer',
                'exists:evenement,id_evenement',
            ],
        ]);

        // Vérifier que le nouvel utilisateur est un agent de contrôle.
        $nouvelAgent = User::whereHas('roles', function ($query) {
            $query->where('libelle_role', 'agent_controle');
        })->find($data['id_utilisateur']);

        if (!$nouvelAgent) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_utilisateur' =>
                        'L’utilisateur sélectionné ne possède pas le rôle agent_controle.',
                ]);
        }

        // Vérifier que l'affectation actuelle existe.
        $affectationExistante = $this->trouverAffectation(
            $evenement,
            $agent
        );

        // Éviter les doublons, sauf pour l'affectation en cours.
        $existe = AffectationAgent::where(
            'id_utilisateur',
            $data['id_utilisateur']
        )
            ->where('id_evenement', $data['id_evenement'])
            ->where(function ($query) use ($affectationExistante) {
                $query->where(
                    'id_utilisateur',
                    '!=',
                    $affectationExistante->id_utilisateur
                )->orWhere(
                    'id_evenement',
                    '!=',
                    $affectationExistante->id_evenement
                );
            })
            ->exists();

        if ($existe) {
            return back()
                ->withInput()
                ->withErrors([
                    'id_utilisateur' =>
                        'Cet agent est déjà affecté à cet événement.',
                ]);
        }

        DB::transaction(function () use (
            $evenement,
            $agent,
            $data
        ) {

            // Recharger et verrouiller l'affectation.
            $affectation = AffectationAgent::where(
                'id_evenement',
                $evenement
            )
                ->where('id_utilisateur', $agent)
                ->lockForUpdate()
                ->firstOrFail();

            // Conserver les anciennes valeurs.
            $anciennesValeurs = $this->champsAudit($affectation);

            $affectation->id_utilisateur = $data['id_utilisateur'];
            $affectation->id_evenement = $data['id_evenement'];

            $affectation->save();

            // Récupérer les nouvelles valeurs.
            $nouvellesValeurs = $this->champsAudit($affectation);

            // Enregistrer la modification dans le journal d'audit.
            JournalAuditService::modification(
                'affectations_agents',
                (int) $affectation->id_utilisateur,
                $anciennesValeurs,
                $nouvellesValeurs,
                'Modification d’une affectation d’agent de contrôle.'
            );
        });

        return redirect()
            ->route('affectations-agents.index')
            ->with('success', 'Affectation modifiée avec succès.');
    }

    /**
     * Supprimer une affectation.
     */
    public function destroy(
        int $evenement,
        int $agent
    ): RedirectResponse {

        $this->requireRole('administrateur');

        DB::transaction(function () use ($evenement, $agent) {

            // Recharger et verrouiller l'affectation.
            $affectation = AffectationAgent::where(
                'id_evenement',
                $evenement
            )
                ->where('id_utilisateur', $agent)
                ->lockForUpdate()
                ->firstOrFail();

            // Conserver les informations avant suppression.
            $anciennesValeurs = $this->champsAudit($affectation);

            // Enregistrer la suppression avant de supprimer l'affectation.
            JournalAuditService::suppression(
                'affectations_agents',
                (int) $affectation->id_utilisateur,
                $anciennesValeurs,
                'Suppression d’une affectation d’agent de contrôle.'
            );

            $affectation->delete();
        });

        return redirect()
            ->route('affectations-agents.index')
            ->with('success', 'Affectation supprimée avec succès.');
    }

    /**
     * Retrouver une affectation à partir de l'événement et de l'agent.
     */
    private function trouverAffectation(
        int $evenement,
        int $agent
    ): AffectationAgent {

        return AffectationAgent::with([
            'agent',
            'evenement',
        ])
            ->where('id_evenement', $evenement)
            ->where('id_utilisateur', $agent)
            ->firstOrFail();
    }
}
