@extends('layouts.app')
@section('title', 'Inventaire par Service')

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Inventaire par Service</h1>
    <p class="text-muted">Filtrez l'inventaire par service, statut et date</p>
</div>

{{-- Filtres --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('materiels.inventaire') }}" class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Service</label>
                <select name="service_id" class="form-select">
                    <option value="">Tous les services</option>
                    @foreach($services as $service)
                        <option value="{{ $service->id }}" {{ request('service_id') == $service->id ? 'selected' : '' }}>
                            {{ $service->nom_service }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Statut</label>
                <select name="statut_mat" class="form-select">
                    <option value="">Tous</option>
                    <option value="affecté" {{ request('statut_mat') === 'affecté' ? 'selected' : '' }}>Affecté</option>
                    <option value="non affecté" {{ request('statut_mat') === 'non affecté' ? 'selected' : '' }}>Non affecté</option>
                    <option value="en réparation" {{ request('statut_mat') === 'en réparation' ? 'selected' : '' }}>En réparation</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Au plus tard le</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-funnel me-1"></i> Filtrer
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Résultats --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $materiels->count() }} matériels trouvés</h5>
        <a href="{{ route('materiels.inventaire', array_merge(request()->all(), ['export' => 'pdf'])) }}"
           class="btn btn-sm btn-outline-danger">
            <i class="bi bi-file-earmark-pdf me-1"></i> Exporter PDF
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>N° Inventaire</th>
                        <th>Désignation</th>
                        <th>Service</th>
                        <th>Détenteur actuel</th>
                        <th>État</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materiels as $m)
                    <tr>
                        <td><code class="text-success">{{ $m->num_inventaire_mat }}</code></td>
                        <td class="fw-semibold">{{ $m->designation_mat }}</td>
                        <td>{{ $m->service?->nom_service ?? '—' }}</td>
                        <td>
                            @if($m->affectationActive)
                                {{ $m->affectationActive->employe->full_name }}
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            @php $etatColors = ['fonctionnel'=>'success','défectueux'=>'warning','irrécupérable'=>'danger']; @endphp
                            <span class="badge bg-{{ $etatColors[$m->etat_mat] ?? 'secondary' }}">{{ $m->etat_mat }}</span>
                        </td>
                        <td>
                            @php $statutColors = ['affecté'=>'success','non affecté'=>'secondary','en réparation'=>'warning','sorti'=>'dark','hors service'=>'danger']; @endphp
                            <span class="badge bg-{{ $statutColors[$m->statut_mat] ?? 'secondary' }}">{{ $m->statut_mat }}</span>
                        </td>
                        <td>
                            <a href="{{ route('materiels.show', $m) }}" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Aucun matériel trouvé</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
