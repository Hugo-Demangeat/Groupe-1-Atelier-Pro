@extends('admin.layout')

@section('content')
<h2>Types de matériel</h2>
<a href="{{ route('typemateriels.create') }}" class="btn btn-success mb-3">+ Nouveau type</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($types as $type)
            <tr>
                <td>{{ $type->id }}</td>
                <td>{{ $type->nomType }}</td>
                <td>
                    <a href="{{ route('typemateriels.edit', $type) }}" class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('typemateriels.destroy', $type) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce type ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection
