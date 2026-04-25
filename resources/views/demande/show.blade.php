@extends('layouts.app')
@section('title', 'Détail Demande')

@section('content')
<div class="page-header mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Demande {{ $demande->code_demande }}</h1>
            <p class="text-muted mb-0">Soumise le {{ $demande->date_demande->format('d/m/Y') }}</p>
        </div>
        <a href="{{ route('demandes.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row g-4">
    {{-- Info demande --}}
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header"><h5 class="mb-0">Informations de la demande</h5></div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Code</dt>
                    <dd class="col-sm-8"><code>{{ $demande->code_demande }}</code></dd>

                    <dt class="col-sm-4">Demandeur</dt>
                    <dd class="col-sm-8">{{ $demande->demandeur->name }}</dd>

                    <dt class="col-sm-4">Service</dt>
                    <dd class="col-sm-8">{{ $demande->service->nom_service }}</dd>

                    <dt class="col-sm-4">Motif</dt>
                    <dd class="col-sm-8">{{ $demande->motif_demande }}</dd>

                    <dt class="col-sm-4">Contenu</dt>
                    <dd class="col-sm-8">
                        <div class="bg-light rounded p-3">{{ $demande->contenu_demande }}</div>
                    </dd>

                    @if($demande->num_bsp)
                    <dt class="col-sm-4">N° BSP</dt>
                    <dd class="col-sm-8"><span class="badge bg-success fs-6">{{ $demande->num_bsp }}</span></dd>
                    @endif

                    @if($demande->motif_rejet)
                    <dt class="col-sm-4">Motif rejet</dt>
                    <dd class="col-sm-8 text-danger">{{ $demande->motif_rejet }}</dd>
                    @endif
                </dl>
            </div>
        </div>

        {{-- Workflow d'approbation --}}
        <div class="card">
            <div class="card-header"><h5 class="mb-0">Suivi du workflow</h5></div>
            <div class="card-body">
                <div class="d-flex gap-3 align-items-center flex-wrap">
                    @php
                        $steps = [
                            ['label'=>'Demandeur', 'done'=>true, 'date'=>$demande->date_demande->format('d/m/Y')],
                            ['label'=>'Responsable Service', 'done'=>in_array($demande->etat_demande, ['EN_COURS_CM','EN_COURS_DAG','APPROUVEE']), 'date'=>$demande->validated_rs_at?->format('d/m/Y')],
                            ['label'=>'Comptabilité Matière', 'done'=>in_array($demande->etat_demande, ['EN_COURS_DAG','APPROUVEE']), 'date'=>$demande->validated_cm_at?->format('d/m/Y')],
                            ['label'=>'DAG', 'done'=>$demande->etat_demande === 'APPROUVEE', 'date'=>$demande->validated_dag_at?->format('d/m/Y')],
                        ];
                    @endphp
                    @foreach($steps as $i => $step)
                        <div class="text-center">
                            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-1"
                                 style="width:40px;height:40px;background:{{ $step['done'] ? '#00923f' : '#e2e8f0' }};color:{{ $step['done'] ? '#fff' : '#6b7a8f' }}">
                                <i class="bi bi-{{ $step['done'] ? 'check-lg' : ($i+1) }}"></i>
                            </div>
                            <div class="small fw-semibold">{{ $step['label'] }}</div>
                            @if($step['date'])<div class="small text-muted">{{ $step['date'] }}</div>@endif
                        </div>
                        @if(!$loop->last)
                            <div class="flex-grow-1" style="height:2px;background:{{ $step['done'] ? '#00923f' : '#e2e8f0' }}"></div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h5 class="mb-0">État</h5></div>
            <div class="card-body text-center">
                @php $colors = ['EN_COURS_RS'=>'warning','EN_COURS_CM'=>'info','EN_COURS_DAG'=>'primary','APPROUVEE'=>'success','REJETEE'=>'danger']; @endphp
                <span class="badge bg-{{ $colors[$demande->etat_demande] ?? 'secondary' }} fs-6 px-3 py-2">
                    {{ $demande->etat_label }}
                </span>
            </div>
        </div>

        @php $user = auth()->user(); @endphp

        @if(
            ($user->isRS()  && $demande->etat_demande === 'EN_COURS_RS') ||
            ($user->isCM()  && $demande->etat_demande === 'EN_COURS_CM') ||
            ($user->isDAG() && $demande->etat_demande === 'EN_COURS_DAG')
        )
        <div class="card mt-3">
            <div class="card-header"><h5 class="mb-0">Traitement</h5></div>
            <div class="card-body">
                <form action="{{ route('demandes.traiter', $demande) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Motif de rejet (si rejet)</label>
                        <textarea name="motif_rejet" class="form-control" rows="3" placeholder="Facultatif si accepté"></textarea>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="action" value="accepter" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i> Accepter
                        </button>
                        <button type="submit" name="action" value="rejeter" class="btn btn-danger"
                                onclick="return confirm('Confirmer le rejet ?')">
                            <i class="bi bi-x-circle me-1"></i> Rejeter
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif

        @if($demande->etat_demande === 'APPROUVEE' && auth()->user()->isCM())
        <div class="card mt-3">
            <div class="card-body text-center">
                <p class="text-success fw-semibold mb-2">✓ BSP autorisé par le DAG</p>
                <a href="#" class="btn btn-success w-100">
                    <i class="bi bi-printer me-1"></i> Imprimer BSP signé
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
