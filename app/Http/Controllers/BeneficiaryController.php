<?php

namespace App\Http\Controllers;

use App\Models\LedgerAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BeneficiaryController extends Controller
{
    public function index(Request $request)
    {
        $beneficiaries = $request->user()
            ->beneficiaries()
            ->latest()
            ->get();

        return view('beneficiaries.index', compact('beneficiaries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'bank_name' => ['required', 'string', 'max:100'],
            'account_name' => ['required', 'string', 'max:100'],
            'account_number' => ['required', 'string', 'digits:10'],
            'narration' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();

        DB::transaction(function () use ($user, $validated) {

            // Create the demo beneficiary.
            $beneficiary = $user->beneficiaries()->create([
                'name' => $validated['name'],
                'bank_name' => $validated['bank_name'],
                'bank_code' => '000000',
                'account_number' => $validated['account_number'],
                'account_name' => $validated['account_name'],
                'provider' => 'sandbox-demo',
                'provider_reference' => 'DEMO-' . strtoupper(Str::random(12)),
                'currency' => 'NGN',
                'status' => 'active',
                'narration' => $validated['narration'] ?? null,
            ]);

            // Create the beneficiary's ledger account.
            LedgerAccount::create([
                'user_id' => $user->id,
                'beneficiary_id' => $beneficiary->id,
                'account_name' => 'Beneficiary - ' . $beneficiary->name,
                'account_type' => 'beneficiary',
                'currency' => $beneficiary->currency,
                'status' => 'active',
            ]);
        });

        return redirect()
            ->route('beneficiaries.index')
            ->with('success', 'Demo beneficiary created successfully.');
    }
}
