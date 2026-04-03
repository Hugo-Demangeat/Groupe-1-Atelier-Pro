@extends('admin.layout')

@section('content')
<h2>Modifier l’événement</h2>

<form action="{{ route('evenements.update', $evenement) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nom</label>
        <input type="text" name="nomEvenement" value="{{ $evenement->nomEvenement }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description <span class="text-danger">*</span></label>
        <div id="editor" style="min-height: 200px; background-color: white;"></div>
        <input type="hidden" name="description" id="description">
    </div>

    <div class="mb-3">
        <label>Auteur</label>
        <input type="text" class="form-control" value="{{ $evenement->auteurUser->name }}" disabled>
        <small class="text-muted">L'auteur d'origine ne peut pas être modifié.</small>
    </div>

    <div class="mb-3">
        <label>Salle</label>
        <select name="salle" id="salle" class="form-control" required>
            @foreach($salles as $salle)
                <option value="{{ $salle->id }}" @selected($evenement->salle == $salle->id)>
                    {{ $salle->nomSalle }}
                </option>
            @endforeach
        </select>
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
            <label>Date de début</label>
            <input type="datetime-local" name="dateDebut" value="{{ \Carbon\Carbon::parse($evenement->dateDebut)->format('Y-m-d\TH:i') }}" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Date de fin</label>
            <input type="datetime-local" name="dateFin" value="{{ \Carbon\Carbon::parse($evenement->dateFin)->format('Y-m-d\TH:i') }}" class="form-control" required>
        </div>
    </div>

    <div class="mb-3">
        <label>Type d’événement</label>
        <input type="text" name="typeEvenement" value="{{ $evenement->typeEvenement }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Public cible</label>
        <input type="text" name="publicCible" value="{{ $evenement->publicCible }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nombre de places maximum</label>
        <input type="number" name="nbPlacesMax" value="{{ $evenement->nbPlacesMax }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Inscription requise</label>
        <select name="inscriptionRequise" class="form-control">
            <option value="1" @selected($evenement->inscriptionRequise)>Oui</option>
            <option value="0" @selected(!$evenement->inscriptionRequise)>Non</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Lien de visioconférence</label>
        <input type="text" name="lienVisio" value="{{ $evenement->lienVisio }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Fichier PDF actuel</label><br>
        @if($evenement->pdf)
            <a href="{{ asset('storage/'.$evenement->pdf) }}" target="_blank">Voir le PDF</a>
        @else
            Aucun fichier joint.
        @endif
        <input type="file" name="pdf" class="form-control mt-2" accept="application/pdf">
    </div>

    <button class="btn btn-primary">Mettre à jour</button>
    <a href="{{ route('evenements.index') }}" class="btn btn-secondary">Annuler</a>
</form>

@section('scripts')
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
@endsection
