<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAuthrRequest;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(StoreAuthrRequest $request)
    {

        $validated = $request->validated();
        try {
            $validated['password'] = bcrypt($validated['password']);
            $user = User::create($validated);
            $token = $user->createToken('api-token')->plainTextToken;
            return response()->json([
                "status" => true,
                "message" => "Inscription réussie",
                'data' => $user,
                'token' => $token
            ], 201);
        } catch (Exception $e) {
            return response()->json([
                "status" => false,
                "message" => "Erreur de validation.",
                'error' => $e->getMessage(),

            ], 201);

        }

    }


    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Identifiants incorrects'
            ], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            "success" => true,
            "message" => "Connexion réussie.",
            'user' => $user,
            'token' => $token
        ]);
    }


    public function logout(Request $request)
    {
         if (!$request->user()->currentAccessToken()->delete()){
            return response()->json([
                "success" => false,
                "message" => "Non authentifié."
            ]);
            

        }


        $request->user()->currentAccessToken()->delete();
            return response()->json([
                "success" => true,
                "message" => "Déconnexion réussie."
            ]);
        
        






    }


    public function user(Request $request)
    {
        return response()->json($request->user());
    }

}
