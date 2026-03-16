<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransferRequest;
use App\Models\Transaction;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransferController extends Controller
{
    /**
     * Display a listing of the resource.
     */

  

    public function deposit(StoreTransferRequest $request, $id)
{
    $validete = $request->validated();

    $wallet = Wallet::where('id', $id)
        ->where('user_id', Auth::id())
        ->first();

    if (!$wallet) {
        return response()->json([
            "success" => false,
            "message" => "Wallet introuvable ou accès non autorisé."
        ], 404);
    }

    $wallet->balance += $validete['amount'];
    $wallet->save();

    $transaction = Transaction::create([
        'wallet_id' => $wallet->id,
        'type' => 'deposit',
        'amount' => $validete['amount'],
        'description' => $validete['description'] ?? 'Dépôt',
        'reference' => $wallet->balance
    ]);

    return response()->json([
        "success" => true,
        "message" => "Dépôt effectué avec succès.",
        "data" => [
               "transaction"=>$transaction,
               "wallet"=>$wallet
        ]

    ], 200);
}
public function withdraw(StoreTransferRequest $request, $id)
{
    $validated = $request->validated();

    $wallet = Wallet::where('id', $id)
        ->where('user_id', Auth::id())
        ->first();

    if (!$wallet) {
        return response()->json([
            "success" => false,
            "message" => "Wallet introuvable ou accès non autorisé."
        ], 404);
    }

    if ($wallet->balance < $validated['amount']) {
        return response()->json([
            "success" => false,
            "message" => "Solde insuffisant."
        ], 400);
    }

    $wallet->balance -= $validated['amount'];
    $wallet->save();

    $transaction = Transaction::create([
        'wallet_id' => $wallet->id,
        'type' => 'withdraw',
        'amount' => $validated['amount'],
        'description' => $validated['description'] ?? 'Retrait',
        'balance_after' => $wallet->balance
    ]);

    return response()->json([
        "success" => true,
        "message" => "Retrait effectué avec succès.",
        "data" => [
            "transaction" => [
                "id" => $transaction->id,
                "wallet_id" => $transaction->wallet_id,
                "type" => $transaction->type,
                "amount" => $transaction->amount,
                "description" => $transaction->description,
                "balance_after" => $wallet->balance,
                "created_at" => $transaction->created_at
            ],
            "wallet" => [
                "id" => $wallet->id,
                "name" => $wallet->name,
                "currency" => $wallet->currency,
                "balance" => $wallet->balance
            ]
        ]
    ], 200);
}
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
