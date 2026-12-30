<?php

namespace App\Http\Controllers;

use App\Models\LedgerAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SalaryAccountController extends Controller
{
    public function index(Request $request)
    {
        $salaryAccount = $request->user()->salaryAccount;

        return view('salary-account.index', compact('salaryAccount'));
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->salaryAccount) {
            return redirect()->route('salary-account.index')
                ->with('error', 'You already have a salary account.');
        }

        $validated = $request->validate([
            'expected_salary_day' => ['required', 'integer', 'between:1,31'],
        ]);

        DB::transaction(function () use ($user, $validated) {

            // Create the demo salary account.
            $salaryAccount = $user->salaryAccount()->create([
                'provider' => 'sandbox-demo',
                'provider_reference' => 'DEMO-' . strtoupper(Str::random(12)),
                'account_name' => $user->name,
                'account_number' => 'DEMO' . random_int(10000000, 99999999),
                'bank_name' => 'PaySplit Sandbox Bank',
                'bank_code' => '000000',
                'currency' => 'NGN',
                'status' => 'active',
                'expected_salary_day' => $validated['expected_salary_day'],
            ]);

            // Create its corresponding ledger account.
            LedgerAccount::create([
                'user_id' => $user->id,
                'salary_account_id' => $salaryAccount->id,
                'account_name' => 'Salary Account - ' . $user->name,
                'account_type' => 'salary',
                'currency' => $salaryAccount->currency,
                'status' => 'active',
            ]);
        });

        return redirect()->route('salary-account.index')
            ->with('success', 'Your demo salary account has been created.');
    }
}
