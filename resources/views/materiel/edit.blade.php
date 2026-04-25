@extends('layouts.app')
@section('title', 'Modifier Matériel')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Modifier le Matériel</h1>
            <p class="text-muted mb-0">{{ $materiel->num_inventaire_mat }} — {{ $materiel->designation_mat }}</p>
        </div>
        <a href="{{ route('materiels.show', $materiel) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card">
    <div class="card-body p-4">
        <form action="{{ route('materiels.update', $materiel) }}" method="POST">
            @csrf @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Désignation <span class="text-danger">*</span></label>
                    <input type="text" name="designation_mat" class="form-control @error('designation_mat') is-invalid @enderror"
                           value="{{ old('designation_mat', $materiel->designation_mat) }}" maxlength="35" required>
                    @error('designation_mat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Date d'acquisition <span class="text-danger">*</span></label>
                    <input type="date" name="date_acq_mat" class="form-control @error('date_acq_mat') is-invalid @enderror"
                           value="{{ old('date_acq_mat', $materiel->date_acq_mat?->format('Y-m-d')) }}" required>
                    @error('date_acq_mat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Valeur d'acquisition (FCFA)</label>
                    <input type="number" name="valeur_acq" class="form-control @error('valeur_acq') is-invalid @enderror"
                           value="{{ old('valeur_acq', $materiel->valeur_acq) }}" min="0" step="1">
                    @error('valeur_acq')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nom du fournisseur</label>
                    <input type="text" name="nom_fourn" class="form-control"
                           value="{{ old('nom_fourn', $materiel->nom_fourn) }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">État du matériel <span class="text-danger">*</span></label>
                    <select name="etat_mat" class="form-select @error('etat_mat') is-invalid @enderror" required>
                        @foreach(['fonctionnel', 'défectueux', 'irrécupérable'] as $etat)
                            <option value="{{ $etat }}" {{ old('etat_mat', $materiel->etat_mat) === $etat ? 'selected' : '' }}>
                                {{ ucfirst($etat) }}
                            </option>
                        @endforeach
                    </select>
                    @error('etat_mat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Statut <span class="text-danger">*</span></label>
                    <select name="statut_mat" class="form-select @error('statut_mat') is-invalid @enderror" required>
                        @foreach(['non affecté', 'en réparation', 'sorti', 'hors service'] as $statut)
                            <option value="{{ $statut }}" {{ old('statut_mat', $materiel->statut_mat) === $statut ? 'selected' : '' }}>
                                {{ ucfirst($statut) }}
                            </option>
                        @endforeach
                    </select>
                    @error('statut_mat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-check-lg me-1"></i> Confirmer la modification
                </button>
                <a href="{{ route('materiels.show', $materiel) }}" class="btn btn-light">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection
