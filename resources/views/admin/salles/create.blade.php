@extends('admin.layout')

@section('content')
<h2>Ajouter une salle</h2>

<form action="{{ route('salles.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Nom de la salle</label>
        <input type="text" name="nomSalle" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Bâtiment</label>
        <input type="text" name="batiment" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Capacité</label>
        <input type="number" name="capacite" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Disponible</label>
        <select name="disponible" class="form-control">
            <option value="1">Oui</option>
            <option value="0">Non</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label>Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('salles.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
