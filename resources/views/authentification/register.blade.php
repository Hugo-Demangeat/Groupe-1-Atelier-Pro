@extends('layout')

@section('title', 'Créer un compte')

@section('content')

<div class="d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-sm" style="width: 400px;">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">Créer un compte</h2>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nom d'utilisateur</label>
                <input type="text" id="name" name="name" required value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" id="email" name="email" required value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input type="password" id="password" name="password" required
                       class="form-control @error('password') is-invalid @enderror">
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="form-control">
            </div>

            <button type="submit" class="btn btn-primary w-100">Créer le compte</button>

            <p class="text-center mt-3 mb-0">
                Déjà inscrit ?
                <a href="{{ route('login') }}" class="text-decoration-none">Se connecter</a>
            </p>
        </form>
    </div>
</div>

</div>
@endsection
