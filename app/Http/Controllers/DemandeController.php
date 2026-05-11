<?php

namespace App\Http\Controllers;

use App\Models\DemandeSession;
use App\Models\ProfilTuteur;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemandeController extends Controller
{
    public function create(Request $request)
    {
        $tuteur   = null;
        $matieres = Matiere::orderBy('nom')->get();

        if ($request->filled('tuteur_id')) {
            $tuteur = ProfilTuteur::with(['utilisateur', 'matieres'])
                ->where('statut', 'validé')
                ->find($request->tuteur_id);
        }

        if (!$tuteur) {
            return redirect()->route('tuteurs.index')
                ->with('error', 'Veuillez choisir un tuteur dans l\'annuaire.');
        }

        return view('demande.create', compact('tuteur', 'matieres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tuteur_id'         => 'required|exists:profil_tuteurs,id',
            'matiere'           => 'required|string|max:100',
            'objectifs'         => 'required|string|max:1000',
            'creneaux_preferes' => 'nullable|string|max:255',
        ]);

        DemandeSession::create([
            'tutore_id'         => Auth::id(),
            'tuteur_id'         => $request->tuteur_id,
            'matiere'           => $request->matiere,
            'objectifs'         => $request->objectifs,
            'creneaux_preferes' => $request->creneaux_preferes,
            'statut'            => 'en_attente',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Votre demande de session a été envoyée avec succès !');
    }

    public function show($id)
    {
        $demande = DemandeSession::with(['tuteur.utilisateur', 'tutore', 'session'])
            ->findOrFail($id);

        if ($demande->tutore_id !== Auth::id()) {
            abort(403);
        }

        return view('demande.show', compact('demande'));
    }

    public function index()
    {
        $demandes = DemandeSession::with(['tuteur.utilisateur'])
            ->where('tutore_id', Auth::id())
            ->latest()
            ->get();

        return view('demande.index', compact('demandes'));
    }

    public function edit($id)
    {
        $demande = DemandeSession::findOrFail($id);

        if ($demande->tutore_id !== Auth::id()) {
            abort(403);
        }

        if ($demande->statut !== 'en_attente') {
            return redirect()->route('demande.show', $id)
                ->with('error', 'Seules les demandes en attente peuvent être modifiées.');
        }

        $matieres = Matiere::orderBy('nom')->get();

        return view('demande.edit', compact('demande', 'matieres'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'matiere'           => 'required|string|max:100',
            'objectifs'         => 'required|string|max:1000',
            'creneaux_preferes' => 'nullable|string|max:255',
        ]);

        $demande = DemandeSession::findOrFail($id);

        if ($demande->tutore_id !== Auth::id()) {
            abort(403);
        }

        $demande->matiere           = $request->matiere;
        $demande->objectifs         = $request->objectifs;
        $demande->creneaux_preferes = $request->creneaux_preferes;
        $demande->save();

        return redirect()->route('demande.show', $id)->with('success', 'Demande modifiée avec succès.');
    }

    public function destroy($id)
    {
        $demande = DemandeSession::findOrFail($id);

        if ($demande->tutore_id !== Auth::id()) {
            abort(403);
        }

        $demande->delete();

        return redirect()->route('demande.index')->with('success', 'Demande supprimée.');
    }
}
