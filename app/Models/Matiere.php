<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Matiere extends Model
{
    protected $table = 'matieres';
    protected $fillable = ['nom'];
    public $timestamps = false;

    public function tuteurs()
    {
        return $this->belongsToMany(ProfilTuteur::class, 'tuteur_matieres', 'matiere_id', 'tuteur_id');
    }
}
