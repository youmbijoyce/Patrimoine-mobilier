@extends('layouts.app')
@section('title', 'Détail Intervention')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Intervention {{ $intervention->code_intervention }}</h1>
            <p class="text-muted mb-0">{{ $intervention->date_intervention->format('d/m/Y') }}</p>
        </div>
        <a href="{{ route('interventions.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">Détails de l'intervention</h5></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Code</dt>
                    <dd class="col-sm-8"><code>{{ $intervention->code_intervention }}</code></dd>

                    <dt class="col-sm-4">Matériel</dt>
                    <dd class="col-sm-8">
                        <a href="{{ route('materiels.show', $intervention->materiel) }}" class="text-success fw-semibold">
                            {{ $intervention->materiel->designation_mat }}
                        </a>
                        <small class="text-muted">({{ $intervention->materiel->num_inventaire_mat }})</small>
                    </dd>

                    <dt class="col-sm-4">Service</dt>
                    <dd class="col-sm-8">{{ $intervention->materiel->service?->nom_service ?? '—' }}</dd>

                    <dt class="col-sm-4">Détenteur</dt>
                    <dd class="col-sm-8">{{ $intervention->materiel->affectationActive?->employe?->full_name ?? '—' }}</dd>

                    <dt class="col-sm-4">Type</dt>
                    <dd class="col-sm-8">
                        @php $typeColors = ['maintenance'=>'info','réparation'=>'warning','remplacement'=>'danger']; @endphp
                        <span class="badge bg-{{ $typeColors[$intervention->type_intervention] ?? 'secondary' }}">
                            {{ ucfirst($intervention->type_intervention) }}
                        </span>
                    </dd>

                    <dt class="col-sm-4">Motif</dt>
                    <dd class="col-sm-8">{{ $intervention->motif_intervention }}</dd>

                    <dt class="col-sm-4">Intervenant</dt>
                    <dd class="col-sm-8">{{ $intervention->nom_intervenant }}</dd>

                    <dt class="col-sm-4">Date</dt>
                    <dd class="col-sm-8">{{ $intervention->date_intervention->format('d/m/Y') }}</dd>

                    <dt class="col-sm-4">Résultat</dt>
                    <dd class="col-sm-8">{{ $intervention->resultat_intervention ?? '—' }}</dd>

                    <dt class="col-sm-4">Enregistré par</dt>
                    <dd class="col-sm-8">{{ $intervention->user->name }}</dd>
                </dl>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-body text-center">
                <p class="text-muted mb-1">État de l'intervention</p>
                <span class="badge bg-{{ $intervention->etat_intervention === 'terminé' ? 'success' : 'warning' }} fs-6 px-3 py-2">
                    {{ ucfirst($intervention->etat_intervention) }}
                </span>
            </div>
        </div>

        @if($intervention->etat_intervention === 'en cours' && auth()->user()->isSDM())
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Clôturer l'intervention</h5></div>
            <div class="card-body">
                <form action="{{ route('interventions.terminer', $intervention) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Résultat <span class="text-danger">*</span></label>
                        <textarea name="resultat_intervention" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nouvel état du matériel <span class="text-danger">*</span></label>
                        <select name="nouvel_etat" class="form-select" required>
                            <option value="fonctionnel">Fonctionnel (réparé)</option>
                            <option value="irrécupérable">Irrécupérable</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle me-1"></i> Clôturer
                    </button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
