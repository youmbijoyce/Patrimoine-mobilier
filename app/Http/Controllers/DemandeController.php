<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Service;
use App\Models\Materiel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemandeController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = Demande::with(['demandeur', 'service']);

        // Filtrage selon le rôle
        if ($user->isDetenteur() || $user->isRS()) {
            $query->where('demandeur_id', $user->id)
                  ->orWhere('service_id', $user->service_id);
        } elseif ($user->isRS()) {
            $query->where('etat_demande', 'EN_COURS_RS')
                  ->orWhere('service_id', $user->service_id);
        } elseif ($user->isCM()) {
            $query->whereIn('etat_demande', ['EN_COURS_CM', 'EN_COURS_DAG', 'APPROUVEE', 'REJETEE']);
        } elseif ($user->isDAG()) {
            $query->whereIn('etat_demande', ['EN_COURS_DAG', 'APPROUVEE', 'REJETEE']);
        }

        $demandes = $query->latest()->paginate(15);
        return view('demande.index', compact('demandes'));
    }

    public function create()
    {
        $services = Service::all();
        return view('demande.create', compact('services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'motif_demande'   => 'required|string',
            'contenu_demande' => 'required|string', // JSON array des matériels demandés
            'service_id'      => 'required|exists:services,id',
        ]);

        // Valider que contenu_demande est un JSON valide
        $contenu = json_decode($validated['contenu_demande'], true);
        if (!$contenu || !is_array($contenu) || count($contenu) === 0) {
            return back()->withErrors(['contenu_demande' => 'Veuillez ajouter au moins un matériel à la demande.']);
        }

        $demande = Demande::create([
            'code_demande'    => Demande::generateCodeDemande(),
            'motif_demande'   => $validated['motif_demande'],
            'contenu_demande' => $validated['contenu_demande'],
            'etat_demande'    => 'EN_COURS_RS',
            'date_demande'    => now()->toDateString(),
            'demandeur_id'    => Auth::id(),
            'service_id'      => $validated['service_id'],
        ]);

        // Notifier le RS (via notification Laravel - à configurer)
        // Notification::send($rs, new NouvelleDemandeNotification($demande));

        return redirect()->route('demandes.show', $demande)
            ->with('success', 'Demande envoyée avec succès. Code : ' . $demande->code_demande);
    }

    public function show(Demande $demande)
    {
        $demande->load(['demandeur', 'service']);
        return view('demande.show', compact('demande'));
    }

    public function traiter(Request $request, Demande $demande)
    {
        $this->authorize('traiter', $demande);

        $validated = $request->validate([
            'decision'     => 'required|in:accepter,rejeter',
            'motif_rejet'  => 'required_if:decision,rejeter|nullable|string',
        ]);

        $user = Auth::user();
        $decision = $validated['decision'];

        if ($decision === 'rejeter') {
            $demande->update([
                'etat_demande' => 'REJETEE',
                'motif_rejet'  => $validated['motif_rejet'],
            ]);
            return redirect()->route('demandes.index')
                ->with('success', 'Demande rejetée.');
        }

        // Accepter : avancer dans le workflow selon le rôle
        if ($user->isRS() && $demande->etat_demande === 'EN_COURS_RS') {
            $demande->update([
                'etat_demande'   => 'EN_COURS_CM',
                'validated_rs_at' => now(),
            ]);
        } elseif ($user->isCM() && $demande->etat_demande === 'EN_COURS_CM') {
            $demande->update([
                'etat_demande'    => 'EN_COURS_DAG',
                'validated_cm_at' => now(),
            ]);
        } elseif ($user->isDAG() && $demande->etat_demande === 'EN_COURS_DAG') {
            $bsp = 'BSP-DEM-' . date('Y') . '-' . str_pad($demande->id, 5, '0', STR_PAD_LEFT);
            $demande->update([
                'etat_demande'     => 'APPROUVEE',
                'validated_dag_at' => now(),
                'num_bsp'          => $bsp,
            ]);
        }

        return redirect()->route('demandes.show', $demande)
            ->with('success', 'Demande traitée avec succès.');
    }
}
