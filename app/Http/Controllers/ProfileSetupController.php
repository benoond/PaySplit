<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileSetupController extends Controller
{
    public function edit()
    {
        return view('profile.setup');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'phone' => [
                'required',
                'string',
                'max:20',
            ],
            'country' => [
                'required',
                'string',
                'max:100',
            ],
        ]);

        $request->user()->update($validated);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Your profile has been completed successfully.');
    }
}
