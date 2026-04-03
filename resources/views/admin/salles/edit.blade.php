@extends('admin.layout')

@section('content')
<h2>Modifier la salle</h2>

<form action="{{ route('salles.update', $salle) }}" method="POST" enctype="multipart/form-data">
    @csrf @method('PUT')

    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nomSalle" value="{{ $salle->nomSalle }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Bâtiment</label>
        <input type="text" name="batiment" value="{{ $salle->batiment }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Capacité</label>
        <input type="number" name="capacite" value="{{ $salle->capacite }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Disponible</label>
        <select name="disponible" class="form-control">
            <option value="1" @selected($salle->disponible)>Oui</option>
            <option value="0" @selected(!$salle->disponible)>Non</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control">{{ $salle->description }}</textarea>
    </div>

    <div class="mb-3">
        <label>Image actuelle</label><br>
        <img src="{{ asset('storage/'.$salle->image) }}" width="150">
        <input type="file" name="image" class="form-control mt-2">
    </div>

    <button class="btn btn-primary">Mettre à jour</button>
    <a href="{{ route('salles.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
