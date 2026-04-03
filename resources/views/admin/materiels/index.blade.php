@extends('admin.layout')

@section('content')
<h2>Liste des matériels</h2>
<a href="{{ route('materiels.create') }}" class="btn btn-success mb-3">+ Nouveau matériel</a>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Type</th>
            <th>Référence</th>
            <th>État</th>
            <th>Disponible</th>
            <th>Localisation</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($materiels as $materiel)
        <tr>
            <td>{{ $materiel->nomMateriel }}</td>
            <td>{{ $materiel->typeMateriel->nomType ?? '—' }}</td>
            <td>{{ $materiel->reference }}</td>
            <td>{{ $materiel->etat }}</td>
            <td>{{ $materiel->disponible ? 'Oui' : 'Non' }}</td>
            <td>{{ $materiel->localisationStockage }}</td>
            <td>
                <a href="{{ route('materiels.edit', $materiel) }}" class="btn btn-warning btn-sm">Modifier</a>
                <form action="{{ route('materiels.destroy', $materiel) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce matériel ?')">Supprimer</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
