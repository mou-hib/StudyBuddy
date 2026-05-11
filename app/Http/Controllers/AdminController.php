<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use App\Models\ProfilTuteur;
use App\Models\Matiere;
use App\Models\SessionTutorat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'utilisateurs'  => Utilisateur::count(),
            'tuteurs_actifs' => ProfilTuteur::where('statut', 'validé')->count(),
            'sessions_mois' => SessionTutorat::whereMonth('created_at', now()->month)->count(),
            'matieres'      => Matiere::count(),
        ];

        $candidatures = ProfilTuteur::with(['utilisateur', 'matieres'])
            ->where('statut', 'en_attente')
            ->latest()
            ->get();

        $utilisateurs_recents = Utilisateur::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'candidatures', 'utilisateurs_recents'));
    }

    public function validerTuteur($id)
    {
        ProfilTuteur::findOrFail($id)->update(['statut' => 'validé']);

        return back()->with('success', 'Tuteur validé avec succès.');
    }

    public function refuserTuteur($id)
    {
        ProfilTuteur::findOrFail($id)->update(['statut' => 'refusé']);

        return back()->with('success', 'Candidature refusée.');
    }

    public function utilisateurs()
    {
        $utilisateurs = Utilisateur::latest()->get();

        return view('admin.utilisateurs', compact('utilisateurs'));
    }

    public function suspendreUtilisateur($id)
    {
        $user = Utilisateur::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas suspendre votre propre compte.');
        }

        $suspended = $user->suspended_at ? null : now();
        $user->update(['suspended_at' => $suspended]);

        $msg = $suspended ? 'Compte suspendu.' : 'Suspension levée.';

        return back()->with('success', $msg);
    }

    public function supprimerUtilisateur($id)
    {
        $user = Utilisateur::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return back()->with('success', 'Utilisateur supprimé.');
    }

    public function sessions()
    {
        $sessions = SessionTutorat::with(['demande.tutore', 'demande.tuteur.utilisateur'])
            ->latest()
            ->paginate(20);

        return view('admin.sessions', compact('sessions'));
    }
}
