
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manual Salary Split
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800">
                        Run Now
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Preview how your available salary balance will be allocated
                        before confirming a manual split.
                    </p>
                </div>

                @if(session('success'))
                    <div class="mb-5 rounded-md bg-green-100 text-green-800 p-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-5 rounded-md bg-red-100 text-red-800 p-4">
                        {{ session('error') }}
                    </div>
                @endif

                @if($error)
                    <div class="rounded-md bg-yellow-50 border border-yellow-200 text-yellow-800 p-4">
                        {{ $error }}
                    </div>

                    <div class="mt-5">
                        <a href="{{ route('salary-payments.index') }}"
                           class="inline-flex px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                            View Salary Payments
                        </a>
                    </div>

                @elseif($preview)

                    @php
                        $allocation = $preview['allocation'];
                    @endphp

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

                        <div class="bg-blue-50 rounded-lg p-5">
                            <p class="text-sm text-blue-700">
                                Available Salary Balance
                            </p>

                            <p class="text-2xl font-bold text-blue-900 mt-2">
                                ₦{{ number_format($preview['salary_balance'] / 100, 2) }}
                            </p>
                        </div>

                        <div class="bg-green-50 rounded-lg p-5">
                            <p class="text-sm text-green-700">
                                Planned Allocation
                            </p>

                            <p class="text-2xl font-bold text-green-900 mt-2">
                                ₦{{ number_format($allocation['allocated_amount'] / 100, 2) }}
                            </p>
                        </div>

                        <div class="bg-gray-100 rounded-lg p-5">
                            <p class="text-sm text-gray-600">
                                Remaining Balance
                            </p>

                            <p class="text-2xl font-bold text-gray-900 mt-2">
                                ₦{{ number_format($allocation['remaining_amount'] / 100, 2) }}
                            </p>
                        </div>

                    </div>

                    <div class="mb-5">
                        <h4 class="font-semibold text-gray-800 text-lg">
                            Allocation Preview
                        </h4>

                        <p class="text-sm text-gray-500 mt-1">
                            Rules are processed according to their priority.
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Priority
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Split Rule
                                    </th>

                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">
                                        Requested
                                    </th>

                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">
                                        Available
                                    </th>

                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">
                                        Allocation
                                    </th>

                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">
                                        Status
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @foreach($allocation['items'] as $item)

                                    @php
                                        $rule = \App\Models\SplitRule::with(['wallet', 'beneficiary'])
                                            ->find($item['split_rule_id']);

                                        $destination = $rule?->wallet?->name
                                            ?? $rule?->beneficiary?->name
                                            ?? 'Unavailable destination';
                                    @endphp

                                    <tr>
                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            {{ $item['priority'] }}
                                        </td>

                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            <div class="font-medium">
                                                {{ $destination }}
                                            </div>

                                            <div class="text-xs text-gray-500">
                                                {{ ucfirst($item['rule_type']) }} rule
                                            </div>
                                        </td>

                                        <td class="px-4 py-4 text-sm text-right whitespace-nowrap">
                                            ₦{{ number_format($item['requested_amount'] / 100, 2) }}
                                        </td>

                                        <td class="px-4 py-4 text-sm text-right whitespace-nowrap">
                                            ₦{{ number_format($item['available_amount'] / 100, 2) }}
                                        </td>

                                        <td class="px-4 py-4 text-sm font-semibold text-right whitespace-nowrap">
                                            ₦{{ number_format($item['allocated_amount'] / 100, 2) }}
                                        </td>

                                        <td class="px-4 py-4 text-center">
                                            @if($item['status'] === 'allocated')
                                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                                    Allocated
                                                </span>
                                            @else
                                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                                    Skipped
                                                </span>

                                                @if($item['reason'])
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        {{ $item['reason'] }}
                                                    </p>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    @if($allocation['allocated_amount'] > 0)

                        <div class="mt-8 border-t pt-6">

                            <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4 mb-5">
                                <p class="text-sm text-yellow-800">
                                    <strong>Important:</strong>
                                    Confirming this action will record the displayed allocations
                                    in your simulated PaySplit ledger. Previously allocated
                                    funds cannot be allocated again.
                                </p>
                            </div>

                            <form method="POST"
                                  action="{{ route('manual-splits.store') }}"
                                  onsubmit="return confirm('Are you sure you want to execute this manual split?');">

                                @csrf

                                <button type="submit"
                                        class="inline-flex items-center px-6 py-3 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700">
                                    Run Now
                                </button>

                                <a href="{{ route('split-executions.index') }}"
                                   class="inline-flex items-center px-6 py-3 ml-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                                    View Split History
                                </a>

                            </form>

                        </div>

                    @else

                        <div class="mt-6 bg-gray-50 rounded-md p-4 text-gray-600">
                            There are no eligible allocations to execute.
                        </div>

                    @endif

                @endif

            </div>

        </div>
    </div>
</x-app-layout>
