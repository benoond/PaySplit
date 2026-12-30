<?php

namespace App\Http\Controllers;

use App\Models\SalaryPayment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Services\SalarySplitService;

class SalaryPaymentController extends Controller
{
    public function index(Request $request)
    {
        $salaryAccount = $request->user()->salaryAccount;

        $payments = $request->user()
            ->salaryPayments()
            ->latest()
            ->get();

        return view('salary-payments.index', compact(
            'salaryAccount',
            'payments'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'gt:0', 'max:100000000'],
            'payment_description' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();
        $salaryAccount = $user->salaryAccount;

        if (!$salaryAccount || $salaryAccount->status !== 'active') {
            return back()->with('error', 'You need an active salary account.');
        }

        // Convert Naira to kobo.
        $amountInKobo = (int) round(
            (float) $validated['amount'] * 100
        );

        if ($amountInKobo <= 0) {
            return back()->withErrors([
                'amount' => 'Enter a valid salary amount.',
            ]);
        }

        $salaryPayment = SalaryPayment::create([
            'user_id' => $user->id,
            'salary_account_id' => $salaryAccount->id,
            'provider' => 'sandbox-demo',
            'provider_reference' => 'DEMO-' . Str::uuid(),
            'amount' => $amountInKobo,
            'currency' => $salaryAccount->currency,
            'status' => 'confirmed',
            'received_at' => now(),
            'confirmed_at' => now(),
            'payment_description' => $validated['payment_description']
                ?? 'Simulated salary payment',
        ]);
        
        // Automatically calculate and record the salary split.
        app(SalarySplitService::class)->execute($salaryPayment);

        return redirect()
            ->route('salary-payments.index')
            ->with('success', 'Demo salary payment recorded successfully.');
    }
}
