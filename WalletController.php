<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function solde()
    {
        $user = Auth::guard('api')->user();
        return response()->json([
            'data' => [
                'solde' => $user->solde,
            ],
            'message' => 'Solde retrieved successfully',
        ], 200);
    }

    public function spend(Request $request)
    {
        $validated = $request->validate([
            'montant' => 'required|integer|min:10',
        ]);

        $user = Auth::guard('api')->user();

        if ($user->solde < $validated['montant']) {
            return response()->json([
                'message' => 'Solde insuffisant',
            ], 422);
        }

        $user->solde -= $validated['montant'];
        $user->save();

        return response()->json([
            'data' => [
                'solde' => $user->solde,
            ],
            'message' => 'Dépense effectuée avec succès',
        ], 200);
    }
}