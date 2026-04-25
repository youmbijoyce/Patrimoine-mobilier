@extends('layouts.app')
@section('title', 'Demandes de matériel')
@section('page-title', 'Demandes de matériel')

@section('content')
<div class="card">
    <div class="card-header px-4 py-3 d-flex justify-content-between align-items-center">
        <span class="fw-600"><i class="bi bi-file-earmark-text me-2"></i>Liste des demandes</span>
        <a href="{{ route('demandes.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Nouvelle demande
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Code</th>
                    <th>Demandeur</th>
                    <th>Service</th>
                    <th>Motif</th>
                    <th>Date</th>
                    <th>État</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($demandes as $d)
                <tr>
                    <td><code>{{ $d->code_demande }}</code></td>
                    <td>{{ $d->demandeur->name }}</td>
                    <td>{{ $d->service->nom_service }}</td>
                    <td>{{ Str::limit($d->motif_demande, 40) }}</td>
                    <td>{{ $d->date_demande->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $d->etat_color }}">{{ $d->etat_label }}</span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('demandes.show', $d) }}" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-eye"></i> Examiner
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5">Aucune demande</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 border-top">{{ $demandes->links() }}</div>
</div>
@endsection
