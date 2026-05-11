<?php

namespace App\Http\Controllers;

use App\Models\SessionTutorat;
use App\Models\DemandeSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function index()
    {
        $profil = Auth::user()->profilTuteur;

        if (!$profil) {
            return redirect()->route('tutor.dashboard')->with('error', 'Profil tuteur introuvable.');
        }

        $ids_demandes = DemandeSession::where('tuteur_id', $profil->id)->pluck('id');

        $sessions = SessionTutorat::with(['demande.tutore'])
            ->whereIn('demande_id', $ids_demandes)
            ->latest()
            ->get();

        return view('sessions.index', compact('sessions'));
    }

    public function create()
    {
        $profil = Auth::user()->profilTuteur;

        if (!$profil) {
            return redirect()->route('tutor.dashboard')->with('error', 'Profil tuteur introuvable.');
        }

        $demandes_acceptees = DemandeSession::with('tutore')
            ->where('tuteur_id', $profil->id)
            ->where('statut', 'acceptée')
            ->get();

        $demandes_disponibles = [];
        foreach ($demandes_acceptees as $demande) {
            $session_existe = SessionTutorat::where('demande_id', $demande->id)->first();
            if (!$session_existe) {
                $demandes_disponibles[] = $demande;
            }
        }

        return view('sessions.create', compact('demandes_disponibles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'demande_id'   => 'required|exists:demande_sessions,id',
            'creneau'      => 'required|date|after:now',
            'lieu_ou_lien' => 'nullable|string|max:255',
        ]);

        $profil  = Auth::user()->profilTuteur;
        $demande = DemandeSession::where('id', $request->demande_id)
            ->where('tuteur_id', $profil->id)
            ->where('statut', 'acceptée')
            ->firstOrFail();

        $session = new SessionTutorat();
        $session->demande_id   = $demande->id;
        $session->creneau      = $request->creneau;
        $session->lieu_ou_lien = $request->lieu_ou_lien;
        $session->statut       = 'planifiée';
        $session->save();

        return redirect()->route('sessions.index')->with('success', 'Session créée avec succès.');
    }

    public function show($id)
    {
        $profil  = Auth::user()->profilTuteur;
        $session = SessionTutorat::with(['demande.tutore', 'evaluation'])->findOrFail($id);

        if (!$profil || $session->demande->tuteur_id !== $profil->id) {
            abort(403);
        }

        return view('sessions.show', compact('session'));
    }

    public function edit($id)
    {
        $profil  = Auth::user()->profilTuteur;
        $session = SessionTutorat::with('demande')->findOrFail($id);

        if (!$profil || $session->demande->tuteur_id !== $profil->id) {
            abort(403);
        }

        return view('sessions.edit', compact('session'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'creneau'      => 'required|date',
            'lieu_ou_lien' => 'nullable|string|max:255',
            'statut'       => 'required|in:planifiée,effectuée,annulée',
        ]);

        $profil  = Auth::user()->profilTuteur;
        $session = SessionTutorat::with('demande')->findOrFail($id);

        if (!$profil || $session->demande->tuteur_id !== $profil->id) {
            abort(403);
        }

        $session->creneau      = $request->creneau;
        $session->lieu_ou_lien = $request->lieu_ou_lien;
        $session->statut       = $request->statut;
        $session->save();

        return redirect()->route('sessions.show', $id)->with('success', 'Session mise à jour.');
    }

    public function destroy($id)
    {
        $profil  = Auth::user()->profilTuteur;
        $session = SessionTutorat::with('demande')->findOrFail($id);

        if (!$profil || $session->demande->tuteur_id !== $profil->id) {
            abort(403);
        }

        $session->delete();

        return redirect()->route('sessions.index')->with('success', 'Session supprimée.');
    }
}
