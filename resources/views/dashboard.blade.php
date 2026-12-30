
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            PaySplit Dashboard
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome Section -->
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-800">
                    Welcome, {{ $user->name }}!
                </h1>

                <p class="text-gray-500 mt-1">
                    Manage your salary, wallets and automatic salary splits.
                </p>
            </div>

            <!-- Account Overview -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Wallets</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $wallets }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Total wallets created
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Beneficiaries</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $beneficiaries }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Saved beneficiaries
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Split Rules</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $splitRules }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        Configured salary rules
                    </p>
                </div>

                <div class="bg-white rounded-xl shadow-sm p-6">
                    <p class="text-sm text-gray-500">Account Status</p>
                    <h3 class="text-xl font-bold text-gray-800 mt-3">
                        {{ ucfirst($user->account_status ?? 'active') }}
                    </h3>
                    <p class="text-xs text-gray-400 mt-2">
                        PaySplit account
                    </p>
                </div>

            </div>

            <!-- Salary Account -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8">

                <div class="flex justify-between items-center mb-5">
                    <h3 class="text-lg font-bold text-gray-800">
                        Salary Collection Account
                    </h3>

                    <span class="text-xs px-3 py-1 rounded-full bg-blue-100 text-blue-700">
                        {{ $salaryAccount ? ucfirst($salaryAccount->status) : 'Not created' }}
                    </span>
                </div>

                @if($salaryAccount)

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        <div>
                            <p class="text-sm text-gray-500">Account Name</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $salaryAccount->account_name ?? 'Pending' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Bank</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $salaryAccount->bank_name ?? 'Pending' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Currency</p>
                            <p class="font-semibold text-gray-800 mt-1">
                                {{ $salaryAccount->currency }}
                            </p>
                        </div>

                    </div>

                @else

                    <p class="text-gray-500">
                        You have not created a salary collection account yet.
                    </p>

                @endif

            </div>

            <!-- Main Dashboard Sections -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

                <!-- Wallet Overview -->
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold text-gray-800 mb-4">
                        My Wallets
                    </h3>

                    @forelse($user->wallets as $wallet)

                        <div class="border-b py-3 last:border-0">
                            <div class="flex justify-between">
                                <span class="font-medium text-gray-700">
                                    {{ $wallet->name }}
                                </span>

                                <span class="text-sm text-gray-500">
                                    {{ ucfirst($wallet->status) }}
                                </span>
                            </div>

                            <p class="text-xs text-gray-400 mt-1">
                                {{ $wallet->category }}
                            </p>
                        </div>

                    @empty

                        <p class="text-sm text-gray-500">
                            You have not created any wallets yet.
                        </p>

                    @endforelse

                </div>

                <!-- Split Rules Overview -->
                <div class="bg-white rounded-xl shadow-sm p-6">

                    <h3 class="text-lg font-bold text-gray-800 mb-4">
                        My Split Rules
                    </h3>

                    @forelse($user->splitRules as $rule)

                        <div class="border-b py-3 last:border-0">

                            <div class="flex justify-between">
                                <span class="font-medium text-gray-700">
                                    {{ $rule->name }}
                                </span>

                                <span class="text-sm text-gray-500">
                                    Priority {{ $rule->priority }}
                                </span>
                            </div>

                            <p class="text-xs text-gray-400 mt-1">
                                {{ ucfirst($rule->rule_type) }}:
                                @if($rule->rule_type === 'percentage')
                                    {{ number_format($rule->value / 100, 2) }}%
                                @else
                                    ₦{{ number_format($rule->value / 100, 2) }}
                                @endif
                            </p>

                        </div>

                    @empty

                        <p class="text-sm text-gray-500">
                            You have not configured any split rules yet.
                        </p>

                    @endforelse

                </div>

            </div>

            <!-- Recent Transactions -->
            <div class="bg-white rounded-xl shadow-sm p-6">

                <h3 class="text-lg font-bold text-gray-800 mb-5">
                    Recent Transactions
                </h3>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="text-gray-500 border-b">
                            <tr>
                                <th class="py-3">Reference</th>
                                <th class="py-3">Type</th>
                                <th class="py-3">Amount</th>
                                <th class="py-3">Status</th>
                                <th class="py-3">Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($recentTransactions as $transaction)

                                <tr class="border-b last:border-0">

                                    <td class="py-4 font-medium text-gray-700">
                                        {{ $transaction->transaction_reference }}
                                    </td>

                                    <td class="py-4">
                                        {{ ucfirst(str_replace('_', ' ', $transaction->type)) }}
                                    </td>

                                    <td class="py-4">
                                        ₦{{ number_format($transaction->amount / 100, 2) }}
                                    </td>

                                    <td class="py-4">
                                        {{ ucfirst($transaction->status) }}
                                    </td>

                                    <td class="py-4 text-gray-500">
                                        {{ $transaction->created_at->format('d M Y') }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="py-6 text-center text-gray-500">
                                        No transactions available yet.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>

</x-app-layout>
