@extends('layouts.app')
@section('title', 'Sortie matériel')
@section('page-title', 'Enregistrer une sortie')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="alert alert-warning d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>Vous êtes sur le point d'enregistrer la sortie du matériel <strong>{{ $materiel->designation_mat }}</strong>. Cette action est irréversible.</span>
        </div>
        <div class="card">
            <div class="card-header px-4 py-3">
                <span class="fw-600"><i class="bi bi-box-arrow-right me-2 text-danger"></i>Sortie — {{ $materiel->designation_mat }}</span>
            </div>
            <div class="card-body px-4">
                <div class="row g-2 mb-4 p-3 rounded" style="background:#f5f7fa">
                    <div class="col-6"><small class="text-muted">N° Inventaire</small><div><code>{{ $materiel->num_inventaire_mat }}</code></div></div>
                    <div class="col-6"><small class="text-muted">Code</small><div><code>{{ $materiel->code_mat }}</code></div></div>
                </div>
                <form method="POST" action="{{ route('materiels.sortie.store', $materiel) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Motif de sortie <span class="text-danger">*</span></label>
                        <input type="text" name="motif_sortie_mat" class="form-control" required
                               value="{{ old('motif_sortie_mat') }}" placeholder="Ex: Matériel hors d'usage, obsolescence...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date de sortie <span class="text-danger">*</span></label>
                        <input type="date" name="date_sortie" class="form-control" required
                               value="{{ old('date_sortie', date('Y-m-d')) }}">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Type de sortie <span class="text-danger">*</span></label>
                        <select name="type_sortie" class="form-select" required>
                            <option value="rebut" {{ old('type_sortie')=='rebut'?'selected':'' }}>Mise au rebut</option>
                            <option value="hors service" {{ old('type_sortie')=='hors service'?'selected':'' }}>Hors service</option>
                            <option value="transfert" {{ old('type_sortie')=='transfert'?'selected':'' }}>Transfert</option>
                            <option value="perte" {{ old('type_sortie')=='perte'?'selected':'' }}>Perte / Vol</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="bi bi-check-lg me-2"></i>Confirmer la sortie
                        </button>
                        <a href="{{ route('materiels.show', $materiel) }}" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
