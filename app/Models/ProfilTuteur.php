<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProfilTuteur extends Model
{
    use HasFactory;

    protected $table = 'profil_tuteurs';

    protected $fillable = ['utilisateur_id', 'description', 'statut', 'note_moyenne', 'nb_sessions'];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'utilisateur_id');
    }

    public function matieres()
    {
        return $this->belongsToMany(Matiere::class, 'tuteur_matieres', 'tuteur_id', 'matiere_id');
    }

    public function demandesRecues()
    {
        return $this->hasMany(DemandeSession::class, 'tuteur_id');
    }
}
