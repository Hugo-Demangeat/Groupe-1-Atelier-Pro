<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TypeMateriel;
use Illuminate\Http\Request;

class TypeMaterielController extends Controller
{
    public function index()
    {
        $types = TypeMateriel::all();
        return view('admin.typemateriels.index', compact('types'));
    }

    public function create()
    {
        return view('admin.typemateriels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomType' => 'required|string|max:255',
        ]);

        TypeMateriel::create($validated);

        return redirect()->route('typemateriels.index')->with('success', 'Type de matériel ajouté');
    }

    public function edit(TypeMateriel $typemateriel)
    {
        return view('admin.typemateriels.edit', compact('typemateriel'));
    }

    public function update(Request $request, TypeMateriel $typemateriel)
    {
        $validated = $request->validate([
            'nomType' => 'required|string|max:255',
        ]);

        $typemateriel->update($validated);

        return redirect()->route('typemateriels.index')->with('success', 'Type de matériel mis à jour');
    }

    public function destroy(TypeMateriel $typemateriel)
    {
        $typemateriel->delete();
        return redirect()->route('typemateriels.index')->with('success', 'Type de matériel supprimé');
    }
}
