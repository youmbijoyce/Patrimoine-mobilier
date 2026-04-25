<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    use HasFactory;

    protected $fillable = [
        'code_demande',
        'motif_demande',
        'contenu_demande',
        'etat_demande',
        'date_demande',
        'demandeur_id',
        'service_id',
        'num_bsp',
        'validated_rs_at',
        'validated_cm_at',
        'validated_dag_at',
        'motif_rejet',
    ];

    protected $casts = [
        'date_demande' => 'date',
        'validated_rs_at' => 'datetime',
        'validated_cm_at' => 'datetime',
        'validated_dag_at' => 'datetime',
    ];

    public function demandeur()
    {
        return $this->belongsTo(User::class, 'demandeur_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public static function generateCodeDemande(): string
    {
        $prefix = 'DEM-' . date('Y') . '-';
        $last = self::where('code_demande', 'LIKE', $prefix . '%')
            ->orderByDesc('id')->first();
        $number = $last ? (int)substr($last->code_demande, strlen($prefix)) + 1 : 1;
        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    public function getContenuDemandeArrayAttribute()
    {
        return json_decode($this->contenu_demande, true) ?? [];
    }

    public function getEtatLabelAttribute(): string
    {
        return match($this->etat_demande) {
            'EN_COURS_RS'  => 'En attente Responsable Service',
            'EN_COURS_CM'  => 'En attente Comptabilité Matière',
            'EN_COURS_DAG' => 'En attente DAG',
            'APPROUVEE'    => 'Approuvée',
            'REJETEE'      => 'Rejetée',
            default        => $this->etat_demande,
        };
    }

    public function getEtatColorAttribute(): string
    {
        return match($this->etat_demande) {
            'EN_COURS_RS', 'EN_COURS_CM', 'EN_COURS_DAG' => 'warning',
            'APPROUVEE' => 'success',
            'REJETEE'   => 'danger',
            default     => 'secondary',
        };
    }
}
