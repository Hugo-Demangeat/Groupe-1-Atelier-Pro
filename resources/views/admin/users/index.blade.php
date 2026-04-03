@extends('admin.layout')

@section('content')
<h2>Liste des utilisateurs</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Permission</th>
            <th>Admin</th>
            <th>Actif</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->permission ?? '-' }}</td>
                <td>{{ $user->admin ? 'Oui' : 'Non' }}</td>
                <td>{{ $user->actif ? 'Oui' : 'Non' }}</td>
                <td>
                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-primary">Modifier</a>
                    
                    @if(!$user->actif)
                        <form action="{{ route('admin.users.activate', $user) }}" method="POST" style="display:inline-block">
                            @csrf
                            <button class="btn btn-sm btn-success" onclick="return confirm('Activer cet utilisateur ?')">Activer</button>
                        </form>
                    @endif

                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Supprimer cet utilisateur ?')">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
