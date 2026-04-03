<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Materiel;
use App\Models\TypeMateriel;
use App\Models\Salle;
use Illuminate\Http\Request;

class MaterielController extends Controller
{
    public function index()
    {
        $materiels = Materiel::with('typeMateriel')->get();
        return view('admin.materiels.index', compact('materiels'));

    }

    public function create()
    {
        $types = TypeMateriel::all();
        $salles = Salle::orderBy('nomSalle')->pluck('nomSalle', 'id');
        return view('admin.materiels.create', compact('types', 'salles'));

    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomMateriel' => 'required|string|max:255',
            'idTypeMateriel' => 'required|exists:typemateriels,id',
            'idSalle' => 'required|exists:salles,id',
            'reference' => 'required|string',
            'etat' => 'required|string',
            'description' => 'required',
            'localisationStockage' => 'required|string',
            'disponible' => 'boolean'
        ]);

        Materiel::create($validated);
        return redirect()->route('materiels.index')->with('success', 'Matériel ajouté');
    }

    public function edit(Materiel $materiel)
    {
        $types = TypeMateriel::all();
        $salles = Salle::orderBy('nomSalle')->pluck('nomSalle', 'id');
        return view('admin.materiels.edit', compact('materiel', 'types', 'salles'));
    }

    public function update(Request $request, Materiel $materiel)
    {
        $validated = $request->validate([
            'nomMateriel' => 'required|string|max:255',
            'idTypeMateriel' => 'required|exists:typemateriels,id',
            'idSalle' => 'required|exists:salles,id',
            'reference' => 'required|string',
            'etat' => 'required|string',
            'description' => 'required',
            'localisationStockage' => 'required|string',
            'disponible' => 'boolean'
        ]);

        $materiel->update($validated);
        return redirect()->route('materiels.index')->with('success', 'Matériel mis à jour');
    }

    public function destroy(Materiel $materiel)
    {
        $materiel->delete();
        return redirect()->route('materiels.index')->with('success', 'Matériel supprimé');
    }
}
