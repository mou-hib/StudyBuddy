<?php

namespace App\Http\Controllers;

use App\Models\DemandeSession;
use App\Models\ProfilTuteur;
use App\Models\Matiere;
use App\Models\Evaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TuteurController extends Controller
{
    public function dashboard()
    {
        $user  = Auth::user();
        $profil = $user->profilTuteur;

        $demandesEnAttente = [];
        if ($profil) {
            $demandesEnAttente = DemandeSession::with(['tutore'])
                ->where('tuteur_id', $profil->id)
                ->where('statut', 'en_attente')
                ->latest()
                ->get();
        }

        $evaluations = [];
        if ($profil) {
            $ids_sessions = DB::table('sessions')
                ->join('demande_sessions', 'sessions.demande_id', '=', 'demande_sessions.id')
                ->where('demande_sessions.tuteur_id', $profil->id)
                ->pluck('sessions.id');

            $evaluations = Evaluation::with('auteur')
                ->whereIn('session_id', $ids_sessions)
                ->latest()
                ->take(5)
                ->get();
        }

        $stats = [
            'note_moyenne' => $profil ? number_format($profil->note_moyenne, 1) : '—',
            'nb_sessions'  => $profil ? $profil->nb_sessions : 0,
            'en_attente'   => $demandesEnAttente->count(),
        ];

        return view('tutor.dashboard', compact('user', 'profil', 'demandesEnAttente', 'evaluations', 'stats'));
    }

    public function showCandidature()
    {
        $user = Auth::user();

        if ($user->profilTuteur) {
            return redirect()->route('tutor.dashboard')
                ->with('info', 'Vous avez déjà soumis une candidature.');
        }

        $matieres = Matiere::orderBy('nom')->get();

        return view('tutor.candidature', compact('matieres'));
    }

    public function storeCandidature(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:1000',
            'matieres'    => 'required|array|min:1',
            'matieres.*'  => 'exists:matieres,id',
        ]);

        $user  = Auth::user();
        $profil = ProfilTuteur::create([
            'utilisateur_id' => $user->id,
            'description'    => $request->description,
            'statut'         => 'en_attente',
        ]);

        $profil->matieres()->attach($request->matieres);

        return redirect()->route('tutor.dashboard')
            ->with('success', 'Votre candidature a été soumise. Elle sera examinée par l\'administration.');
    }

    public function acceptDemande($id)
    {
        $profil  = Auth::user()->profilTuteur;
        $demande = DemandeSession::where('id', $id)
            ->where('tuteur_id', $profil->id)
            ->firstOrFail();

        $demande->update(['statut' => 'acceptée']);

        return back()->with('success', 'Demande acceptée avec succès.');
    }

    public function refuseDemande($id)
    {
        $profil  = Auth::user()->profilTuteur;
        $demande = DemandeSession::where('id', $id)
            ->where('tuteur_id', $profil->id)
            ->firstOrFail();

        $demande->update(['statut' => 'refusée']);

        return back()->with('success', 'Demande refusée.');
    }
}
