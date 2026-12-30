<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureKycIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $kyc = $request->user()?->kycRecord;

        if (!$kyc || $kyc->status !== 'approved') {
            return redirect()
                ->route('kyc.create')
                ->with('error', 'Please complete KYC verification before accessing this feature.');
        }

        return $next($request);
    }
}