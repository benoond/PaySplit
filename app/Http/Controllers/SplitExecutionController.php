<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SplitExecutionController extends Controller
{
    public function index(Request $request)
    {
        $executions = $request->user()
            ->splitExecutions()
            ->with([
                'salaryPayment',
                'items.splitRule.wallet',
                'items.splitRule.beneficiary',
            ])
            ->latest()
            ->paginate(10);

        return view('split-executions.index', compact('executions'));
    }

    public function show(Request $request, int $id)
    {
        $execution = $request->user()
            ->splitExecutions()
            ->with([
                'salaryPayment',
                'items.splitRule.wallet',
                'items.splitRule.beneficiary',
            ])
            ->whereKey($id)
            ->firstOrFail();

        return view('split-executions.show', compact('execution'));
    }
}
