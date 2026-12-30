<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SplitRuleController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $splitRules = $user->splitRules()
            ->with(['wallet', 'beneficiary'])
            ->orderBy('priority')
            ->orderBy('created_at')
            ->get();

        $wallets = $user->wallets()
            ->where('status', 'active')
            ->get();

        $beneficiaries = $user->beneficiaries()
            ->where('status', 'active')
            ->get();

        return view('split-rules.index', compact(
            'splitRules',
            'wallets',
            'beneficiaries'
        ));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'destination_type' => ['required', 'in:wallet,beneficiary'],
            'destination_id' => ['required', 'integer'],
            'rule_type' => ['required', 'in:fixed,percentage'],
            'value' => ['required', 'numeric', 'min:1'],
            'priority' => ['required', 'integer', 'between:1,10'],
        ]);

        $user = $request->user();


        // Prevent a destination from having more than one split rule.
        if ($validated['destination_type'] === 'wallet') {

            $duplicateRule = $user->splitRules()
                ->where('wallet_id', $validated['destination_id'])
                ->exists();

        } else {

            $duplicateRule = $user->splitRules()
                ->where('beneficiary_id', $validated['destination_id'])
                ->exists();

        }

        if ($duplicateRule) {
            return back()
                ->withErrors([
                    'destination_id' => 'This destination already has a split rule.'
                ])
                ->withInput();
        }


        // Confirm that the selected destination belongs to this user.
        if ($validated['destination_type'] === 'wallet') {
            $destinationExists = $user->wallets()
                ->where('id', $validated['destination_id'])
                ->where('status', 'active')
                ->exists();
        } else {
            $destinationExists = $user->beneficiaries()
                ->where('id', $validated['destination_id'])
                ->where('status', 'active')
                ->exists();
        }

        if (!$destinationExists) {
            return back()
                ->withErrors(['destination_id' => 'Invalid destination selected.'])
                ->withInput();
        }

        // Store money in kobo and percentages in basis points.
        if ($validated['rule_type'] === 'fixed') {
            if (!is_numeric($validated['value']) ||
                floor((float) $validated['value']) != (float) $validated['value'] ||
                (float) $validated['value'] > 99999999999999 / 100) {
                return back()->withErrors([
                    'value' => 'Enter a valid whole amount in Naira.'
                ])->withInput();
            }

            $storedValue = (int) $validated['value'] * 100;
        } else {
            if ((float) $validated['value'] > 100) {
                return back()->withErrors([
                    'value' => 'Percentage cannot exceed 100.'
                ])->withInput();
            }

            $scaled = (float) $validated['value'] * 100;

            if (floor($scaled) != $scaled) {
                return back()->withErrors([
                    'value' => 'Percentage can have at most two decimal places.'
                ])->withInput();
            }

            $storedValue = (int) $scaled;
        }

        $data = [
            'user_id' => $user->id,
            'name' => $validated['name'],
            'rule_type' => $validated['rule_type'],
            'value' => $storedValue,
            'priority' => $validated['priority'],
            'status' => 'active',
        ];

        if ($validated['destination_type'] === 'wallet') {
            $data['wallet_id'] = $validated['destination_id'];
            $data['beneficiary_id'] = null;
        } else {
            $data['wallet_id'] = null;
            $data['beneficiary_id'] = $validated['destination_id'];
        }

        $user->splitRules()->create($data);

        return redirect()
            ->route('split-rules.index')
            ->with('success', 'Split rule created successfully.');
    }







    public function edit(Request $request, $id)
    {
        $user = $request->user();
    
        $splitRule = $user->splitRules()
            ->with(['wallet', 'beneficiary'])
            ->whereKey($id)
            ->firstOrFail();
    
        $wallets = $user->wallets()->where('status', 'active')->get();
        $beneficiaries = $user->beneficiaries()->where('status', 'active')->get();
    
        return view('split-rules.edit', compact(
            'splitRule',
            'wallets',
            'beneficiaries'
        ));
    }
    
    public function update(Request $request, $id)
    {
        $user = $request->user();
    
        $splitRule = $user->splitRules()
            ->whereKey($id)
            ->firstOrFail();
    
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'destination_type' => ['required', 'in:wallet,beneficiary'],
            'destination_id' => ['required', 'integer'],
            'rule_type' => ['required', 'in:fixed,percentage'],
            'value' => $request->input('rule_type') === 'percentage'
                ? ['required', 'numeric', 'min:0.01', 'max:100', 'regex:/^\d+(\.\d{1,2})?$/']
                : ['required', 'integer', 'min:1'],
            'priority' => ['required', 'integer', 'between:1,10'],
        ]);
    
        // Confirm that the selected destination belongs to this user.
        if ($validated['destination_type'] === 'wallet') {
            $destinationExists = $user->wallets()
                ->whereKey($validated['destination_id'])
                ->where('status', 'active')
                ->exists();
    
            $duplicateExists = $user->splitRules()
                ->where('wallet_id', $validated['destination_id'])
                ->where('id', '!=', $splitRule->id)
                ->exists();
    
            if (!$destinationExists) {
                return back()->withErrors([
                    'destination_id' => 'Please select a valid wallet.'
                ])->withInput();
            }
    
            if ($duplicateExists) {
                return back()->withErrors([
                    'destination_id' => 'This wallet already has a split rule.'
                ])->withInput();
            }
    
            $walletId = $validated['destination_id'];
            $beneficiaryId = null;
        } else {
            $destinationExists = $user->beneficiaries()
                ->whereKey($validated['destination_id'])
                ->where('status', 'active')
                ->exists();
    
            $duplicateExists = $user->splitRules()
                ->where('beneficiary_id', $validated['destination_id'])
                ->where('id', '!=', $splitRule->id)
                ->exists();
    
            if (!$destinationExists) {
                return back()->withErrors([
                    'destination_id' => 'Please select a valid beneficiary.'
                ])->withInput();
            }
    
            if ($duplicateExists) {
                return back()->withErrors([
                    'destination_id' => 'This beneficiary already has a split rule.'
                ])->withInput();
            }
    
            $walletId = null;
            $beneficiaryId = $validated['destination_id'];
        }
    
        // Store fixed amounts in kobo and percentages in basis points.
        $valueString = (string) $validated['value'];
    
        if ($validated['rule_type'] === 'fixed') {
            $storedValue = (int) $valueString * 100;
        } else {
            [$whole, $fraction] = array_pad(
                explode('.', $valueString, 2),
                2,
                ''
            );
    
            $storedValue = ((int) $whole * 100)
                + (int) str_pad($fraction, 2, '0');
        }
    
        $splitRule->update([
            'name' => $validated['name'],
            'wallet_id' => $walletId,
            'beneficiary_id' => $beneficiaryId,
            'rule_type' => $validated['rule_type'],
            'value' => $storedValue,
            'priority' => $validated['priority'],
        ]);
    
        return redirect()->route('split-rules.index')
            ->with('success', 'Split rule updated successfully.');
    }
    
    public function toggleStatus(Request $request, $id)
    {
        $splitRule = $request->user()->splitRules()
            ->whereKey($id)
            ->firstOrFail();
    
        $splitRule->update([
            'status' => $splitRule->status === 'active' ? 'inactive' : 'active',
        ]);
    
        return redirect()->route('split-rules.index')
            ->with('success', 'Split rule status updated successfully.');
    }
    
    public function destroy(Request $request, $id)
    {
        $splitRule = $request->user()->splitRules()
            ->whereKey($id)
            ->firstOrFail();
    
        // Preserve rules that are already part of execution history.
        if ($splitRule->splitExecutionItems()->exists()) {
            return redirect()->route('split-rules.index')
                ->with('error', 'This rule has execution history and cannot be deleted. Deactivate it instead.');
        }
    
        $splitRule->delete();
    
        return redirect()->route('split-rules.index')
            ->with('success', 'Split rule deleted successfully.');
    }


    
}