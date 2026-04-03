<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Evenement;
use App\Models\Salle;
use App\Models\User;
use App\Models\Materiel;
use Illuminate\Http\Request;

class EvenementController extends Controller
{
    
    //Nettoie le HTML (Anti-XSS)
    
    private function sanitizeHtml($html)
    {
        if (empty($html)) {
            return $html;
        }
        
        $decoded = html_entity_decode($html, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        $config = \HTMLPurifier_Config::createDefault();
        $config->set('HTML.Allowed', 'p,br,strong,em,u,s,ol,ul,li,a[href],h1,h2,h3');
        $config->set('CSS.AllowedProperties', 'text-align');
        $config->set('Cache.DefinitionImpl', null);
        
        $purifier = new \HTMLPurifier($config);
        return $purifier->purify($decoded);
    }

    //Gestion des conflits dates/salles

    private function hasConflict($salleId, $dateDebut, $dateFin, $excludeEventId = null)
    {
        return Evenement::where('salle', $salleId)
            ->when($excludeEventId, function($q) use ($excludeEventId) {
                return $q->where('id', '!=', $excludeEventId);
            })
            ->where(function($q) use ($dateDebut, $dateFin) {
                return $q
                    ->whereBetween('dateDebut', [$dateDebut, $dateFin])
                    ->orWhereBetween('dateFin', [$dateDebut, $dateFin])
                    ->orWhere(function($q2) use ($dateDebut, $dateFin) {
                        return $q2
                            ->where('dateDebut', '<=', $dateDebut)
                            ->where('dateFin', '>=', $dateFin);
                    });
            })
            ->exists();
    }

    public function index()
    {
        $evenements = Evenement::with(['salleEvent', 'auteurUser'])->get();
        return view('admin.evenements.index', compact('evenements'));
    }

    public function create()
    {
        $salles = Salle::all();
        return view('admin.evenements.create', compact('salles'));
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'nomEvenement' => 'required|string|max:255',
            'description' => 'required',
            'salle' => 'required|exists:salles,id',
            'dateDebut' => 'required|date',
            'dateFin' => 'required|date|after:dateDebut',
            'typeEvenement' => 'required|string',
            'publicCible' => 'required|string',
            'nbPlacesMax' => 'required|integer',
            'inscriptionRequise' => 'boolean',
            'lienVisio' => 'nullable|string',
            'pdf' => 'nullable|file|mimes:pdf|max:4096',
            'materiels' => 'nullable|array',
            'materiels.*' => 'exists:materiels,id',
        ]);

        // Définir l'auteur comme l'utilisateur connecté
        $validated['auteur'] = auth()->id();

        // Vérifier les conflits de réservation de salle
        if ($this->hasConflict($validated['salle'], $validated['dateDebut'], $validated['dateFin'])) {
            return back()->withInput()->with('error', 'Cette salle est déjà réservée pour cette période.');
        }

        // Nettoyer contre XSS
        if (isset($validated['description'])) {
            $validated['description'] = $this->sanitizeHtml($validated['description']);
        }

        if ($request->hasFile('pdf')) {
            $validated['pdf'] = $request->file('pdf')->store('evenements/pdf', 'public');
        }

        $evenement = Evenement::create($validated);
        
        // Attacher les matériels sélectionnés
        if ($request->has('materiels')) {
            $evenement->materiel()->attach($request->materiels);
        }
        
