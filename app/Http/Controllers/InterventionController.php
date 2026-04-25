<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\Materiel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterventionController extends Controller
{
    public function index()
    {
        $interventions = Intervention::with(['materiel', 'user'])->latest()->paginate(15);
        return view('intervention.index', compact('interventions'));
    }

    public function create()
    {
        $this->authorize('create', Intervention::class);
        $materiels = Materiel::where('statut_mat', 'affecté')
            ->orWhere('statut_mat', 'en réparation')
            ->get();
        return view('intervention.create', compact('materiels'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Intervention::class);

        $validated = $request->validate([
            'materiel_id'         => 'required|exists:materiels,id',
            'motif_intervention'  => 'required|string',
            'nom_intervenant'     => 'required|string',
            'date_intervention'   => 'required|date',
            'resultat_intervention' => 'nullable|string',
            'type_intervention'   => 'required|in:maintenance,réparation,remplacement',
            'etat_intervention'   => 'required|in:en cours,terminé',
        ]);

        $intervention = Intervention::create([
            ...$validated,
            'code_intervention' => Intervention::generateCode(),
            'user_id'           => Auth::id(),
        ]);

        // Changer état du matériel
        $materiel = Materiel::find($validated['materiel_id']);
        if ($validated['etat_intervention'] === 'en cours') {
            $materiel->update(['etat_mat' => 'défectueux', 'statut_mat' => 'en réparation']);
        } else {
            $materiel->update(['etat_mat' => 'fonctionnel']);
        }

        return redirect()->route('interventions.show', $intervention)
            ->with('success', 'Intervention enregistrée : ' . $intervention->code_intervention);
    }

    public function show(Intervention $intervention)
    {
        $intervention->load(['materiel.affectationActive.employe', 'user']);
        return view('intervention.show', compact('intervention'));
    }

    public function update(Request $request, Intervention $intervention)
    {
        $this->authorize('update', $intervention);

        $validated = $request->validate([
            'resultat_intervention' => 'required|string',
            'etat_intervention'     => 'required|in:en cours,terminé',
            'nouveau_etat_mat'      => 'required|in:fonctionnel,défectueux,irrécupérable',
        ]);

        $intervention->update([
            'resultat_intervention' => $validated['resultat_intervention'],
            'etat_intervention'     => $validated['etat_intervention'],
        ]);

        // Mettre à jour état du matériel
        $intervention->materiel->update(['etat_mat' => $validated['nouveau_etat_mat']]);
        if ($validated['etat_intervention'] === 'terminé') {
            $statut = $intervention->materiel->statut_mat === 'en réparation' ? 'non affecté' : $intervention->materiel->statut_mat;
            $intervention->materiel->update(['statut_mat' => $statut]);
        }

        return redirect()->route('interventions.show', $intervention)
            ->with('success', 'Intervention mise à jour.');
    }
}
