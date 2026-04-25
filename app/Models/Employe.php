<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employe extends Model
{
    protected $fillable = [
        'matricule_employe', 'nom_empl', 'prenom_empl',
        'nom_poste_emp', 'code_poste', 'prise_service_emp',
        'sup_hierarchique', 'service_id'
    ];

    protected $casts = ['prise_service_emp' => 'date'];

    public function service() { return $this->belongsTo(Service::class); }
    public function affectations() { return $this->hasMany(Affectation::class); }
    public function user() { return $this->hasOne(User::class); }

    public function getFullNameAttribute(): string
    {
        return $this->prenom_empl . ' ' . $this->nom_empl;
    }
}
