<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CompteAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $email = 'admin@mail.com';

        if (!User::where('email', $email)->exists()) {
            $user = User::create([
                'name' => 'Administrateur',
                'email' => $email,
                'password' => Hash::make('adminMDP'),
            ]);

            $user->permission = 'admin';
            $user->admin = 1;
            $user->actif = 1;
            $user->email_verified_at = now();
            $user->save();
        } 

        // --- Ajout d'un compte professeur ---
        $userEmail = 'userProf@mail.com';

        if (!User::where('email', $userEmail)->exists()) {
            $normalUser = User::create([
            'name' => 'Professeur',
            'email' => $userEmail,
            'password' => Hash::make('userMDP'),
        ]);

        $normalUser->permission = 'professeur';
        $normalUser->admin = 0;
        $normalUser->actif = 1;
        $normalUser->email_verified_at = now();
        $normalUser->save();
            return;
        }

        // --- Ajout d'un compte etudiant ---
        $userEmail = 'user@mail.com';

        if (!User::where('email', $userEmail)->exists()) {
            $normalUser = User::create([
            'name' => 'Utilisateur',
            'email' => $userEmail,
            'password' => Hash::make('userMDP'),
        ]);

        $normalUser->permission = 'etudiant';
        $normalUser->admin = 0;
        $normalUser->actif = 1;
        $normalUser->email_verified_at = now();
        $normalUser->save();
            return;
        }
    }
}