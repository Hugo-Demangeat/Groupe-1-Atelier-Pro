<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EventHub')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Quill.js -->
    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
    @yield('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('accueil') }}">EventHub</a>

        @auth
            <div class="d-flex gap-2 ms-auto">
                @if(auth()->user()->admin)
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning">
                        <i class="bi bi-gear-fill"></i> Admin
                    </a>
                @endif
                <a href="{{ route('profil') }}" class="btn btn-outline-light">Mon Profil</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light">Se déconnecter</button>
                </form>
            </div>
        @endauth
        @guest
            <div class="d-flex gap-2 ms-auto">
                <a href="{{ route('register') }}" class="btn btn-outline-light">S'inscrire</a>
                <a href="{{ route('login') }}" class="btn btn-outline-light">Se connecter</a>
            </div>
        @endguest
    </div>
</nav>

<div class="container mt-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible fade show">
            {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @yield('content')
</div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Quill.js -->
    <script src="https://cdn.quilljs.com/1.3.6/quill.js"></script>
    @yield('scripts')
</body>
</html>
