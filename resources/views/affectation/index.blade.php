@extends('layouts.app')
@section('title', 'Liste des détenteurs')
@section('page-title', 'Détenteurs par service')

@section('content')
<div class="card">
    <div class="card-header px-4 py-3">
        <span class="fw-600"><i class="bi bi-people me-2"></i>Liste des détenteurs</span>
    </div>
    <div class="px-4 pt-3 pb-2 border-bottom" style="background:#fafafa">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <select name="service_id" class="form-select form-select-sm">
                    <option value="">Tous les services</option>
                    @foreach($services as $s)
                    <option value="{{ $s->id }}" {{ request('service_id')==$s->id ? 'selected':'' }}>{{ $s->nom_service }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-auto">
                <button class="btn btn-primary btn-sm"><i class="bi bi-funnel me-1"></i>Filtrer</button>
                <a href="{{ route('affectations.index') }}" class="btn btn-outline-secondary btn-sm ms-1">Réinitialiser</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Détenteur</th>
                    <th>Service</th>
                    <th>Matériel</th>
                    <th>N° Inventaire</th>
                    <th>Date affectation</th>
                    <th>BSP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($affectations as $a)
                <tr>
                    <td class="fw-500">{{ $a->employe->full_name }}</td>
                    <td>{{ $a->service->nom_service }}</td>
                    <td>
                        <a href="{{ route('materiels.show', $a->materiel) }}" class="text-decoration-none">
                            {{ $a->materiel->designation_mat }}
                        </a>
                    </td>
                    <td><code>{{ $a->materiel->num_inventaire_mat }}</code></td>
                    <td>{{ $a->date_affectation->format('d/m/Y') }}</td>
                    <td><code>{{ $a->num_bsp ?? '—' }}</code></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-5">Aucun détenteur trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-top">
        {{ $affectations->links() }}
    </div>
</div>
@endsection
