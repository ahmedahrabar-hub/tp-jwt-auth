<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminWalletController extends Controller
{
    public function credit(Request $request, string $user)
    {
        $validated = $request->validate([
            'montant' => 'required|integer|min:1',
        ]);

        $targetUser = User::find($user);
        if (!$targetUser) {
            return response()->json([
                'message' => 'Utilisateur non trouvé',
            ], 404);
        }

        $targetUser->solde += $validated['montant'];
        $targetUser->save();

        return response()->json([
            'data' => [
                'solde' => $targetUser->solde,
            ],
            'message' => 'Crédit effectué avec succès',
        ], 200);
    }

    public function debit(Request $request, string $user)
    {
        $validated = $request->validate([
            'montant' => 'required|integer|min:1',
        ]);

        $targetUser = User::find($user);
        if (!$targetUser) {
            return response()->json([
                'message' => 'Utilisateur non trouvé',
            ], 404);
        }

        if ($targetUser->solde < $validated['montant']) {
            return response()->json([
                'message' => 'Solde insuffisant pour ce débit',
            ], 422);
        }

        $targetUser->solde -= $validated['montant'];
        $targetUser->save();

        return response()->json([
            'data' => [
                'solde' => $targetUser->solde,
            ],
            'message' => 'Débit effectué avec succès',
        ], 200);
    }
}