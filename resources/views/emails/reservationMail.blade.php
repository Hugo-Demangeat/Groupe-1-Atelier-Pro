Bonjour {{ $organisateur->name }},

NOUVELLE RÉSERVATION
====================

Un participant vient de réserver une place pour votre événement.

INFORMATIONS DU PARTICIPANT
----------------------------
Nom : {{ $participant->name }}
@if($participant->permission)
Statut : {{ $participant->permission }}
@endif

DÉTAILS DE L'ÉVÉNEMENT
-----------------------
Événement : {{ $evenement->nomEvenement }}
Dates : {{ \Carbon\Carbon::parse($evenement->dateDebut)->format('d/m/Y à H:i') }} - {{ \Carbon\Carbon::parse($evenement->dateFin)->format('d/m/Y à H:i') }}
@if($evenement->salleEvent)
Salle : {{ $evenement->salleEvent->nomSalle }}
@endif

@php
    $placesReservees = $evenement->reservation()->count();
    $placesMax = $evenement->nbPlacesMax ?? 0;
@endphp
STATISTIQUES
------------
@if($placesMax > 0)
Places réservées : {{ $placesReservees }} / {{ $placesMax }}
@if($placesReservees >= $placesMax)
ATTENTION : L'événement est complet !
@endif
@else
Places réservées : {{ $placesReservees }}
@endif

Cordialement,
L'équipe EventHub

---
Ceci est un email automatique, merci de ne pas y répondre.
