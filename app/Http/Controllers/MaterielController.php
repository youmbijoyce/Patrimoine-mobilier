<?php

namespace App\Http\Controllers;

use App\Models\Materiel;
use App\Models\Service;
use App\Models\Affectation;
use App\Models\Sortie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MaterielController extends Controller
{
    public function index(Request $request)
    {
        $query = Materiel::with(['service', 'affectationActive.employe']);

        // Filtres
        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }
        if ($request->filled('statut_mat')) {
            $query->where('statut_mat', $request->statut_mat);
        }
        if ($request->filled('etat_mat')) {
            $query->where('etat_mat', $request->etat_mat);
        }
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function($sq) use ($q) {
                $sq->where('designation_mat', 'like', "%$q%")
                   ->orWhere('code_mat', 'like', "%$q%")
                   ->orWhere('num_inventaire_mat', 'like', "%$q%");
            });
        }

        $materiels = $query->latest()->paginate(15)->withQueryString();
        $services = Service::all();

        return view('materiel.index', compact('materiels', 'services'));
    }

    public function create()
    {
        $this->authorize('create', Materiel::class);
        return view('materiel.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Materiel::class);

        $validated = $request->validate([
            'designation_mat'  => 'required|string|max:35',
            'date_acq_mat'     => 'required|date',
            'valeur_acq'       => 'nullable|numeric|min:0',
            'ref_fourn_mat'    => 'nullable|string|unique:materiels',
            'nom_fourn'        => 'nullable|string',
            'mode_acq'         => 'required|in:don,achat,dotation',
            'etat_mat'         => 'required|in:fonctionnel,défectueux,irrécupérable',
        ]);

        $validated['num_inventaire_mat'] = Materiel::generateNumInventaire();
        $validated['code_mat']           = Materiel::generateCodeMat();
        $validated['statut_mat']         = 'non affecté';

        $materiel = Materiel::create($validated);

        return redirect()->route('materiels.show', $materiel)
            ->with('success', 'Matériel enregistré avec succès. N° Inventaire : ' . $materiel->num_inventaire_mat);
    }

    public function show(Materiel $materiel)
    {
        $materiel->load([
            'service',
            'affectations.employe',
            'affectations.service',
            'interventions.user',
            'sorties.user'
        ]);
        return view('materiel.show', compact('materiel'));
    }

    public function edit(Materiel $materiel)
    {
        $this->authorize('update', $materiel);
        // On ne peut modifier un matériel déjà affecté
        if ($materiel->statut_mat === 'affecté') {
            return back()->with('error', 'Impossible de modifier un matériel déjà affecté.');
        }
        return view('materiel.edit', compact('materiel'));
    }

    public function update(Request $request, Materiel $materiel)
    {
        $this->authorize('update', $materiel);

        if ($materiel->statut_mat === 'affecté') {
            return back()->with('error', 'Impossible de modifier un matériel déjà affecté.');
        }

        $validated = $request->validate([
            'designation_mat' => 'required|string|max:35',
            'date_acq_mat'    => 'required|date',
            'valeur_acq'      => 'nullable|numeric|min:0',
            'nom_fourn'       => 'nullable|string',
            'etat_mat'        => 'required|in:fonctionnel,défectueux,irrécupérable',
            'statut_mat'      => 'required|in:affecté,non affecté,en réparation,sorti,hors service',
        ]);

        $materiel->update($validated);

        return redirect()->route('materiels.show', $materiel)
            ->with('success', 'Matériel modifié avec succès.');
    }

    // Sortie d'un matériel
    public function sortieForm(Materiel $materiel)
    {
        $this->authorize('sortie', $materiel);
        if ($materiel->statut_mat === 'affecté') {
            return back()->with('error', 'Impossible de sortir un matériel actuellement affecté.');
        }
        return view('materiel.sortie', compact('materiel'));
    }

    public function sortieStore(Request $request, Materiel $materiel)
    {
        $this->authorize('sortie', $materiel);

        if ($materiel->statut_mat === 'affecté') {
            return back()->with('error', 'Impossible de sortir un matériel actuellement affecté.');
        }

        $validated = $request->validate([
            'motif_sortie_mat' => 'required|string',
            'date_sortie'      => 'required|date',
            'type_sortie'      => 'required|in:rebut,hors service,transfert,perte',
        ]);

        DB::transaction(function () use ($materiel, $validated) {
            $sortie = Sortie::create([
                ...$validated,
                'materiel_id'    => $materiel->id,
                'user_id'        => Auth::id(),
                'num_bon_sortie' => Sortie::generateNumBon(),
            ]);

            $materiel->update(['statut_mat' => 'sorti']);
        });

        return redirect()->route('materiels.index')
            ->with('success', 'Sortie du matériel enregistrée avec succès.');
    }

    // Inventaire par service (filtre)
    public function inventaireParService(Request $request)
    {
        $query = Materiel::with(['service', 'affectationActive.employe']);

        if ($request->filled('service_id')) {
            $query->where('service_id', $request->service_id);
        }
        if ($request->filled('statut_mat')) {
            $query->where('statut_mat', $request->statut_mat);
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', '<=', $request->date);
        }

        $materiels = $query->get();
        $services  = Service::all();

        return view('materiel.inventaire', compact('materiels', 'services'));
    }
}
