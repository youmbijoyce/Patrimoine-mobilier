@extends('layouts.app')
@section('title', 'Nouvelle demande')
@section('page-title', 'Effectuer une demande de matériel')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header px-4 py-3">
                <span class="fw-600"><i class="bi bi-file-earmark-plus me-2"></i>Nouvelle demande de matériel</span>
            </div>
            <div class="card-body px-4 py-4">
                <form method="POST" action="{{ route('demandes.store') }}" id="demandeForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Service demandeur <span class="text-danger">*</span></label>
                        <select name="service_id" class="form-select" required>
                            <option value="">Sélectionner...</option>
                            @foreach($services as $s)
                            <option value="{{ $s->id }}" {{ (old('service_id', auth()->user()->service_id)==$s->id) ? 'selected':'' }}>
                                {{ $s->nom_service }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motif de la demande <span class="text-danger">*</span></label>
                        <input type="text" name="motif_demande" class="form-control" required
                               value="{{ old('motif_demande') }}" placeholder="Ex: Besoin de nouveaux équipements informatiques">
                    </div>

                    {{-- Corps de la demande --}}
                    <div class="mb-3">
                        <label class="form-label">Liste du matériel requis <span class="text-danger">*</span></label>
                        <div id="materiel-list" class="mb-2"></div>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="addItem">
                            <i class="bi bi-plus me-1"></i> Ajouter un matériel
                        </button>
                        <input type="hidden" name="contenu_demande" id="contenu_demande">
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary px-4" id="submitBtn">
                            <i class="bi bi-send me-2"></i>Envoyer la demande
                        </button>
                        <a href="{{ route('demandes.index') }}" class="btn btn-outline-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let items = [];

function renderItems() {
    const container = document.getElementById('materiel-list');
    if (items.length === 0) {
        container.innerHTML = '<p class="text-muted small">Aucun matériel ajouté. Cliquez sur "Ajouter un matériel".</p>';
    } else {
        container.innerHTML = items.map((item, i) => `
            <div class="d-flex gap-2 mb-2 align-items-center p-2 rounded" style="background:#f5f7fa">
                <span class="fw-500 flex-grow-1">${item.designation} <span class="text-muted">×${item.quantite}</span></span>
                <span class="text-muted small">${item.motif || ''}</span>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItem(${i})">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `).join('');
    }
    document.getElementById('contenu_demande').value = JSON.stringify(items);
}

function removeItem(i) {
    items.splice(i, 1);
    renderItems();
}

document.getElementById('addItem').addEventListener('click', function() {
    const designation = prompt('Désignation du matériel requis :');
    if (!designation || designation.trim() === '') return;
    const quantite = parseInt(prompt('Quantité :', '1')) || 1;
    const motif = prompt('Précision / motif (optionnel) :') || '';
    items.push({ designation: designation.trim(), quantite, motif });
    renderItems();
});

document.getElementById('demandeForm').addEventListener('submit', function(e) {
    if (items.length === 0) {
        e.preventDefault();
        alert('Veuillez ajouter au moins un matériel à la demande.');
    }
});

renderItems();
</script>
@endpush
@endsection
