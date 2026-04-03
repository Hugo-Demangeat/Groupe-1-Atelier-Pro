@extends('admin.layout')

@section('content')
<h2>Modifier un utilisateur</h2>

<form action="{{ route('admin.users.update', $user) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="name" class="form-label">Nom</label>
        <input
            id="name"
            type="text"
            name="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $user->name) }}"
            required
        >
        @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input
            id="email"
            type="email"
            name="email"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $user->email) }}"
            required
        >
        @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="permission" class="form-label">Niveau de permission</label>
        <select
            id="permission"
            name="permission"
            class="form-select @error('permission') is-invalid @enderror"
        >
            <option value="etudiant" {{ old('permission', $user->permission) == 'etudiant' ? 'selected' : '' }}>Étudiant</option>
            <option value="professeur" {{ old('permission', $user->permission) == 'professeur' ? 'selected' : '' }}>Professeur</option>
        </select>
        @error('permission')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-check mb-2">
        {{-- ensure a value is always submitted so controller can detect change --}}
        <input type="hidden" name="actif" value="0">
        <input
            class="form-check-input"
            type="checkbox"
            value="1"
            id="actif"
            name="actif"
            {{ old('actif', $user->actif) ? 'checked' : '' }}
        >
        <label class="form-check-label" for="actif">Actif</label>
    </div>

    <div class="form-check mb-3">
        <input type="hidden" name="admin" value="0">
        <input
            class="form-check-input"
            type="checkbox"
            value="1"
            id="admin"
            name="admin"
            {{ old('admin', $user->admin) ? 'checked' : '' }}
        >
        <label class="form-check-label" for="admin">Admin</label>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Annuler</a>
    </div>
</form>
@endsection