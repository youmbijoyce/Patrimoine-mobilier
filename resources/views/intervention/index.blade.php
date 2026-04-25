@extends('layouts.app')
@section('title', 'Interventions')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Interventions</h1>
            <p class="text-muted mb-0">Suivi des maintenances et réparations</p>
        </div>
        @if(auth()->user()->isSDM())
        <a href="{{ route('interventions.create') }}" class="btn btn-success">
            <i class="bi bi-plus-lg me-1"></i> Nouvelle intervention
        </a>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Code</th>
                        <th>Matériel</th>
                        <th>Type</th>
                        <th>Intervenant</th>
                        <th>Date</th>
                        <th>État</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($interventions as $intervention)
                    <tr>
                        <td><code>{{ $intervention->code_intervention }}</code></td>
                        <td>{{ $intervention->materiel->designation_mat }}</td>
                        <td>
                            @php $typeColors = ['maintenance'=>'info','réparation'=>'warning','remplacement'=>'danger']; @endphp
                            <span class="badge bg-{{ $typeColors[$intervention->type_intervention] ?? 'secondary' }}">
                                {{ ucfirst($intervention->type_intervention) }}
                            </span>
                        </td>
                        <td>{{ $intervention->nom_intervenant }}</td>
                        <td>{{ $intervention->date_intervention->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $intervention->etat_intervention === 'terminé' ? 'success' : 'warning' }}">
                                {{ ucfirst($intervention->etat_intervention) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('interventions.show', $intervention) }}" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Aucune intervention enregistrée</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($interventions->hasPages())
    <div class="card-footer">{{ $interventions->links() }}</div>
    @endif
</div>
@endsection
