<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DemandeSession extends Model
{
    use HasFactory;

    protected $table = 'demande_sessions';

    protected $fillable = ['tutore_id', 'tuteur_id', 'matiere', 'objectifs', 'creneaux_preferes', 'statut'];

    public function tutore()
    {
        return $this->belongsTo(Utilisateur::class, 'tutore_id');
    }

    public function tuteur()
    {
        return $this->belongsTo(ProfilTuteur::class, 'tuteur_id');
    }

    public function session()
    {
        return $this->hasOne(SessionTutorat::class, 'demande_id');
    }
}
