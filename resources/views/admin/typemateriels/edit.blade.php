@extends('admin.layout')

@section('content')
<h2>Modifier un type de matériel</h2>

<form action="{{ route('typemateriels.update', $typemateriel) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nom du type</label>
        <input type="text" name="nomType" class="form-control" value="{{ $typemateriel->nomType }}" required>
    </div>

    <button class="btn btn-primary">Mettre à jour</button>
    <a href="{{ route('typemateriels.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
