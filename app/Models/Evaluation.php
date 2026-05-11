<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    protected $table = 'evaluations';

    protected $fillable = ['session_id', 'auteur_id', 'note', 'commentaire'];

    public function session()
    {
        return $this->belongsTo(SessionTutorat::class, 'session_id');
    }

    public function auteur()
    {
        return $this->belongsTo(Utilisateur::class, 'auteur_id');
    }
}
