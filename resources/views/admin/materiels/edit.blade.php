@extends('admin.layout')

@section('content')
<h2>Modifier le matériel</h2>

<form action="{{ route('materiels.update', $materiel) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nom du matériel</label>
        <input type="text" name="nomMateriel" value="{{ $materiel->nomMateriel }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Type de matériel</label>
        <select name="idTypeMateriel" class="form-control" required>
            @foreach($types as $type)
                <option value="{{ $type->id }}" @selected($materiel->idTypeMateriel == $type->id)>
                    {{ $type->nomType }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Référence</label>
        <input type="text" name="reference" value="{{ $materiel->reference }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>État</label>
        <select name="etat" class="form-control">
            <option value="Neuf" @selected($materiel->etat == 'Neuf')>Neuf</option>
            <option value="Bon" @selected($materiel->etat == 'Bon')>Bon</option>
            <option value="Moyen" @selected($materiel->etat == 'Moyen')>Moyen</option>
            <option value="Mauvais" @selected($materiel->etat == 'Mauvais')>Mauvais</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="description" class="form-control" required>{{ $materiel->description }}</textarea>
    </div>

    <div class="mb-3">
        <label for="idSalle">Salle</label>
        <select name="idSalle" id="idSalle" class="form-control">
            <option value="">-- Choisir une salle --</option>
            @foreach($salles as $id => $nom)
                <option value="{{ $id }}"
                    @selected(old('idSalle', $materiel->idSalle) == $id)>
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
        <input type="text" name="localisationStockage" value="{{ $materiel->localisationStockage }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Disponible</label>
        <select name="disponible" class="form-control">
            <option value="1" @selected($materiel->disponible)>Oui</option>
            <option value="0" @selected(!$materiel->disponible)>Non</option>
        </select>
    </div>

    <button class="btn btn-primary">Mettre à jour</button>
    <a href="{{ route('materiels.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection
