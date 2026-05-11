<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\SessionTutorat;
use App\Models\DemandeSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluationController extends Controller
{
    public function index()
    {
        $evaluations = Evaluation::with(['session.demande.tuteur.utilisateur'])
            ->where('auteur_id', Auth::id())
            ->latest()
            ->get();

        return view('evaluations.index', compact('evaluations'));
    }

    public function create()
    {
        $ids_demandes = DemandeSession::where('tutore_id', Auth::id())->pluck('id');

        $ids_deja_evalues = Evaluation::where('auteur_id', Auth::id())->pluck('session_id');

        $sessions = SessionTutorat::with(['demande.tuteur.utilisateur'])
            ->whereIn('demande_id', $ids_demandes)
            ->where('statut', 'effectuée')
            ->whereNotIn('id', $ids_deja_evalues)
            ->get();

        return view('evaluations.create', compact('sessions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'session_id'  => 'required|exists:sessions,id',
            'note'        => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $ids_demandes = DemandeSession::where('tutore_id', Auth::id())->pluck('id');
        $session = SessionTutorat::whereIn('demande_id', $ids_demandes)
            ->where('id', $request->session_id)
            ->firstOrFail();

        $evaluation = new Evaluation();
        $evaluation->session_id  = $session->id;
        $evaluation->auteur_id   = Auth::id();
        $evaluation->note        = $request->note;
        $evaluation->commentaire = $request->commentaire;
        $evaluation->save();

        return redirect()->route('evaluations.index')->with('success', 'Évaluation soumise avec succès.');
    }

    public function show($id)
    {
        $evaluation = Evaluation::with(['session.demande.tuteur.utilisateur'])
            ->findOrFail($id);

        if ($evaluation->auteur_id !== Auth::id()) {
            abort(403);
        }

        return view('evaluations.show', compact('evaluation'));
    }

    public function edit($id)
    {
        $evaluation = Evaluation::findOrFail($id);

        if ($evaluation->auteur_id !== Auth::id()) {
            abort(403);
        }

        return view('evaluations.edit', compact('evaluation'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'note'        => 'required|integer|min:1|max:5',
            'commentaire' => 'nullable|string|max:1000',
        ]);

        $evaluation = Evaluation::findOrFail($id);

        if ($evaluation->auteur_id !== Auth::id()) {
            abort(403);
        }

        $evaluation->note        = $request->note;
        $evaluation->commentaire = $request->commentaire;
        $evaluation->save();

        return redirect()->route('evaluations.show', $id)->with('success', 'Évaluation modifiée.');
    }

    public function destroy($id)
    {
        $evaluation = Evaluation::findOrFail($id);

        if ($evaluation->auteur_id !== Auth::id()) {
            abort(403);
        }

        $evaluation->delete();

        return redirect()->route('evaluations.index')->with('success', 'Évaluation supprimée.');
    }
}
