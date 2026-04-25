@extends('layouts.app')
@section('title', 'Nouvelle Intervention')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="page-title">Enregistrer une Intervention</h1>
        <a href="{{ route('interventions.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('interventions.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Matériel <span class="text-danger">*</span></label>
                    <select name="materiel_id" id="materielSelect"
                            class="form-select @error('materiel_id') is-invalid @enderror" required>
                        <option value="">-- Rechercher un matériel --</option>
                        @foreach($materiels as $m)
                            <option value="{{ $m->id }}"
                                    data-detenteur="{{ $m->affectationActive?->employe?->full_name ?? '—' }}"
                                    data-service="{{ $m->service?->nom_service ?? '—' }}"
                                    {{ old('materiel_id') == $m->id ? 'selected' : '' }}>
                                [{{ $m->code_mat }}] {{ $m->designation_mat }}
                            </option>
                        @endforeach
                    </select>
                    @error('materiel_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Type d'intervention <span class="text-danger">*</span></label>
                    <select name="type_intervention" class="form-select @error('type_intervention') is-invalid @enderror" required>
                        <option value="">-- Choisir --</option>
                        <option value="maintenance" {{ old('type_intervention') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        <option value="réparation" {{ old('type_intervention') === 'réparation' ? 'selected' : '' }}>Réparation</option>
                        <option value="remplacement" {{ old('type_intervention') === 'remplacement' ? 'selected' : '' }}>Remplacement</option>
                    </select>
                    @error('type_intervention')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Infos auto-chargées --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Détenteur actuel</label>
                    <input type="text" id="detenteurInfo" class="form-control bg-light" readonly value="—">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Service d'affectation</label>
                    <input type="text" id="serviceInfo" class="form-control bg-light" readonly value="—">
                </div>

                <div class="col-md-12">
                    <label class="form-label fw-semibold">Motif de l'intervention <span class="text-danger">*</span></label>
                    <input type="text" name="motif_intervention"
                           class="form-control @error('motif_intervention') is-invalid @enderror"
                           value="{{ old('motif_intervention') }}" required>
                    @error('motif_intervention')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nom de l'intervenant <span class="text-danger">*</span></label>
                    <input type="text" name="nom_intervenant"
                           class="form-control @error('nom_intervenant') is-invalid @enderror"
                           value="{{ old('nom_intervenant') }}" required>
                    @error('nom_intervenant')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Date de l'intervention <span class="text-danger">*</span></label>
                    <input type="date" name="date_intervention"
                           class="form-control @error('date_intervention') is-invalid @enderror"
                           value="{{ old('date_intervention', date('Y-m-d')) }}" required>
                    @error('date_intervention')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Résultat de l'intervention</label>
                    <textarea name="resultat_intervention" class="form-control" rows="3"
                              placeholder="Décrivez le résultat...">{{ old('resultat_intervention') }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-clipboard-check me-1"></i> Enregistrer l'intervention
                </button>
                <a href="{{ route('interventions.index') }}" class="btn btn-light">Annuler</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('materielSelect').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    document.getElementById('detenteurInfo').value = selected.dataset.detenteur || '—';
    document.getElementById('serviceInfo').value    = selected.dataset.service || '—';
});
</script>
@endpush
@endsection
