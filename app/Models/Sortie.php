<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sortie extends Model
{
    protected $fillable = [
        'materiel_id', 'user_id', 'motif_sortie_mat',
        'date_sortie', 'type_sortie', 'num_bon_sortie'
    ];

    protected $casts = ['date_sortie' => 'date'];

    public function materiel() { return $this->belongsTo(Materiel::class); }
    public function user() { return $this->belongsTo(User::class); }

    public static function generateNumBon(): string
    {
        $prefix = 'BS-' . date('Y') . '-';
        $last = self::where('num_bon_sortie', 'LIKE', $prefix . '%')->orderByDesc('id')->first();
        $number = $last ? (int)substr($last->num_bon_sortie, strlen($prefix)) + 1 : 1;
        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}
