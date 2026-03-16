<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWalletRequest;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Wallets = Wallet::where('user_id', Auth::id())->get();
        return response()->json([
            'status' => true,
            'message' => "Liste des wallets récupérée.",
            "data" => $Wallets,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWalletRequest $request)
    {
        $validate = $request->validated();
        $validate['user_id'] = Auth::user()->id;

        $wallet = Wallet::create($validate);
        return response()->json([
            "status" => true,
            "message" => "Wallet créé avec succès",
            'data' => $wallet,

        ], 201);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user_id = auth::user()->id;

        $wallet = Wallet::where('id', $id)
            ->where('user_id', $user_id)->first();

        if (!$wallet) {

            $walletExists = Wallet::find($id);

            if (!$walletExists) {
                return response()->json([
                    "success" => false,
                    "message" => "Wallet introuvable."
                ], 404);
            }

            return response()->json([
                "success" => false,
                "message" => "Vous n'êtes pas autorisé à accéder à ce wallet."
            ], 403);
        }

        return response()->json([
            "success" => true,
            "message" => "Détail du wallet récupéré.",
            "data" => $wallet
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
