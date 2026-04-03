@extends('admin.layout')

@section('content')
<h2>Ajouter un type de matériel</h2>

<form action="{{ route('typemateriels.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nom du type</label>
        <input type="text" name="nomType" class="form-control" required>
    </div>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('typemateriels.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
