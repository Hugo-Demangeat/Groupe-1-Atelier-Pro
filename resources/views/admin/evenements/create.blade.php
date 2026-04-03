@extends('admin.layout')

@section('content')
<h2>Créer un nouvel événement</h2>

<form action="{{ route('evenements.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Nom de l’événement</label>
        <input type="text" name="nomEvenement" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Description <span class="text-danger">*</span></label>
        <div id="editor" style="min-height: 200px; background-color: white;"></div>
        <input type="hidden" name="description" id="description">
    </div>

    <div class="mb-3">
        <label>Salle</label>
        <select name="salle" id="salle" class="form-control" required>
            <option value="">-- Sélectionner --</option>
            @foreach($salles as $salle)
                <option value="{{ $salle->id }}">{{ $salle->nomSalle }}</option>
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
            <input type="datetime-local" name="dateDebut" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
            <label>Date de fin</label>
            <input type="datetime-local" name="dateFin" class="form-control" required>
        </div>
    </div>

    <div class="mb-3">
        <label>Type d’événement</label>
        <input type="text" name="typeEvenement" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Public cible</label>
        <input type="text" name="publicCible" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Nombre de places maximum</label>
        <input type="number" name="nbPlacesMax" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Inscription requise ?</label>
        <select name="inscriptionRequise" class="form-control">
            <option value="1">Oui</option>
            <option value="0">Non</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Lien de visioconférence (optionnel)</label>
        <input type="text" name="lienVisio" class="form-control">
    </div>

    <div class="mb-3">
        <label>Fichier PDF (optionnel)</label>
        <input type="file" name="pdf" class="form-control" accept="application/pdf">
    </div>

    <button class="btn btn-primary">Créer</button>
    <a href="{{ route('evenements.index') }}" class="btn btn-secondary">Annuler</a>
</form>
@endsection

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
        });    const form = document.querySelector('form');
    const descriptionField = document.getElementById('description');

    // Mettre à jour le champ caché à chaque changement dans Quill
    quill.on('text-change', function() {
        descriptionField.value = quill.root.innerHTML;
    });

    form.addEventListener('submit', function(e) {
        const text = quill.getText().trim();
        const html = quill.root.innerHTML;

        console.log('Soumission - Texte:', text);
        console.log('Soumission - HTML:', html);

        // Si Quill vide, empêcher l'envoi
        if (!text.length) {
            alert("La description est requise.");
            e.preventDefault();
            return false;
        }

        // Mettre le HTML dans le champ hidden (par sécurité)
        descriptionField.value = html;
        console.log('Valeur du champ description:', descriptionField.value);
    });

    // --- Gestion des matériels par salle ---
    const salleSelect = document.getElementById('salle');
    const materielsSection = document.getElementById('materiels-section');
    const materielsList = document.getElementById('materiels-list');

    salleSelect.addEventListener('change', function() {
        const salleId = this.value;

        if (!salleId) {
            materielsSection.style.display = 'none';
            return;
        }

        materielsSection.style.display = 'block';
        materielsList.innerHTML = `
            <div class="text-center text-muted">
                <div class="spinner-border spinner-border-sm" role="status"></div>
                Chargement des matériels...
            </div>
        `;

        const url = `{{ url('/api/salles') }}/${salleId}/materiels`;
        fetch(url)
            .then(res => res.json())
            .then(materiels => {
                if (!materiels.length) {
                    materielsList.innerHTML = '<div class="text-muted">Aucun matériel disponible.</div>';
                    return;
                }

                let html = '<div class="row">';
                materiels.forEach(m => {
                    const typeName = m.type_materiel ? m.type_materiel.nomTypeMateriel : 'N/A';
                    html += `
                        <div class="col-md-6 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="materiels[]" value="${m.id}" id="materiel_${m.id}">
                                <label class="form-check-label" for="materiel_${m.id}">
                                    <strong>${m.nomMateriel}</strong>
                                    <small class="text-muted d-block">Type: ${typeName} | Réf: ${m.reference || 'N/A'}</small>
                                </label>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                materielsList.innerHTML = html;
            })
            .catch(err => {
                console.error(err);
                materielsList.innerHTML = '<div class="text-danger">Erreur lors du chargement des matériels.</div>';
            });
    });

});
</script>
@endsection
