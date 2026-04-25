@extends('layouts.app')
@section('title', $materiel->designation_mat)
@section('page-title', 'Détails du matériel')

@section('content')
<div class="mb-3">
    <a href="{{ route('materiels.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Retour à la liste
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        {{-- Info principales --}}
        <div class="card mb-4">
            <div class="card-header px-4 py-3 d-flex justify-content-between align-items-center">
                <span class="fw-600"><i class="bi bi-info-circle me-2"></i>Informations du matériel</span>
                <div class="d-flex gap-2">
                    @php
                        $etatClass = match($materiel->etat_mat) {
                            'fonctionnel' => 'badge-fonctionnel', 'défectueux' => 'badge-defectueux',
                            'irrécupérable' => 'badge-irrecuperable', default => 'bg-secondary'
                        };
                        $statClass = match($materiel->statut_mat) {
                            'affecté' => 'badge-affecte', 'non affecté' => 'badge-non-affecte',
                            'en réparation' => 'badge-en-reparation', default => 'badge-sorti'
                        };
                    @endphp
                    <span class="badge {{ $etatClass }}">{{ $materiel->etat_mat }}</span>
                    <span class="badge {{ $statClass }}">{{ $materiel->statut_mat }}</span>
                </div>
            </div>
            <div class="card-body px-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small">N° Inventaire</label>
                        <div><code class="fs-6">{{ $materiel->num_inventaire_mat }}</code></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Code matériel</label>
                        <div><code>{{ $materiel->code_mat }}</code></div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label text-muted small">Désignation</label>
                        <div class="fw-500">{{ $materiel->designation_mat }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small">Mode d'acquisition</label>
                        <div><span class="badge bg-light text-dark">{{ $materiel->mode_acq }}</span></div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small">Date d'acquisition</label>
                        <div>{{ $materiel->date_acq_mat->format('d/m/Y') }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small">Valeur d'acquisition</label>
                        <div>{{ $materiel->valeur_acq ? number_format($materiel->valeur_acq, 0, ',', ' ') . ' FCFA' : '—' }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small">Fournisseur</label>
                        <div>{{ $materiel->nom_fourn ?? '—' }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Réf. fournisseur</label>
                        <div><code>{{ $materiel->ref_fourn_mat ?? '—' }}</code></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Service d'affectation</label>
                        <div>{{ $materiel->service?->nom_service ?? 'Non affecté' }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Historique des détenteurs --}}
        <div class="card mb-4">
            <div class="card-header px-4 py-3">
                <span class="fw-600"><i class="bi bi-clock-history me-2"></i>Historique des détenteurs</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Détenteur</th>
                            <th>Service</th>
                            <th>Date affectation</th>
                            <th>Motif</th>
                            <th>BSP</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($materiel->affectations->sortByDesc('date_affectation') as $aff)
                        <tr>
                            <td>{{ $aff->employe->full_name }}</td>
                            <td>{{ $aff->service->nom_service }}</td>
                            <td>{{ $aff->date_affectation->format('d/m/Y') }}</td>
                            <td>{{ $aff->motif_affectation ?? '—' }}</td>
                            <td><code>{{ $aff->num_bsp ?? '—' }}</code></td>
                            <td>
                                @if($aff->is_active)
                                    <span class="badge badge-affecte">Actif</span>
                                @else
                                    <span class="badge badge-sorti">Archivé</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">Aucune affectation</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Interventions --}}
        <div class="card">
            <div class="card-header px-4 py-3 d-flex justify-content-between align-items-center">
                <span class="fw-600"><i class="bi bi-tools me-2"></i>Interventions</span>
                @if(auth()->user()->isSDM() || auth()->user()->isCM())
                <a href="{{ route('interventions.create') }}?materiel={{ $materiel->id }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-plus me-1"></i> Nouvelle intervention
                </a>
                @endif
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Code</th><th>Type</th><th>Motif</th><th>Date</th><th>État</th></tr>
                    </thead>
                    <tbody>
                        @forelse($materiel->interventions->sortByDesc('date_intervention') as $int)
                        <tr>
                            <td><code>{{ $int->code_intervention }}</code></td>
                            <td>{{ $int->type_intervention }}</td>
                            <td>{{ Str::limit($int->motif_intervention, 40) }}</td>
                            <td>{{ $int->date_intervention->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge {{ $int->etat_intervention === 'terminé' ? 'badge-fonctionnel' : 'badge-en-reparation' }}">
                                    {{ $int->etat_intervention }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3">Aucune intervention</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Actions sidebar --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header px-4 py-3">
                <span class="fw-600"><i class="bi bi-lightning me-2"></i>Actions</span>
            </div>
            <div class="card-body px-4 py-3 d-grid gap-2">
                @if(auth()->user()->isCM() || auth()->user()->isSDM())
                    @if($materiel->statut_mat === 'non affecté')
                    <a href="{{ route('affectations.create', $materiel) }}" class="btn btn-primary">
                        <i class="bi bi-person-check me-2"></i>Affecter (Dotation)
                    </a>
                    @endif

                    @if($materiel->statut_mat !== 'affecté' && $materiel->statut_mat !== 'sorti')
                    <a href="{{ route('materiels.sortie.form', $materiel) }}" class="btn btn-outline-danger">
                        <i class="bi bi-box-arrow-right me-2"></i>Enregistrer sortie
                    </a>
                    @endif

                    @if(auth()->user()->isCM() && $materiel->statut_mat !== 'affecté')
                    <a href="{{ route('materiels.edit', $materiel) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-pencil me-2"></i>Modifier matériel
                    </a>
                    @endif
                @endif

                @if(auth()->user()->isSDM() || auth()->user()->isDetenteur())
                <a href="{{ route('interventions.create') }}?materiel={{ $materiel->id }}" class="btn btn-outline-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>Signaler incident
                </a>
                @endif

                <a href="{{ route('affectations.index') }}?materiel={{ $materiel->id }}" class="btn btn-outline-secondary">
                    <i class="bi bi-printer me-2"></i>Imprimer liste détenteurs
                </a>
            </div>
        </div>

        {{-- Détenteur actuel --}}
        @if($materiel->affectationActive)
        <div class="card mt-3">
            <div class="card-header px-4 py-3">
                <span class="fw-600"><i class="bi bi-person me-2"></i>Détenteur actuel</span>
            </div>
            <div class="card-body px-4">
                <div class="fw-600">{{ $materiel->affectationActive->employe->full_name }}</div>
                <div class="text-muted small">{{ $materiel->affectationActive->service->nom_service }}</div>
                <div class="text-muted small mt-1">
                    Depuis le {{ $materiel->affectationActive->date_affectation->format('d/m/Y') }}
                </div>
                <div class="mt-2">
                    <code class="small">{{ $materiel->affectationActive->num_bsp }}</code>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
