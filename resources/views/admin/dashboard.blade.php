@extends('admin.layout')

@section('content')
<div class="container">
    <h1>Tableau de bord Admin</h1>

    {{-- Statistiques --}}
    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Utilisateurs</h5>
                    <p class="card-text fs-3">{{ $stats['total_users'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-white {{ $stats['users_pending'] > 0 ? 'bg-warning' : 'bg-success' }}">
                <div class="card-body">
                    <h5 class="card-title">Demandes en attente</h5>
                    <p class="card-text fs-3">{{ $stats['users_pending'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Événements</h5>
                    <p class="card-text fs-3">{{ $stats['total_evenements'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Matériels</h5>
                    <p class="card-text fs-3">{{ $stats['total_materiels'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-2 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Salles</h5>
                    <p class="card-text fs-3">{{ $stats['total_salles'] }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Gestion Matériel --}}
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-3">
                <i class="bi bi-box-seam"></i> Gestion de l'Application
            </h3>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('evenements.index') }}" class="btn btn-primary w-100 py-3">
                Gérer les Événements
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('salles.index') }}" class="btn btn-primary w-100 py-3">
                Gérer les Salles
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('materiels.index') }}" class="btn btn-primary w-100 py-3">
                Gérer le Matériel
            </a>
        </div>
        <div class="col-md-3 mb-3">
            <a href="{{ route('typemateriels.index') }}" class="btn btn-primary w-100 py-3">
                Gérer les Types de Matériel
            </a>
        </div>
    </div>

    {{-- Gestion Utilisateurs --}}
    <div class="row mt-4">
        <div class="col-12">
            <h3 class="mb-3">
                <i class="bi bi-people"></i> Gestion des Utilisateurs
            </h3>
        </div>
        <div class="col-md-6 mb-3">
            <a href="{{ route('admin.users.index') }}" class="btn btn-primary w-100 py-3">
                Gérer les utilisateurs
            </a>
        </div>
        <div class="col-md-6 mb-3">
            <a href="{{ route('admin.users.pending') }}" class="btn {{ $stats['users_pending'] > 0 ? 'bg-warning' : 'bg-success' }} w-100 py-3">
                Demandes d'activation
                @if($stats['users_pending'] > 0)
                    <span class="badge bg-danger">{{ $stats['users_pending'] }}</span>
                @endif
            </a>
        </div>
    </div>
</div>
@endsection
