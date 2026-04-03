<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function index()
    {
        $salles = Salle::all();
        return view('admin.salles.index', compact('salles'));
    }

    public function create()
    {
        return view('admin.salles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomSalle' => 'required|string|max:255',
            'batiment' => 'required|string|max:255',
            'capacite' => 'required|integer',
            'disponible' => 'boolean',
            'description' => 'required',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('salles', 'public');
        }

        Salle::create($validated);
        return redirect()->route('salles.index')->with('success', 'Salle créée avec succès');
    }

    public function edit(Salle $salle)
    {
        return view('admin.salles.edit', compact('salle'));
    }

    public function update(Request $request, Salle $salle)
    {
        $validated = $request->validate([
            'nomSalle' => 'required|string|max:255',
            'batiment' => 'required|string|max:255',
            'capacite' => 'required|integer',
            'disponible' => 'boolean',
            'description' => 'required',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('salles', 'public');
        }

        $salle->update($validated);
        return redirect()->route('salles.index')->with('success', 'Salle mise à jour');
    }

    public function destroy(Salle $salle)
    {
        $salle->delete();
        return redirect()->route('salles.index')->with('success', 'Salle supprimée');
    }
}