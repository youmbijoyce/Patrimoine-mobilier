@extends('layouts.app')

@section('content')
<div style="min-height:100vh; background: linear-gradient(135deg, #004d2c 0%, #006b3c 60%, #00923f 100%);
     display:flex; align-items:center; justify-content:center; padding:20px;">
    <div style="width:100%; max-width:420px;">
        <div class="text-center mb-4">
            <div style="width:64px;height:64px;background:#fcd116;border-radius:50%;
                display:flex;align-items:center;justify-content:center;margin:0 auto 16px;
                font-size:1.8rem;font-weight:700;color:#004d2c;">M</div>
            <h4 style="color:#fff;font-weight:700;margin-bottom:4px;">MINEPAT</h4>
            <p style="color:rgba(255,255,255,.7);font-size:.85rem;">Gestion du Patrimoine Mobilier</p>
        </div>
        <div class="card">
            <div class="card-body p-4">
                <h5 class="fw-600 mb-4 text-center" style="color:var(--green-dark)">Connexion</h5>
                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Adresse Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                               placeholder="utilisateur@minepat.cm" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" class="form-check-input" id="remember">
                        <label class="form-check-label" for="remember">Se souvenir de moi</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-600">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Se connecter
                    </button>
                </form>
                <div class="mt-4 p-3 rounded" style="background:#f0faf5;font-size:.78rem;">
                    <strong>Comptes de test :</strong><br>
                    cm@minepat.cm | rs@minepat.cm | sdm@minepat.cm<br>
                    dag@minepat.cm | detenteur@minepat.cm<br>
                    <span class="text-muted">Mot de passe : <code>password</code></span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
