<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function pending()
    {
        $users = User::where('actif', false)->get();
        return view('admin.users.pending', compact('users'));
    }

    public function activate(User $user)
    {
        $user->actif = true;
        $user->save();

        return redirect()->route('admin.users.pending')->with('success', 'Utilisateur activé !');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.pending')->with('success', 'Utilisateur supprimé !');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'permission' => ['required', 'string', 'in:etudiant,professeur'],
            // champs optionnels gérés si présents dans le formulaire
            'actif' => ['sometimes', 'boolean'],
            'admin' => ['sometimes', 'boolean'],
        ]);

        // Si les checkbox ne sont pas envoyées, forcer à false
        if ($request->has('actif')) {
            $user->actif = (bool) $request->input('actif');
        }

        if ($request->has('admin')) {
            $user->admin = (bool) $request->input('admin');
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->permission = $data['permission'];
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour !');
    }
}