@extends('layout')

@section('title', 'Modifier l\'événement')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Modifier l'événement</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('app.evenements.update', $evenement) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nomEvenement" class="form-label">Nom de l'événement <span class="text-danger">*</span></label>
                            <input type="text" name="nomEvenement" id="nomEvenement" class="form-control @error('nomEvenement') is-invalid @enderror" value="{{ old('nomEvenement', $evenement->nomEvenement) }}" required>
                            @error('nomEvenement')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description <span class="text-danger">*</span></label>
                            <div id="editor" style="min-height: 200px; background-color: white;"></div>
                            <input type="hidden" name="description" id="description">
                            @error('description')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="salle" class="form-label">Salle <span class="text-danger">*</span></label>
                            <select name="salle" id="salle" class="form-select @error('salle') is-invalid @enderror" required>
                                <option value="">-- Sélectionner une salle --</option>
                                @foreach($salles as $salle)
                                    <option value="{{ $salle->id }}" {{ old('salle', $evenement->salle) == $salle->id ? 'selected' : '' }}>
                                        {{ $salle->nomSalle }}
                                    </option>
                                @endforeach
                            </select>
                            @error('salle')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div id="materiels-section" class="mb-3" style="display: none;">
                            <label class="form-label">Matériels disponibles</label>
                            <div id="materiels-list" class="border rounded p-3 bg-light">
                                <div class="text-center text-muted">
                                    <div class="spinner-border spinner-border-sm" role="status">
                                        <span class="visually-hidden">Chargement...</span>
                                    </div>
                                    Chargement des matériels...
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="dateDebut" class="form-label">Date de début <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="dateDebut" id="dateDebut" class="form-control @error('dateDebut') is-invalid @enderror" value="{{ old('dateDebut', \Carbon\Carbon::parse($evenement->dateDebut)->format('Y-m-d\TH:i')) }}" required>
                                @error('dateDebut')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="dateFin" class="form-label">Date de fin <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="dateFin" id="dateFin" class="form-control @error('dateFin') is-invalid @enderror" value="{{ old('dateFin', \Carbon\Carbon::parse($evenement->dateFin)->format('Y-m-d\TH:i')) }}" required>
                                @error('dateFin')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="typeEvenement" class="form-label">Type d'événement <span class="text-danger">*</span></label>
                                <input type="text" name="typeEvenement" id="typeEvenement" class="form-control @error('typeEvenement') is-invalid @enderror" value="{{ old('typeEvenement', $evenement->typeEvenement) }}" placeholder="Ex: Conférence, Atelier, Séminaire..." required>
                                @error('typeEvenement')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="publicCible" class="form-label">Public cible <span class="text-danger">*</span></label>
                                <input type="text" name="publicCible" id="publicCible" class="form-control @error('publicCible') is-invalid @enderror" value="{{ old('publicCible', $evenement->publicCible) }}" placeholder="Ex: Étudiants, Professionnels..." required>
                                @error('publicCible')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="nbPlacesMax" class="form-label">Nombre de places maximum <span class="text-danger">*</span></label>
                            <input type="number" name="nbPlacesMax" id="nbPlacesMax" class="form-control @error('nbPlacesMax') is-invalid @enderror" value="{{ old('nbPlacesMax', $evenement->nbPlacesMax) }}" min="1" required>
                            @error('nbPlacesMax')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="inscriptionRequise" id="inscriptionRequise" value="1" {{ old('inscriptionRequise', $evenement->inscriptionRequise) ? 'checked' : '' }}>
                                <label class="form-check-label" for="inscriptionRequise">
                                    Inscription requise
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="lienVisio" class="form-label">Lien de visioconférence <small class="text-muted">(optionnel)</small></label>
                            <input type="url" name="lienVisio" id="lienVisio" class="form-control @error('lienVisio') is-invalid @enderror" value="{{ old('lienVisio', $evenement->lienVisio) }}" placeholder="https://...">
                            @error('lienVisio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="pdf" class="form-label">Document PDF <small class="text-muted">(optionnel, max 4Mo)</small></label>
                            @if($evenement->pdf)
                                <div class="mb-2">
                                    <a href="{{ asset('storage/'.$evenement->pdf) }}" target="_blank" class="btn btn-sm btn-info">
                                        <i class="bi bi-file-pdf"></i> Voir le PDF actuel
                                    </a>
                                </div>
                            @endif
                            <input type="file" name="pdf" id="pdf" class="form-control @error('pdf') is-invalid @enderror" accept="application/pdf">
                            <small class="text-muted">Laissez vide pour conserver le document actuel</small>
                            @error('pdf')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('app.evenement', $evenement) }}" class="btn btn-secondary">Annuler</a>
                            <button type="submit" class="btn btn-primary">Mettre à jour l'événement</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Initialisation Quill ---
    const quill = new Quill('#editor', {
        theme: 'snow',
        placeholder: "Entrez la description de l'événement...",
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                [{ 'align': [] }],
                ['link'],
                ['clean']
            ]
        }
    });

    // Charger le contenu existant dans Quill
    const existingDescription = @json($evenement->description);
    if (existingDescription) {
        quill.root.innerHTML = existingDescription;
    }

    const form = document.querySelector('form');
    const descriptionField = document.getElementById('description');

    // Mettre à jour le champ caché à chaque changement dans Quill
    quill.on('text-change', function() {
        descriptionField.value = quill.root.innerHTML;
    });

    form.addEventListener('submit', function(e) {
        const text = quill.getText().trim();
        const html = quill.root.innerHTML;

        // Si Quill vide, empêcher l'envoi
        if (!text.length) {
            alert("La description est requise.");
            e.preventDefault();
            return false;
        }

        // Mettre le HTML dans le champ hidden (par sécurité)
        descriptionField.value = html;
    });

    // --- Gestion des matériels par salle ---
    const salleSelect = document.getElementById('salle');
    const materielsSection = document.getElementById('materiels-section');
    const materielsList = document.getElementById('materiels-list');
    const selectedMateriels = @json($evenement->materiel->pluck('id'));

    function loadMateriels(salleId) {
        if (!salleId) {
            materielsSection.style.display = 'none';
            return;
        }

        materielsSection.style.display = 'block';
        materielsList.innerHTML = `
            <div class="text-center text-muted">
                <div class="spinner-border spinner-border-sm" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                Chargement des matériels...
            </div>
        `;

        const url = `{{ url('/api/salles') }}/${salleId}/materiels`;
        fetch(url)
            .then(response => response.json())
            .then(materiels => {
                if (materiels.length === 0) {
                    materielsList.innerHTML = `
                        <div class="text-muted">
                            <i class="bi bi-info-circle"></i> Aucun matériel disponible pour cette salle.
                        </div>
                    `;
                } else {
                    let html = '<div class="row">';
                    materiels.forEach(materiel => {
                        const isChecked = selectedMateriels.includes(materiel.id) ? 'checked' : '';
                        const typeName = materiel.type_materiel ? materiel.type_materiel.nomTypeMateriel : 'N/A';
                        html += `
                            <div class="col-md-6 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="materiels[]" 
                                           value="${materiel.id}" id="materiel_${materiel.id}" ${isChecked}>
                                    <label class="form-check-label" for="materiel_${materiel.id}">
                                        <strong>${materiel.nomMateriel}</strong>
                                        <small class="text-muted d-block">
                                            Type: ${typeName} | Réf: ${materiel.reference ? materiel.reference : 'N/A'}
                                        </small>
                                    </label>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    materielsList.innerHTML = html;
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                materielsList.innerHTML = `
                    <div class="text-danger">
                        <i class="bi bi-exclamation-triangle"></i> Erreur lors du chargement des matériels.
                    </div>
                `;
            });
    }

    salleSelect.addEventListener('change', function() {
        loadMateriels(this.value);
    });

    // Charger les matériels au chargement de la page
    loadMateriels(salleSelect.value);
});
</script>
@endsection
