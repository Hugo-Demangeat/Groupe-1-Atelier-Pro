@extends('layout')

@section('title', 'EventHub - Accueil')

@section('content')
<section class="text-center py-5">
    <div class="container">
        <h1 class="display-3 fw-bold mb-4">Bienvenue sur EventHub</h1>
        <p class="lead fs-4 mb-5">Votre plateforme de gestion et de réservation d'événements</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('calendrier') }}" class="btn btn-light btn-lg px-4">Voir le calendrier</a>
            @auth
                @if(auth()->user()->admin || auth()->user()->permission=='professeur')
                    <a href="{{ route('app.evenements.create') }}" class="btn btn-light btn-lg px-4">Créer un événement</a>
                @endif
            @endauth
        </div>
    </div>
</section>

<!-- Section des derniers événements -->
<section class="py-5">
    <div class="container">
        <h2 class="h4 mb-4">Derniers événements créés</h2>
        
        @if($evenements->count() > 0)
            <div class="row g-3">
                @foreach($evenements as $evenement)
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="card-title mb-0">{{ $evenement->nomEvenement }}</h6>
                                    <span class="badge bg-secondary text-nowrap">{{ $evenement->typeEvenement }}</span>
                                </div>
                                <p class="card-text text-muted small mb-3">
                                    {!! Str::limit($evenement->description, 80) !!}
                                </p>
                                <div class="small text-muted mb-3">
                                    <div class="mb-1">
                                        <i class="bi bi-calendar-event me-1"></i>
                                        {{ \Carbon\Carbon::parse($evenement->dateDebut)->format('d/m/Y H:i') }}
                                    </div>
                                    @if($evenement->salleEvent)
                                        <div class="mb-1">
                                            <i class="bi bi-geo-alt me-1"></i>
                                            {{ $evenement->salleEvent->nomSalle }}
                                        </div>
                                    @endif
                                    <div>
                                        <i class="bi bi-person me-1"></i>
                                        {{ $evenement->auteurUser->name }}
                                    </div>
                                </div>
                                @auth
                                    <a href="{{ route('app.evenement', $evenement->id) }}" class="btn btn-sm btn-outline-dark w-100">
                                        Voir les détails
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light w-100">
                                        Se connecter
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
        @else
            <div class="text-center py-4">
                <p class="text-muted">Aucun événement n'a encore été créé.</p>
            </div>
        @endif
    </div>
</section>
@endsection
