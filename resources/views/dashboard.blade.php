@extends('layouts.app')
@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#004d2c,#006b3c)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="number">{{ $stats['total_materiels'] }}</div>
                    <div class="label">Total Matériels</div>
                </div>
                <i class="bi bi-box-seam icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#1e40af,#2563eb)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="number">{{ $stats['affectes'] }}</div>
                    <div class="label">Affectés</div>
                </div>
                <i class="bi bi-people icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#92400e,#d97706)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="number">{{ $stats['en_reparation'] }}</div>
                    <div class="label">En réparation</div>
                </div>
                <i class="bi bi-tools icon"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#7c3aed,#a855f7)">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="number">{{ $stats['demandes_en_cours'] }}</div>
                    <div class="label">Demandes en cours</div>
                </div>
                <i class="bi bi-file-earmark-text icon"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
                <span><i class="bi bi-box-seam me-2 text-success"></i>Derniers matériels enregistrés</span>
                <a href="{{ route('materiels.index') }}" class="btn btn-sm btn-outline-secondary">Voir tout</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>N° Inventaire</th>
                            <th>Désignation</th>
                            <th>État</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMateriels as $m)
                        <tr>
                            <td><code>{{ $m->num_inventaire_mat }}</code></td>
                            <td>
                                <a href="{{ route('materiels.show', $m) }}" class="text-decoration-none fw-500">
                                    {{ $m->designation_mat }}
                                </a>
                            </td>
                            <td>
                                <span class="badge badge-{{ Str::slug($m->etat_mat) }}">{{ $m->etat_mat }}</span>
                            </td>
                            <td>
                                <span class="badge badge-{{ Str::slug($m->statut_mat) }}">{{ $m->statut_mat }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Aucun matériel enregistré</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center py-3 px-4">
                <span><i class="bi bi-file-earmark-text me-2 text-primary"></i>Demandes récentes</span>
                <a href="{{ route('demandes.index') }}" class="btn btn-sm btn-outline-secondary">Voir tout</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse($recentDemandes as $d)
                <li class="list-group-item px-4 py-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <code class="small">{{ $d->code_demande }}</code>
                            <div class="small text-muted mt-1">{{ $d->demandeur->name }} — {{ $d->service->nom_service }}</div>
                        </div>
                        <span class="badge bg-{{ $d->etat_color }} ms-2">{{ $d->etat_label }}</span>
                    </div>
                </li>
                @empty
                <li class="list-group-item text-center text-muted py-4">Aucune demande</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
