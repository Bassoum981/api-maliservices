<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use App\Models\Professionnel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Vérifier si les identifiants sont corrects
        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Identifiants invalides'
            ], 401);
        }

        // Récupérer l'utilisateur
        $user = User::where('email', $request->email)->firstOrFail();

        // Créer le Token pour Flutter
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }
    /**
     * Inscription pour l'application MaliServices (Client)
     */
    public function registerClient(Request $request)
    {
        // 1. Validation des données entrantes depuis Flutter
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'telephone' => 'nullable|string', // Optionnel au début
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 2. Création de l'utilisateur de base
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'client',
        ]);

        // 3. Création du profil spécifique dans la table 'clients'
        Client::create([
            'user_id' => $user->id,
            'telephone' => $request->telephone,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Compte client créé avec succès',
            'user' => $user
        ], 201);
    }

    /**
     * Inscription pour l'application MaliServices Pro (Professionnel)
     */
    public function registerPro(Request $request)
    {
        // 1. Validation (Ici on ajoute le metier_id qui est obligatoire pour un pro)
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'metier_id' => 'required|exists:metiers,id', // On vérifie que le métier existe
            'telephone' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 2. Création de l'utilisateur
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pro',
        ]);

        // 3. Création du profil spécifique dans la table 'professionnels'
        Professionnel::create([
            'user_id' => $user->id,
            'metier_id' => $request->metier_id,
            'telephone' => $request->telephone,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Compte professionnel créé avec succès',
            'user' => $user
        ], 201);
    }
}
