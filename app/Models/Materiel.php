<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Materiel extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'num_inventaire_mat',
        'code_mat',
        'designation_mat',
        'date_acq_mat',
        'valeur_acq',
        'ref_fourn_mat',
        'nom_fourn',
        'mode_acq',
        'etat_mat',
        'statut_mat',
        'service_id',
    ];

    protected $casts = [
        'date_acq_mat' => 'date',
    ];

    // Relations
    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function affectations()
    {
        return $this->hasMany(Affectation::class);
    }

    public function affectationActive()
    {
        return $this->hasOne(Affectation::class)->where('is_active', true)->latest();
    }

    public function sorties()
    {
        return $this->hasMany(Sortie::class);
    }

    public function interventions()
    {
        return $this->hasMany(Intervention::class);
    }

    // Scopes
    public function scopeNonAffecte($query)
    {
        return $query->where('statut_mat', 'non affecté');
    }

    public function scopeAffecte($query)
    {
        return $query->where('statut_mat', 'affecté');
    }

    public function scopeParService($query, $serviceId)
    {
        return $query->where('service_id', $serviceId);
    }

    // Helpers
    public static function generateNumInventaire(): string
    {
        $prefix = 'INV-' . date('Y') . '-';
        $last = self::where('num_inventaire_mat', 'LIKE', $prefix . '%')
            ->orderByDesc('id')->first();
        $number = $last ? (int)substr($last->num_inventaire_mat, strlen($prefix)) + 1 : 1;
        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public static function generateCodeMat(): string
    {
        $prefix = 'MAT';
        $last = self::orderByDesc('id')->first();
        $number = $last ? $last->id + 1 : 1;
        return $prefix . str_pad($number, 7, '0', STR_PAD_LEFT);
    }
}
