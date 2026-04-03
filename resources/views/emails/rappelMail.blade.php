Bonjour {{ $user->name }},

RAPPEL : Événement demain
=========================

Vous avez une réservation pour demain :

Événement : {{ $evenement->nomEvenement }}
@if($evenement->description)
Description : {{ strip_tags($evenement->description) }}
@endif


@if($evenement->dateFin and $evenement->dateFin)
Dates : {{ \Carbon\Carbon::parse($evenement->dateDebut)->format('d/m/Y à H:i') }} - {{ \Carbon\Carbon::parse($evenement->dateFin)->format('d/m/Y à H:i') }}
@endif
@if($evenement->salleEvent)
Salle : {{ $evenement->salleEvent->nomSalle }}
@endif
@if($evenement->typeEvenement)
Type : {{ $evenement->typeEvenement }}
@endif
@if($evenement->lienVisio)
Lien visio : {{ $evenement->lienVisio }}
@endif

Cordialement,
L'équipe EventHub

---
Ceci est un email automatique, merci de ne pas y répondre.
