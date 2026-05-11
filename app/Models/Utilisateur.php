<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Utilisateur extends Authenticatable
{
    use HasFactory;

    protected $table = 'utilisateurs';

    protected $fillable = ['nom_complet', 'email', 'password', 'role', 'suspended_at'];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'suspended_at' => 'datetime',
    ];

    public function profilTuteur()
    {
        return $this->hasOne(ProfilTuteur::class, 'utilisateur_id');
    }

    public function demandesEnvoyees()
    {
        return $this->hasMany(DemandeSession::class, 'tutore_id');
    }

    public function evaluationsEcrites()
    {
        return $this->hasMany(Evaluation::class, 'auteur_id');
    }

    public function getInitialesAttribute(): string
    {
        $words = explode(' ', $this->nom_complet);
        return strtoupper(
            substr($words[0], 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : '')
        );
    }
}
