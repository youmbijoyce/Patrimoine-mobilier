<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    protected $fillable = [
        'code_intervention', 'materiel_id', 'motif_intervention',
        'nom_intervenant', 'date_intervention', 'resultat_intervention',
        'etat_intervention', 'type_intervention', 'user_id'
    ];

    protected $casts = ['date_intervention' => 'date'];

    public function materiel() { return $this->belongsTo(Materiel::class); }
    public function user() { return $this->belongsTo(User::class); }

    public static function generateCode(): string
    {
        $prefix = 'INT-' . date('Y') . '-';
        $last = self::where('code_intervention', 'LIKE', $prefix . '%')->orderByDesc('id')->first();
        $number = $last ? (int)substr($last->code_intervention, strlen($prefix)) + 1 : 1;
        return $prefix . str_pad($number, 5, '0', STR_PAD_LEFT);
    }
}
