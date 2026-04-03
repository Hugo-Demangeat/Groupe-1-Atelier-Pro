@extends('admin.layout')

@section('content')
<h2>Liste des salles</h2>
<a href="{{ route('salles.create') }}" class="btn btn-success mb-3">+ Nouvelle salle</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Bâtiment</th>
            <th>Capacité</th>
            <th>Disponible</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($salles as $salle)
        <tr>
            <td>{{ $salle->nomSalle }}</td>
            <td>{{ $salle->batiment }}</td>
            <td>{{ $salle->capacite }}</td>
            <td>{{ $salle->disponible ? 'Oui' : 'Non' }}</td>
            <td>
                <a href="{{ route('salles.edit', $salle) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('salles.destroy', $salle) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette salle ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
