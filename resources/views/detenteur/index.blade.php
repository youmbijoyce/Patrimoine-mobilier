@extends('layouts.app')
@section('title', 'Liste des Détenteurs')

@section('content')
<div class="page-header mb-4">
    <h1 class="page-title">Détenteurs par Service</h1>
    <p class="text-muted">Filtrez et exportez la liste des détenteurs de matériels</p>
</div>

{{-- Filtres --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('detenteurs.index') }}" class="row g-3">
            <div class="col-md-5">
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
            <div class="col-md-4">
                <label class="form-label fw-semibold">Date d'attribution</label>
                <input type="date" name="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-success flex-grow-1">
                    <i class="bi bi-funnel me-1"></i> Filtrer
                </button>
                <a href="{{ route('detenteurs.index', array_merge(request()->all(), ['export'=>'pdf'])) }}"
                   class="btn btn-outline-danger">
                    <i class="bi bi-file-pdf"></i>
                </a>
                <a href="{{ route('detenteurs.index', array_merge(request()->all(), ['export'=>'csv'])) }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-filetype-csv"></i>
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">{{ $affectations->total() }} détenteurs</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>N° Inventaire</th>
                        <th>Matériel</th>
                        <th>Détenteur</th>
                        <th>Service</th>
                        <th>Date attribution</th>
                        <th>N° BSP</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($affectations as $aff)
                    <tr>
                        <td><code class="text-success">{{ $aff->materiel->num_inventaire_mat }}</code></td>
                        <td class="fw-semibold">{{ $aff->materiel->designation_mat }}</td>
                        <td>{{ $aff->employe->full_name }}</td>
                        <td>{{ $aff->service->nom_service }}</td>
                        <td>{{ $aff->date_affectation->format('d/m/Y') }}</td>
                        <td>
                            @if($aff->num_bsp)
                                <code>{{ $aff->num_bsp }}</code>
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('materiels.show', $aff->materiel) }}" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Aucun détenteur trouvé</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($affectations->hasPages())
    <div class="card-footer">{{ $affectations->links() }}</div>
    @endif
</div>
@endsection
