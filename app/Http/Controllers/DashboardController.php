<?php

namespace App\Http\Controllers;

use App\Models\Materiel;
use App\Models\Demande;
use App\Models\Intervention;
use App\Models\Affectation;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_materiels'    => Materiel::count(),
            'affectes'           => Materiel::where('statut_mat', 'affecté')->count(),
            'non_affectes'       => Materiel::where('statut_mat', 'non affecté')->count(),
            'en_reparation'      => Materiel::where('statut_mat', 'en réparation')->count(),
            'demandes_en_cours'  => Demande::whereIn('etat_demande', ['EN_COURS_RS', 'EN_COURS_CM', 'EN_COURS_DAG'])->count(),
            'interventions_en_cours' => Intervention::where('etat_intervention', 'en cours')->count(),
        ];

        $recentMateriels = Materiel::with('service')->latest()->take(5)->get();
        $recentDemandes  = Demande::with(['demandeur', 'service'])->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentMateriels', 'recentDemandes'));
    }
}
