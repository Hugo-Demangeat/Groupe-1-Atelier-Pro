@extends('layout')

@section('title', 'Connexion')

@section('content')

<div class="d-flex justify-content-center align-items-center min-vh-100">
    <div class="card shadow-sm" style="width: 400px;">
        <div class="card-body">
            <h2 class="card-title text-center mb-4">Connexion</h2>


        @if(session('error'))
            <div class="alert alert-danger text-center">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input type="email" id="email" name="email" required autofocus
                       value="{{ old('email') }}"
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

            <button type="submit" class="btn btn-primary w-100">Se connecter</button>

            <p class="text-center mt-3 mb-0">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="text-decoration-none">Créer un compte</a>
            </p>
        </form>
    </div>
</div>

</div>
@endsection
