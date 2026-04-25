@extends('layouts.app')
@section('title', 'Ajouter un matériel')
@section('page-title', 'Enregistrer un nouveau matériel')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header px-4 py-3">
                <span class="fw-600"><i class="bi bi-plus-circle me-2"></i>Nouveau matériel</span>
            </div>
            <div class="card-body px-4 py-4">
                <form method="POST" action="{{ route('materiels.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Désignation <span class="text-danger">*</span></label>
                            <input type="text" name="designation_mat" class="form-control @error('designation_mat') is-invalid @enderror"
                                   value="{{ old('designation_mat') }}" maxlength="35" required
                                   placeholder="Ex: Ordinateur portable Dell Latitude">
                            @error('designation_mat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Mode d'acquisition <span class="text-danger">*</span></label>
                            <select name="mode_acq" class="form-select @error('mode_acq') is-invalid @enderror" required>
                                <option value="">Sélectionner...</option>
                                <option value="achat" {{ old('mode_acq')=='achat' ? 'selected':'' }}>Achat</option>
                                <option value="don" {{ old('mode_acq')=='don' ? 'selected':'' }}>Don</option>
                                <option value="dotation" {{ old('mode_acq')=='dotation' ? 'selected':'' }}>Dotation</option>
                            </select>
                            @error('mode_acq') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Date d'acquisition <span class="text-danger">*</span></label>
                            <input type="date" name="date_acq_mat" class="form-control @error('date_acq_mat') is-invalid @enderror"
                                   value="{{ old('date_acq_mat', date('Y-m-d')) }}" required>
                            @error('date_acq_mat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Valeur d'acquisition (FCFA)</label>
                            <input type="number" name="valeur_acq" class="form-control @error('valeur_acq') is-invalid @enderror"
                                   value="{{ old('valeur_acq') }}" min="0" step="1" placeholder="0">
                            @error('valeur_acq') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Nom du fournisseur / Provenance</label>
                            <input type="text" name="nom_fourn" class="form-control"
                                   value="{{ old('nom_fourn') }}" placeholder="Ex: CAMTEL, Ambassade USA...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Référence fournisseur (N° de série)</label>
                            <input type="text" name="ref_fourn_mat" class="form-control @error('ref_fourn_mat') is-invalid @enderror"
                                   value="{{ old('ref_fourn_mat') }}" placeholder="Numéro de série unique">
                            @error('ref_fourn_mat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">État du matériel <span class="text-danger">*</span></label>
                            <select name="etat_mat" class="form-select @error('etat_mat') is-invalid @enderror" required>
                                <option value="fonctionnel" {{ old('etat_mat','fonctionnel')=='fonctionnel' ? 'selected':'' }}>Fonctionnel</option>
                                <option value="défectueux" {{ old('etat_mat')=='défectueux' ? 'selected':'' }}>Défectueux</option>
                                <option value="irrécupérable" {{ old('etat_mat')=='irrécupérable' ? 'selected':'' }}>Irrécupérable</option>
                            </select>
                            @error('etat_mat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mt-4 p-3 rounded" style="background:#f0faf5;font-size:.82rem;color:var(--muted)">
                        <i class="bi bi-info-circle me-1"></i>
                        Le <strong>numéro d'inventaire</strong> et le <strong>code matériel</strong> seront générés automatiquement après l'enregistrement.
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-lg me-2"></i>Enregistrer le matériel
                        </button>
                        <a href="{{ route('materiels.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
