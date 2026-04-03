@extends('admin.layout')

@section('content')
<h2>Ajouter un matériel</h2>

<form action="{{ route('materiels.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Nom du matériel</label>
        <input type="text" name="nomMateriel" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Type de matériel</label>
        <select name="idTypeMateriel" class="form-control" required>
            <option value="">-- Sélectionner --</option>
            @foreach($types as $type)
                <option value="{{ $type->id }}">{{ $type->nomType }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Référence</label>
        <input type="text" name="reference" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>État</label>
        <select name="etat" class="form-control" required>
            <option value="Neuf">Neuf</option>
            <option value="Bon">Bon</option>
            <option value="Moyen">Moyen</option>
            <option value="Mauvais">Mauvais</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required></textarea>
    </div>

    <div class="mb-3">
        <label for="idSalle">Salle</label>
        <select name="idSalle" id="idSalle" class="form-control" required>
            <option value="">-- Choisir une salle --</option>
            @foreach($salles as $id => $nom)
                <option value="{{ $id }}"
                    @selected(old('idSalle') == $id)>
                    {{ $nom }}
                </option>
            @endforeach
        </select>
        @error('idSalle')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    <div class="mb-3">
        <label>Localisation du stockage</label>
        <input type="text" name="localisationStockage" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Disponible</label>
        <select name="disponible" class="form-control">
            <option value="1">Oui</option>
            <option value="0">Non</option>
        </select>
    </div>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="{{ route('materiels.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
