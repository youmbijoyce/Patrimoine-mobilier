<?php

namespace App\Http\Controllers;

use App\Models\Materiel;
use App\Models\Affectation;
use App\Models\Employe;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AffectationController extends Controller
{
    public function create(Materiel $materiel)
    {
        $this->authorize('affecter', $materiel);
        $employes = Employe::with('service')->get();
        $services = Service::all();
        return view('affectation.create', compact('materiel', 'employes', 'services'));
    }

    public function store(Request $request, Materiel $materiel)
    {
        $this->authorize('affecter', $materiel);

        if ($materiel->statut_mat === 'affecté') {
            return back()->with('error', 'Ce matériel est déjà affecté.');
        }

        $validated = $request->validate([
            'employe_id'        => 'required|exists:employes,id',
            'service_id'        => 'required|exists:services,id',
            'date_affectation'  => 'required|date',
            'motif_affectation' => 'nullable|string',
        ]);

        DB::transaction(function () use ($materiel, $validated) {
            // Désactiver toute affectation précédente
            $materiel->affectations()->update(['is_active' => false]);

            $affectation = Affectation::create([
                ...$validated,
                'materiel_id' => $materiel->id,
                'is_active'   => true,
                'num_bsp'     => Affectation::generateNumBSP(),
            ]);

            $materiel->update([
                'statut_mat' => 'affecté',
                'service_id' => $validated['service_id'],
            ]);
        });

        return redirect()->route('materiels.show', $materiel)
            ->with('success', 'Dotation enregistrée avec succès. BSP généré.');
    }

    public function index(Request $request)
    {
        $query = Affectation::with(['materiel', 'employe', 'service'])
            ->where('is_active', true);

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }
        if ($request->filled('date')) {
            $query->whereDate('date_affectation', '<=', $request->date);
        }

        $affectations = $query->latest()->paginate(15)->withQueryString();
        $services = Service::all();

        return view('affectation.index', compact('affectations', 'services'));
    }
}
