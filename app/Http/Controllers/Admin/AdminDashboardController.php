<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\KycRecord;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),

            'totalKyc' => KycRecord::count(),

            'pendingKyc' => KycRecord::where(
                'status',
                'pending_review'
            )->count(),

            'approvedKyc' => KycRecord::where(
                'status',
                'approved'
            )->count(),

            'rejectedKyc' => KycRecord::where(
                'status',
                'rejected'
            )->count(),
        ]);
    }
}