<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KycRecord;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KycManagementController extends Controller
{
    public function index()
    {
        $kycRecords = KycRecord::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.kyc.index', compact('kycRecords'));
    }

    public function show(KycRecord $kycRecord)
    {
        $kycRecord->load('user');

        return view('admin.kyc.show', compact('kycRecord'));
    }

    public function approve(Request $request, KycRecord $kycRecord)
    {
        if ($kycRecord->status !== 'pending_review') {
            return back()->with('error', 'This KYC submission is not awaiting review.');
        }

        DB::transaction(function () use ($request, $kycRecord) {

            $kycRecord->update([
                'status' => 'approved',
                'verified_at' => now(),
                'rejection_reason' => null,
            ]);

            AuditLog::create([
                'actor_user_id' => $request->user()->id,
                'subject_user_id' => $kycRecord->user_id,
                'action' => 'kyc_approved',
                'auditable_type' => KycRecord::class,
                'auditable_id' => $kycRecord->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => [
                    'new_status' => 'approved',
                ],
            ]);
        });

        return redirect()
            ->route('admin.kyc.show', $kycRecord->id)
            ->with('success', 'KYC submission approved successfully.');
    }

    public function reject(Request $request, KycRecord $kycRecord)
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        if ($kycRecord->status !== 'pending_review') {
            return back()->with('error', 'This KYC submission is not awaiting review.');
        }

        DB::transaction(function () use ($request, $kycRecord, $validated) {

            $kycRecord->update([
                'status' => 'rejected',
                'verified_at' => null,
                'rejection_reason' => $validated['rejection_reason'],
            ]);

            AuditLog::create([
                'actor_user_id' => $request->user()->id,
                'subject_user_id' => $kycRecord->user_id,
                'action' => 'kyc_rejected',
                'auditable_type' => KycRecord::class,
                'auditable_id' => $kycRecord->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => [
                    'new_status' => 'rejected',
                    'reason' => $validated['rejection_reason'],
                ],
            ]);
        });

        return redirect()
            ->route('admin.kyc.show', $kycRecord->id)
            ->with('success', 'KYC submission rejected.');
    }









    public function reopen(Request $request, KycRecord $kycRecord)
    {
        $validated = $request->validate([
            'reopen_reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);
    
        $reopened = DB::transaction(function () use ($request, $kycRecord, $validated) {
    
            $record = KycRecord::whereKey($kycRecord->id)
                ->lockForUpdate()
                ->firstOrFail();
    
            if (!in_array($record->status, ['approved', 'rejected'])) {
                return false;
            }
    
            $previousStatus = $record->status;
    
            $record->update([
                'status' => 'pending_review',
                'verified_at' => null,
                'rejection_reason' => null,
            ]);
    
            AuditLog::create([
                'actor_user_id' => $request->user()->id,
                'subject_user_id' => $record->user_id,
                'action' => 'kyc_reopened',
                'auditable_type' => KycRecord::class,
                'auditable_id' => $record->id,
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'metadata' => [
                    'previous_status' => $previousStatus,
                    'new_status' => 'pending_review',
                    'reason' => $validated['reopen_reason'],
                ],
            ]);
    
            return true;
        });
    
        if (!$reopened) {
            return back()->with('error', 'Only approved or rejected KYC submissions can be reopened.');
        }
    
        return redirect()->route('admin.kyc.show', $kycRecord->id)
            ->with('success', 'KYC submission reopened and returned to Pending Review.');
    }






}