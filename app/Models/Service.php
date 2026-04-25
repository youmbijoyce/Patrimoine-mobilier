<?php
// app/Models/Service.php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = ['nom_service', 'nom_direction', 'nom_delegation'];

    public function employes() { return $this->hasMany(Employe::class); }
    public function materiels() { return $this->hasMany(Materiel::class); }
    public function affectations() { return $this->hasMany(Affectation::class); }
    public function demandes() { return $this->hasMany(Demande::class); }
}
