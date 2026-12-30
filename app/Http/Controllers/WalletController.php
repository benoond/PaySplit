<?php

namespace App\Http\Controllers;

use App\Models\LedgerAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        $wallets = $request->user()
            ->wallets()
            ->latest()
            ->get();

        return view('wallets.index', compact('wallets'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'category' => [
                'required',
                'in:savings,rent,education,bills,emergency,other'
            ],
            'target_amount' => ['nullable', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user, $validated) {

            // Create the wallet.
            $wallet = $user->wallets()->create([
                'name' => $validated['name'],
                'category' => $validated['category'],
                'target_amount' => isset($validated['target_amount'])
                    ? $validated['target_amount'] * 100
                    : null,
                'currency' => 'NGN',
                'description' => $validated['description'] ?? null,
                'status' => 'active',
            ]);

            // Create the wallet's ledger account.
            LedgerAccount::create([
                'user_id' => $user->id,
                'wallet_id' => $wallet->id,
                'account_name' => 'Wallet - ' . $wallet->name,
                'account_type' => 'wallet',
                'currency' => $wallet->currency,
                'status' => 'active',
            ]);
        });

        return redirect()
            ->route('wallets.index')
            ->with('success', 'Wallet created successfully.');
    }
}