        return redirect()->route('evenements.index')->with('success', 'Événement créé');
    }

    public function edit(Evenement $evenement)
    {
        $salles = Salle::all();
        return view('admin.evenements.edit', compact('evenement', 'salles'));
    }

    public function update(Request $request, Evenement $evenement)
    {
        $validated = $request->validate([
            'nomEvenement' => 'required|string|max:255',
            'description' => 'required',
            'salle' => 'required|exists:salles,id',
            'dateDebut' => 'required|date',
            'dateFin' => 'required|date|after:dateDebut',
            'typeEvenement' => 'required|string',
            'publicCible' => 'required|string',
            'nbPlacesMax' => 'required|integer',
            'inscriptionRequise' => 'boolean',
            'lienVisio' => 'nullable|string',
            'pdf' => 'nullable|file|mimes:pdf|max:4096',
            'materiels' => 'nullable|array',
            'materiels.*' => 'exists:materiels,id',
        ]);

        // L'auteur ne peut pas être modifié lors de la mise à jour

        // Vérifier les conflits de réservation de salle (en excluant l'événement actuel)
        if ($this->hasConflict($validated['salle'], $validated['dateDebut'], $validated['dateFin'], $evenement->id)) {
            return back()->withInput()->with('error', 'Cette salle est déjà réservée pour cette période.');
        }

        // Nettoyer contre XSS
        if (isset($validated['description'])) {
            $validated['description'] = $this->sanitizeHtml($validated['description']);
        }

        if ($request->hasFile('pdf')) {
            $validated['pdf'] = $request->file('pdf')->store('evenements/pdf', 'public');
        }

        $evenement->update($validated);
        
        // Attacher les matériels sélectionnés
        if ($request->has('materiels')) {
            $evenement->materiel()->sync($request->materiels);
        } else {
            $evenement->materiel()->detach();
        }
        
        return redirect()->route('evenements.index')->with('success', 'Événement mis à jour');
    }

    public function destroy(Evenement $evenement)
    {
        $evenement->delete();
        return redirect()->route('evenements.index')->with('success', 'Événement supprimé');
    }

    public function show(Evenement $evenement)
    {
        return view('app.evenement', compact('evenement'));
    }

    //Affiche la page calendrier et récupère les événements dans $events
    public function calendrier()
    {
        $events = Evenement::all()->map(function ($e) {
            return [
                'id' => $e->id,
                'title' => $e->nomEvenement,
                'start' => \Carbon\Carbon::parse($e->dateDebut)->toIso8601String(),
                'end' => \Carbon\Carbon::parse($e->dateFin)->toIso8601String(),
                'url' => route('app.evenement', $e->id),
            ];
        });

        return view('app.calendrier', ['events' => $events]);
    }



    public function createForUser()
    {
        $salles = Salle::all();
        return view('app.evenements.create', compact('salles'));
    }



    public function storeForUser(Request $request)
    {
        $validated = $request->validate([
            'nomEvenement' => 'required|string|max:255',
            'description' => 'required',
            'salle' => 'required|exists:salles,id',
            'dateDebut' => 'required|date',
            'dateFin' => 'required|date|after:dateDebut',
            'typeEvenement' => 'required|string',
            'publicCible' => 'required|string',
            'nbPlacesMax' => 'required|integer|min:1',
            'lienVisio' => 'nullable|url',
            'pdf' => 'nullable|file|mimes:pdf|max:4096',
            'materiels' => 'nullable|array',
            'materiels.*' => 'exists:materiels,id',
        ]);

        // Vérifier les conflits
        if ($this->hasConflict($validated['salle'], $validated['dateDebut'], $validated['dateFin'])) {
            return back()->withInput()->with('error', 'Cette salle est déjà réservée pour cette période. Veuillez choisir une autre salle ou modifier les dates.');
        }

        // Récupération de l'auteur
        $validated['auteur'] = auth()->id();
        $validated['inscriptionRequise'] = $request->has('inscriptionRequise') ? 1 : 0;

        // Nettoyer contre XSS
        if (isset($validated['description'])) {
            $validated['description'] = $this->sanitizeHtml($validated['description']);
        }

        if ($request->hasFile('pdf')) {
            $validated['pdf'] = $request->file('pdf')->store('evenements/pdf', 'public');
        }

        try {
            $evenement = Evenement::create($validated);
            
            // Attacher les matériels sélectionnés
            if ($request->has('materiels')) {
                $evenement->materiel()->attach($request->materiels);
            }
            
            return redirect()->route('calendrier')->with('success', 'Événement créé avec succès');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la création: ' . $e->getMessage());
        }
    }

    public function editForUser(Evenement $evenement)
    {
        // Vérifier que l'utilisateur est l'auteur de l'événement
        if ($evenement->auteur !== auth()->id()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        $salles = Salle::all();
        return view('app.evenements.edit', compact('evenement', 'salles'));
    }

    public function updateForUser(Request $request, Evenement $evenement)
    {
        // Vérifier que l'utilisateur est l'auteur de l'événement
        if ($evenement->auteur !== auth()->id()) {
            abort(403, 'Vous n\'êtes pas autorisé à modifier cet événement.');
        }

        $validated = $request->validate([
            'nomEvenement' => 'required|string|max:255',
            'description' => 'required',
            'salle' => 'required|exists:salles,id',
            'dateDebut' => 'required|date',
            'dateFin' => 'required|date|after:dateDebut',
            'typeEvenement' => 'required|string',
            'publicCible' => 'required|string',
            'nbPlacesMax' => 'required|integer|min:1',
            'lienVisio' => 'nullable|url',
            'pdf' => 'nullable|file|mimes:pdf|max:4096',
            'materiels' => 'nullable|array',
            'materiels.*' => 'exists:materiels,id',
        ]);

        // Vérifier les conflits (en excluant l'événement actuel)
        if ($this->hasConflict($validated['salle'], $validated['dateDebut'], $validated['dateFin'], $evenement->id)) {
            return back()->withInput()->with('error', 'Cette salle est déjà réservée pour cette période. Veuillez choisir une autre salle ou modifier les dates.');
        }

        $validated['inscriptionRequise'] = $request->has('inscriptionRequise') ? 1 : 0;

        // Nettoyer contre XSS
        if (isset($validated['description'])) {
            $validated['description'] = $this->sanitizeHtml($validated['description']);
        }

        if ($request->hasFile('pdf')) {
            $validated['pdf'] = $request->file('pdf')->store('evenements/pdf', 'public');
        }

        try {
            $evenement->update($validated);
            
            // Synchroniser les matériels sélectionnés
            if ($request->has('materiels')) {
                $evenement->materiel()->sync($request->materiels);
            } else {
                $evenement->materiel()->detach();
            }
            
            return redirect()->route('app.evenement', $evenement)->with('success', 'Événement mis à jour avec succès');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }



    public function getMaterielsBySalle(Salle $salle)
    {
        $materiels = Materiel::where('idSalle', $salle->id)
            ->where('disponible', true)
            ->with('typeMateriel')
            ->get();
        
        return response()->json($materiels);
    }
}
