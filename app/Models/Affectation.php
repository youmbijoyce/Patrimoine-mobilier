<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Affectation extends Model
{
    use HasFactory;

    protected $fillable = [
        'materiel_id',
        'employe_id',
        'service_id',
        'date_affectation',
        'motif_affectation',
        'is_active',
        'num_bsp',
    ];

    protected $casts = [
        'date_affectation' => 'date',
        'is_active' => 'boolean',
    ];

    public function materiel()
    {
        return $this->belongsTo(Materiel::class);
    }

    public function employe()
    {
        return $this->belongsTo(Employe::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public static function generateNumBSP(): string
    {
        $prefix = 'BSP-' . date('Y') . '-';
        $last = self::where('num_bsp', 'LIKE', $prefix . '%')
            ->orderByDesc('id')->first();
        $number = $last ? (int)substr($last->num_bsp, strlen($prefix)) + 1 : 1;
        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}
