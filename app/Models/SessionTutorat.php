<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SessionTutorat extends Model
{
    protected $table = 'sessions';

    protected $fillable = ['demande_id', 'creneau', 'lieu_ou_lien', 'statut'];

    protected $casts = ['creneau' => 'datetime'];

    public function demande()
    {
        return $this->belongsTo(DemandeSession::class, 'demande_id');
    }

    public function evaluation()
    {
        return $this->hasOne(Evaluation::class, 'session_id');
    }
}
