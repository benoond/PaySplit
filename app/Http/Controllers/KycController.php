<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KycController extends Controller
{
    public function create(Request $request)
    {
        $kyc = $request->user()->kycRecord;

        return view('kyc.create', compact('kyc'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'identity_type' => ['required', 'in:nin,bvn'],
            'identity_reference' => [
                'required',
                'string',
                'max:50',
                'regex:/^DEMO-(NIN|BVN)-[A-Z0-9-]+$/',
            ],
        ], [
            'identity_reference.regex' =>
                'Use a fictional demo reference, e.g. DEMO-NIN-12345.',
        ]);

        $user = $request->user();

        $user->kycRecord()->updateOrCreate(
            [],
            [
                'country' => $user->country,
                'identity_type' => $validated['identity_type'],
                'identity_reference' => $validated['identity_reference'],
                'status' => 'pending_review',
                'provider' => 'sandbox-demo',
                'submitted_at' => now(),
                'verified_at' => null,
                'rejection_reason' => null,
            ]
        );

        return redirect()
            ->route('kyc.create')
            ->with('success', 'Your demo KYC submission has been received.');
    }
}