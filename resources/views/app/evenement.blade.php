@extends('layout')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8">
            <h2>{{ $evenement->nomEvenement }}</h2>
            
            <div class="card mt-4">
                <div class="card-body">
                    <h5 class="card-title">Détails de l'événement</h5>
                    
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <th>Description</th>
                                <td>{!! $evenement->description !!}</td>
                            </tr>
                            <tr>
                                <th>Auteur</th>
                                <td>{{ $evenement->auteurUser->name ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Salle</th>
                                <td>{{ $evenement->salleEvent->nomSalle ?? '—' }}</td>
                            </tr>
                            <tr>
                                <th>Type d'événement</th>
                                <td>{{ $evenement->typeEvenement }}</td>
                            </tr>
                            <tr>
                                <th>Public ciblé</th>
                                <td>{{ $evenement->publicCible }}</td>
                            </tr>
                            <tr>
                                <th>Date de début</th>
                                <td>{{ \Carbon\Carbon::parse($evenement->dateDebut)->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Date de fin</th>
                                <td>{{ \Carbon\Carbon::parse($evenement->dateFin)->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Nombre de places max</th>
                                <td>{{ $evenement->nbPlacesMax }}</td>
                            </tr>
                            <tr>
                                <th>Places restantes</th>
                                <td>
                                    @php
                                        $placesReservees = $evenement->reservation()->count();
                                        $placesRestantes = $evenement->nbPlacesMax - $placesReservees;
                                    @endphp
                                    {{ $placesRestantes }} / {{ $evenement->nbPlacesMax }}
                                </td>
                            </tr>
                            <tr>
                                <th>Inscription requise</th>
                                <td>{{ $evenement->inscriptionRequise ? 'Oui' : 'Non' }}</td>
                            </tr>
                            @if($evenement->lienVisio)
                            <tr>
                                <th>Lien visio</th>
                                <td><a href="{{ $evenement->lienVisio }}" target="_blank">{{ $evenement->lienVisio }}</a></td>
                            </tr>
                            @endif
                            @if($evenement->pdf)
                            <tr>
                                <th>Document PDF</th>
                                <td><a href="{{ asset('storage/' . $evenement->pdf) }}" target="_blank" class="btn btn-sm btn-info">Consulter</a></td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @auth
                @if($evenement->auteur === auth()->id())
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">Gérer l'événement</h5>
                            <a href="{{ route('app.evenements.edit', $evenement) }}" class="btn btn-warning w-100">
                                <i class="bi bi-pencil"></i> Modifier l'événement
                            </a>
                        </div>
                    </div>
                @endif
            @endauth
            
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Réserver une place</h5>

                    @if($placesRestantes > 0)
                        @php
                            $userReserved = $evenement->reservation()->where('user_id', auth()->id())->exists();
                        @endphp

                        @if($userReserved)
                            <div class="alert alert-success">
                                ✓ Vous êtes déjà inscrit à cet événement
                            </div>
                            <form action="{{ route('reservations.destroy', [$evenement, auth()->user()]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Annuler votre réservation ?')">
                                    Annuler ma réservation
                                </button>
                            </form>
                        @else
                            <form action="{{ route('reservations.store', $evenement) }}" method="POST">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                                <button type="submit" class="btn btn-success w-100">
                                    Réserver une place
                                </button>
                            </form>
                        @endif
                    @else
                        <div class="alert alert-warning">
                            ⚠ Aucune place disponible
                        </div>
                    @endif

                    <hr>
                    <p class="text-muted small">
                        <strong>{{ $evenement->reservation()->count() }}</strong> personne(s) inscrite(s)
                    </p>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('calendrier') }}" class="btn btn-secondary mt-4">Retour à la liste</a>
</div>
@endsection