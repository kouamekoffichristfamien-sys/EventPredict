<?php

namespace App\Http\Controllers;

use App\Models\JournalAudit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JournalAuditController extends Controller
{
    /**
     * Afficher et filtrer le journal d'audit.
     */
    public function index(Request $request): View
    {
        // Seul l'administrateur peut consulter le journal.
        $this->requireRole('administrateur');

        $request->validate([
            'utilisateur' => ['nullable', 'integer', 'exists:users,id'],
            'role' => ['nullable', 'string', 'max:50'],
            'module' => ['nullable', 'string', 'max:100'],
            'action' => ['nullable', 'in:creation,modification,suppression'],
            'date_debut' => ['nullable', 'date'],
            'date_fin' => ['nullable', 'date', 'after_or_equal:date_debut'],
        ]);

        // Requête principale.
        $query = JournalAudit::with('utilisateur')
            ->orderByDesc('date_action');

        // Filtrer par utilisateur.
        $query->when($request->filled('utilisateur'), function ($q) use ($request) {
            $q->where('id_utilisateur', $request->utilisateur);
        });

        // Filtrer par rôle enregistré au moment de l'action.
        $query->when($request->filled('role'), function ($q) use ($request) {
            $q->where('role_utilisateur', 'like', '%' . $request->role . '%');
        });

        // Filtrer par module.
        $query->when($request->filled('module'), function ($q) use ($request) {
            $q->where('module', $request->module);
        });

        // Filtrer par type d'action.
        $query->when($request->filled('action'), function ($q) use ($request) {
            $q->where('action', $request->action);
        });

        // Filtrer par date de début.
        $query->when($request->filled('date_debut'), function ($q) use ($request) {
            $q->whereDate('date_action', '>=', $request->date_debut);
        });

        // Filtrer par date de fin.
        $query->when($request->filled('date_fin'), function ($q) use ($request) {
            $q->whereDate('date_action', '<=', $request->date_fin);
        });

        // Résultats paginés avec conservation des filtres.
        $journaux = $query->paginate(15)->withQueryString();

        // Utilisateurs disponibles dans le filtre.
        $utilisateurs = User::orderBy('nom')
            ->get(['id', 'nom', 'prenom']);

        // Modules présents dans le journal.
        $modules = JournalAudit::select('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        return view('journal-audit.index', compact(
            'journaux',
            'utilisateurs',
            'modules'
        ));
    }

    /**
     * Consulter les détails d'une opération.
     */
    public function show(JournalAudit $journalAudit): View
    {
        // Seul l'administrateur peut consulter les détails.
        $this->requireRole('administrateur');

        $journalAudit->load('utilisateur');

        return view('journal-audit.show', [
            'journal' => $journalAudit,
        ]);
    }
}
