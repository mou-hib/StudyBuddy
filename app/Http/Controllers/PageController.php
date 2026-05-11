<?php

namespace App\Http\Controllers;

use App\Models\ProfilTuteur;
use App\Models\Matiere;
use App\Models\Evaluation;
use App\Models\DemandeSession;
use App\Models\SessionTutorat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function tuteurs(Request $request)
    {
        $query = ProfilTuteur::with(['utilisateur', 'matieres'])
            ->where('statut', 'validé');

        if ($request->filled('search')) {
            $recherche = $request->search;

            $ids_utilisateurs = DB::table('utilisateurs')
                ->where('nom_complet', 'like', '%' . $recherche . '%')
                ->pluck('id');

            $ids_par_nom = DB::table('profil_tuteurs')
                ->whereIn('utilisateur_id', $ids_utilisateurs)
                ->pluck('id');

            $ids_matieres = DB::table('matieres')
                ->where('nom', 'like', '%' . $recherche . '%')
                ->pluck('id');

            $ids_par_matiere = DB::table('tuteur_matieres')
                ->whereIn('matiere_id', $ids_matieres)
                ->pluck('tuteur_id');

            $tous_ids = [];
            foreach ($ids_par_nom as $id) {
                $tous_ids[] = $id;
            }
            foreach ($ids_par_matiere as $id) {
                if (!in_array($id, $tous_ids)) {
                    $tous_ids[] = $id;
                }
            }

            $query->whereIn('id', $tous_ids);
        }

        if ($request->filled('subject') && $request->subject !== 'all') {
            $ids_matieres_filtre = DB::table('matieres')
                ->where('nom', $request->subject)
                ->pluck('id');

            $ids_tuteurs_filtre = DB::table('tuteur_matieres')
                ->whereIn('matiere_id', $ids_matieres_filtre)
                ->pluck('tuteur_id');

            $query->whereIn('id', $ids_tuteurs_filtre);
        }

        $tuteurs  = $query->paginate(20)->withQueryString();
        $matieres = Matiere::orderBy('nom')->get();

        return view('tuteurs.index', compact('tuteurs', 'matieres'));
    }

    public function tuteurProfile($id)
    {
        $profil = ProfilTuteur::with(['utilisateur', 'matieres'])
            ->where('statut', 'validé')
            ->findOrFail($id);

        $ids_sessions_profil = DB::table('sessions')
            ->join('demande_sessions', 'sessions.demande_id', '=', 'demande_sessions.id')
            ->where('demande_sessions.tuteur_id', $id)
            ->pluck('sessions.id');

        $evaluations = Evaluation::with('auteur')
            ->whereIn('session_id', $ids_sessions_profil)
            ->latest()
            ->take(5)
            ->get();

        return view('tuteurs.show', compact('profil', 'evaluations'));
    }

    public function dashboardStudent()
    {
        $user = Auth::user();

        $demandes = DemandeSession::with(['tuteur.utilisateur'])
            ->where('tutore_id', $user->id)
            ->latest()
            ->get();

        $ids_demandes_tutoré = DemandeSession::where('tutore_id', $user->id)->pluck('id');

        $prochaine = SessionTutorat::whereIn('demande_id', $ids_demandes_tutoré)
            ->where('statut', 'planifiée')
            ->with('demande.tuteur.utilisateur')
            ->first();

        $nb_envoyees   = 0;
        $nb_confirmees = 0;
        $nb_effectuees = 0;
        $nb_en_attente = 0;

        foreach ($demandes as $demande) {
            $nb_envoyees++;
            if ($demande->statut === 'acceptée') {
                $nb_confirmees++;
            }
            if ($demande->statut === 'en_attente') {
                $nb_en_attente++;
            }
            if ($demande->session && $demande->session->statut === 'effectuée') {
                $nb_effectuees++;
            }
        }

        $stats = [
            'envoyees'   => $nb_envoyees,
            'confirmees' => $nb_confirmees,
            'effectuees' => $nb_effectuees,
            'en_attente' => $nb_en_attente,
        ];

        return view('dashboard', compact('user', 'demandes', 'prochaine', 'stats'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function contactEnvoyer(Request $request)
    {
        $request->validate([
            'nom'     => 'required|string|max:100',
            'email'   => 'required|email',
            'message' => 'required|string|max:2000',
        ]);

        return redirect()->route('contact')->with('success', 'Votre message a été envoyé. Nous vous répondrons bientôt.');
    }
}
