@extends('admin.layout')

@section('content')
<h2>Liste des événements</h2>
<a href="{{ route('evenements.create') }}" class="btn btn-success mb-3">+ Nouvel événement</a>

<table class="table table-striped table-bordered align-middle">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Auteur</th>
            <th>Salle</th>
            <th>Type</th>
            <th>Date début</th>
            <th>Date fin</th>
            <th>Inscriptions</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($evenements as $evenement)
        <tr>
            <td>{{ $evenement->nomEvenement }}</td>
            <td>{{ $evenement->auteurUser->name ?? '—' }}</td>
            <td>{{ $evenement->salleEvent->nomSalle ?? '—' }}</td>
            <td>{{ $evenement->typeEvenement }}</td>
            <td>{{ \Carbon\Carbon::parse($evenement->dateDebut)->format('d/m/Y H:i') }}</td>
            <td>{{ \Carbon\Carbon::parse($evenement->dateFin)->format('d/m/Y H:i') }}</td>
            <td>{{ $evenement->inscriptionRequise ? 'Oui' : 'Non' }}</td>
            <td>
                <a href="{{ route('evenements.edit', $evenement) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('evenements.destroy', $evenement) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet événement ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
