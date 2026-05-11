<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Utilisateur;
use App\Models\ProfilTuteur;
use App\Models\Matiere;
use App\Models\DemandeSession;
use App\Models\SessionTutorat;
use App\Models\Evaluation;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Matières ───────────────────────────────────────
        $matieres = collect([
            'Comptabilité financière',
            'Finance d\'entreprise',
            'Marchés financiers',
            'Économie monétaire',
            'Mathématiques financières',
            'Statistiques',
            'Droit bancaire',
            'Marketing bancaire',
        ])->map(fn ($nom) => Matiere::create(['nom' => $nom]));

        $mapMatiere = $matieres->keyBy('nom');

        // ── Admin ───────────────────────────────────────────
        Utilisateur::create([
            'nom_complet' => 'Admin ESB',
            'email'       => 'admin@esb.tn',
            'password'    => Hash::make('password123'),
            'role'        => 'admin',
        ]);

        // ── Tuteurs ─────────────────────────────────────────
        $tuteursData = [
            [
                'nom_complet'  => 'Amira Ben Salem',
                'email'        => 'amira.bensalem@esb.tn',
                'description'  => 'Passionnée par la comptabilité, j\'aide mes pairs à maîtriser les concepts fondamentaux et avancés. 3ème année Licence.',
                'note_moyenne' => 4.8,
                'nb_sessions'  => 24,
                'matieres'     => ['Comptabilité financière'],
            ],
            [
                'nom_complet'  => 'Mehdi Gharbi',
                'email'        => 'mehdi.gharbi@esb.tn',
                'description'  => 'Spécialisé en finance d\'entreprise, je propose un accompagnement structuré et des cas pratiques. 2ème année Master.',
                'note_moyenne' => 4.9,
                'nb_sessions'  => 38,
                'matieres'     => ['Finance d\'entreprise', 'Marchés financiers'],
            ],
            [
                'nom_complet'  => 'Yasmine Trabelsi',
                'email'        => 'yasmine.trabelsi@esb.tn',
                'description'  => 'Je rends les mathématiques accessibles avec des explications claires et des exercices progressifs. 1ère année Master.',
                'note_moyenne' => 4.7,
                'nb_sessions'  => 19,
                'matieres'     => ['Mathématiques financières', 'Statistiques'],
            ],
            [
                'nom_complet'  => 'Omar Jebali',
                'email'        => 'omar.jebali@esb.tn',
                'description'  => 'Étudiant passionné d\'économie, j\'offre des sessions interactives et orientées compréhension. 3ème année Licence.',
                'note_moyenne' => 4.6,
                'nb_sessions'  => 15,
                'matieres'     => ['Économie monétaire'],
            ],
            [
                'nom_complet'  => 'Salma Mansouri',
                'email'        => 'salma.mansouri@esb.tn',
                'description'  => 'Spécialisée en réglementation bancaire, j\'aide à clarifier les aspects juridiques complexes. 2ème année Master.',
                'note_moyenne' => 4.9,
                'nb_sessions'  => 31,
                'matieres'     => ['Droit bancaire'],
            ],
            [
                'nom_complet'  => 'Karim Hadded',
                'email'        => 'karim.hadded@esb.tn',
                'description'  => 'Axé sur les stratégies marketing et le management moderne dans le secteur bancaire. 1ère année Master.',
                'note_moyenne' => 4.5,
                'nb_sessions'  => 12,
                'matieres'     => ['Marketing bancaire'],
            ],
        ];

        foreach ($tuteursData as $data) {
            $user = Utilisateur::create([
                'nom_complet' => $data['nom_complet'],
                'email'       => $data['email'],
                'password'    => Hash::make('password123'),
                'role'        => 'tuteur',
            ]);

            $profil = ProfilTuteur::create([
                'utilisateur_id' => $user->id,
                'description'    => $data['description'],
                'statut'         => 'validé',
                'note_moyenne'   => $data['note_moyenne'],
                'nb_sessions'    => $data['nb_sessions'],
            ]);

            $ids = collect($data['matieres'])
                ->map(fn ($nom) => $mapMatiere[$nom]->id)
                ->filter()
                ->toArray();

            $profil->matieres()->attach($ids);
        }

        // ── Tutorés ─────────────────────────────────────────
        $tutoresData = [
            ['nom_complet' => 'Mouhib Mejri',       'email' => 'mouhib.mejri@esb.tn'],
            ['nom_complet' => 'Alaeddine Khalledi', 'email' => 'alaeddine.khalledi@esb.tn'],
            ['nom_complet' => 'Oussema Rebai',      'email' => 'oussema.rebai@esb.tn'],
        ];

        foreach ($tutoresData as $data) {
            Utilisateur::create([
                'nom_complet' => $data['nom_complet'],
                'email'       => $data['email'],
                'password'    => Hash::make('password123'),
                'role'        => 'tutoré',
            ]);
        }

        // ── Sample demande + session + evaluation ───────────
        $tutore = Utilisateur::where('email', 'mouhib.mejri@esb.tn')->first();
        $tuteurProfil = ProfilTuteur::whereHas('utilisateur', fn ($q) => $q->where('email', 'amira.bensalem@esb.tn'))->first();

        if ($tutore && $tuteurProfil) {
            $demande = DemandeSession::create([
                'tutore_id'         => $tutore->id,
                'tuteur_id'         => $tuteurProfil->id,
                'matiere'           => 'Comptabilité financière',
                'objectifs'         => 'Révision du chapitre sur les bilans comptables pour l\'examen final.',
                'creneaux_preferes' => 'Jeudi 14h–16h',
                'statut'            => 'acceptée',
            ]);

            $session = SessionTutorat::create([
                'demande_id'   => $demande->id,
                'creneau'      => now()->addDays(3)->setTime(14, 0),
                'lieu_ou_lien' => 'Salle B204 — ESB Campus',
                'statut'       => 'planifiée',
            ]);

            Evaluation::create([
                'session_id'  => $session->id,
                'auteur_id'   => $tutore->id,
                'note'        => 5,
                'commentaire' => 'Très claire, explications excellentes. Je recommande !',
            ]);
        }
    }
}
