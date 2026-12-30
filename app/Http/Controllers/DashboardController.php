<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        return view('dashboard', [
            'user' => $user,
            'wallets' => $user->wallets()->count(),
            'beneficiaries' => $user->beneficiaries()->count(),
            'splitRules' => $user->splitRules()->count(),
            'salaryAccount' => $user->salaryAccount,
            'recentTransactions' => $user->transactions()
                ->latest()
                ->take(5)
                ->get(),
        ]);
    }
}
