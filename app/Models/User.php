<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'matricule_utilisateur', 'name', 'email', 'password',
        'role_utilisateur', 'etat_utilisateur', 'last_conn_utilisateur',
        'service_id', 'employe_id'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'last_conn_utilisateur' => 'datetime',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // Role checks
    public function isCM(): bool { return $this->role_utilisateur === 'CM'; }
    public function isRS(): bool { return $this->role_utilisateur === 'RS'; }
    public function isDAG(): bool { return $this->role_utilisateur === 'DAG'; }
    public function isSDM(): bool { return $this->role_utilisateur === 'SDM'; }
    public function isDetenteur(): bool { return $this->role_utilisateur === 'DETENTEUR'; }

    public function canManageMateriel(): bool
    {
        return in_array($this->role_utilisateur, ['CM', 'SDM']);
    }

    public function canApproveDemande(): bool
    {
        return in_array($this->role_utilisateur, ['RS', 'CM', 'DAG']);
    }

    // Relations
    public function service() { return $this->belongsTo(Service::class); }
    public function employe() { return $this->belongsTo(Employe::class); }
    public function demandes() { return $this->hasMany(Demande::class, 'demandeur_id'); }
}
