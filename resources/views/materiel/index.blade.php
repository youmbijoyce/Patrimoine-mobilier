@extends('layouts.app')
@section('title', 'Liste des matériels')
@section('page-title', 'Gestion des Matériels')

@section('content')
<div class="card">
    <div class="card-header px-4 py-3">
        <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
            <span class="fw-600"><i class="bi bi-box-seam me-2"></i>Liste des matériels</span>
            @if(auth()->user()->isCM())
            <a href="{{ route('materiels.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Ajouter un matériel
            </a>
            @endif
        </div>
    </div>

    {{-- Filtres --}}
    <div class="px-4 pt-3 pb-2 border-bottom" style="background:#fafafa">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Rechercher par désignation, code..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="statut_mat" class="form-select form-select-sm">
                    <option value="">Tous les statuts</option>
                    <option value="affecté" {{ request('statut_mat')=='affecté' ? 'selected':'' }}>Affecté</option>
                    <option value="non affecté" {{ request('statut_mat')=='non affecté' ? 'selected':'' }}>Non affecté</option>
                    <option value="en réparation" {{ request('statut_mat')=='en réparation' ? 'selected':'' }}>En réparation</option>
                    <option value="sorti" {{ request('statut_mat')=='sorti' ? 'selected':'' }}>Sorti</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="service_id" class="form-select form-select-sm">
                    <option value="">Tous les services</option>
                    @foreach($services as $s)
                    <option value="{{ $s->id }}" {{ request('service_id')==$s->id ? 'selected':'' }}>
                        {{ $s->nom_service }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filtrer</button>
                <a href="{{ route('materiels.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Réinitialiser</a>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>N° Inventaire</th>
                    <th>Code</th>
                    <th>Désignation</th>
                    <th>Mode acq.</th>
                    <th>État</th>
                    <th>Statut</th>
                    <th>Service</th>
                    <th>Détenteur actuel</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($materiels as $m)
                <tr>
                    <td><code>{{ $m->num_inventaire_mat }}</code></td>
                    <td><code>{{ $m->code_mat }}</code></td>
                    <td class="fw-500">{{ $m->designation_mat }}</td>
                    <td><span class="badge bg-light text-dark">{{ $m->mode_acq }}</span></td>
                    <td>
                        @php
                            $etatClass = match($m->etat_mat) {
                                'fonctionnel' => 'badge-fonctionnel',
                                'défectueux' => 'badge-defectueux',
                                'irrécupérable' => 'badge-irrecuperable',
                                default => 'bg-secondary'
                            };
                        @endphp
                        <span class="badge {{ $etatClass }}">{{ $m->etat_mat }}</span>
                    </td>
                    <td>
                        @php
                            $statClass = match($m->statut_mat) {
                                'affecté' => 'badge-affecte',
                                'non affecté' => 'badge-non-affecte',
                                'en réparation' => 'badge-en-reparation',
                                default => 'badge-sorti'
                            };
                        @endphp
                        <span class="badge {{ $statClass }}">{{ $m->statut_mat }}</span>
                    </td>
                    <td>{{ $m->service?->nom_service ?? '—' }}</td>
                    <td>{{ $m->affectationActive?->employe?->full_name ?? '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('materiels.show', $m) }}" class="btn btn-sm btn-outline-primary" title="Détails">
                            <i class="bi bi-eye"></i>
                        </a>
                        @if(auth()->user()->isCM() && $m->statut_mat !== 'affecté')
                        <a href="{{ route('materiels.edit', $m) }}" class="btn btn-sm btn-outline-secondary" title="Modifier">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted py-5">
                        <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.3"></i>
                        Aucun matériel trouvé
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center">
        <small class="text-muted">{{ $materiels->total() }} matériel(s) trouvé(s)</small>
        {{ $materiels->links() }}
    </div>
</div>
@endsection
