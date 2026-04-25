@extends('layouts.app')
@section('title', 'Affecter un matériel')
@section('page-title', 'Affecter un matériel (Dotation)')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body px-4 py-3 d-flex gap-4">
                <div><small class="text-muted">N° Inventaire</small><div><code>{{ $materiel->num_inventaire_mat }}</code></div></div>
                <div><small class="text-muted">Désignation</small><div class="fw-600">{{ $materiel->designation_mat }}</div></div>
                <div><small class="text-muted">État</small><div><span class="badge badge-fonctionnel">{{ $materiel->etat_mat }}</span></div></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header px-4 py-3">
                <span class="fw-600"><i class="bi bi-person-check me-2"></i>Formulaire d'affectation</span>
            </div>
            <div class="card-body px-4 py-4">
                <form method="POST" action="{{ route('affectations.store', $materiel) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Bénéficiaire (Détenteur) <span class="text-danger">*</span></label>
                            <select name="employe_id" class="form-select @error('employe_id') is-invalid @enderror" required>
                                <option value="">Sélectionner un employé...</option>
                                @foreach($employes as $e)
                                <option value="{{ $e->id }}" {{ old('employe_id')==$e->id ? 'selected':'' }}>
                                    {{ $e->full_name }} — {{ $e->service->nom_service }}
                                </option>
                                @endforeach
                            </select>
                            @error('employe_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Service d'affectation <span class="text-danger">*</span></label>
                            <select name="service_id" class="form-select @error('service_id') is-invalid @enderror" required>
                                <option value="">Sélectionner un service...</option>
                                @foreach($services as $s)
                                <option value="{{ $s->id }}" {{ old('service_id')==$s->id ? 'selected':'' }}>
                                    {{ $s->nom_service }}
                                </option>
                                @endforeach
                            </select>
                            @error('service_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date d'affectation <span class="text-danger">*</span></label>
                            <input type="date" name="date_affectation" class="form-control"
                                   value="{{ old('date_affectation', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Motif de l'affectation</label>
                            <input type="text" name="motif_affectation" class="form-control"
                                   value="{{ old('motif_affectation') }}" placeholder="Ex: Prise de poste, remplacement...">
                        </div>
                    </div>
                    <div class="mt-4 p-3 rounded" style="background:#f0faf5;font-size:.82rem">
                        <i class="bi bi-file-earmark-check me-1 text-success"></i>
                        Un <strong>Bon de Sortie Permanent (BSP)</strong> sera automatiquement généré après confirmation.
                    </div>
                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-2"></i>Confirmer l'affectation
                        </button>
                        <a href="{{ route('materiels.show', $materiel) }}" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
