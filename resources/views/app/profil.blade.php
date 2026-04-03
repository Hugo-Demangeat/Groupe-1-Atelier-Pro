@extends('layout')

@section('title', 'Mon Profil - EventHub')

@section('content')
<div class="row justify-content-center">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Mon Profil</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Informations du profil -->
                    <div class="col-md-6 mb-4">
                        <h5 class="border-bottom pb-2">Informations personnelles</h5>
                        <div class="mt-3">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nom</label>
                                <p class="form-control-plaintext">{{ Auth::user()->name }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <p class="form-control-plaintext">{{ Auth::user()->email }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Statut</label>
                                <p class="form-control-plaintext">{{ Auth::user()->permission }} - @if (Auth::user()->actif) Actif @else Inactif @endif</p>
                            </div>
                        </div>
                    </div>

                    <!-- Changement de mot de passe -->
                    <div class="col-md-6 mb-4">
                        <h5 class="border-bottom pb-2">Changer le mot de passe</h5>
                        <form method="POST" action="{{ route('profil.updatePassword') }}" class="mt-3">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Mot de passe actuel <span class="text-danger">*</span></label>
                                <input type="password" 
                                       class="form-control @error('current_password') is-invalid @enderror" 
                                       id="current_password" 
                                       name="current_password" 
                                       required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="new_password" class="form-label">Nouveau mot de passe <span class="text-danger">*</span></label>
                                <input type="password" 
                                       class="form-control @error('new_password') is-invalid @enderror" 
                                       id="new_password" 
                                       name="new_password" 
                                       required
                                       minlength="8">
                                <div class="form-text">Le mot de passe doit contenir au moins 8 caractères.</div>
                                @error('new_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="new_password_confirmation" class="form-label">Confirmer le nouveau mot de passe <span class="text-danger">*</span></label>
                                <input type="password" 
                                       class="form-control @error('new_password_confirmation') is-invalid @enderror" 
                                       id="new_password_confirmation" 
                                       name="new_password_confirmation" 
                                       required
                                       minlength="8">
                                @error('new_password_confirmation')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-lock"></i> Mettre à jour le mot de passe
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Retour à l'accueil -->
        <div class="mt-3">
            <a href="{{ route('accueil') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Retour à l'accueil
            </a>
        </div>
    </div>
</div>
@endsection
