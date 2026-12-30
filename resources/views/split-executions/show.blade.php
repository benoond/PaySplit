
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Split Execution Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <div>
                <a href="{{ route('split-executions.index') }}"
                   class="text-indigo-600 hover:text-indigo-800">
                    ← Back to Split History
                </a>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-5">
                    Execution Summary
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <p class="text-sm text-gray-500">Execution Reference</p>
                        <p class="font-medium break-all">
                            {{ $execution->execution_reference }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Status</p>
                        <p class="font-semibold">
                            {{ ucfirst(str_replace('_', ' ', $execution->status)) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Original Salary</p>
                        <p class="font-semibold">
                            ₦{{ number_format($execution->original_amount / 100, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Allocated Amount</p>
                        <p class="font-semibold text-green-700">
                            ₦{{ number_format($execution->allocated_amount / 100, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Remaining Amount</p>
                        <p class="font-semibold">
                            ₦{{ number_format($execution->remaining_amount / 100, 2) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Execution Type</p>
                        <p class="font-medium">
                            {{ ucfirst($execution->execution_type) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Execution Date</p>
                        <p class="font-medium">
                            {{ $execution->created_at->format('d M Y, h:i A') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Salary Payment Reference</p>
                        <p class="font-medium break-all">
                            {{ $execution->salaryPayment?->provider_reference ?? 'N/A' }}
                        </p>
                    </div>

                </div>
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-5">
                    Individual Allocations
                </h3>

                @forelse ($execution->items as $item)

                    <div class="border rounded-lg p-4 mb-4">

                        <div class="flex flex-col md:flex-row md:justify-between gap-2">

                            <div>
                                <p class="font-semibold">
                                    {{ $item->splitRule?->name ?? 'Split Rule' }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Priority: {{ $item->priority }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Destination:

                                    @if ($item->splitRule?->wallet)
                                        Wallet: {{ $item->splitRule->wallet->name }}
                                    @elseif ($item->splitRule?->beneficiary)
                                        Beneficiary: {{ $item->splitRule->beneficiary->name }}
                                    @else
                                        Unknown destination
                                    @endif
                                </p>
                            </div>

                            <div>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    {{ $item->status === 'allocated' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">

                            <div>
                                <p class="text-sm text-gray-500">Requested</p>
                                <p class="font-semibold">
                                    ₦{{ number_format($item->requested_amount / 100, 2) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Available</p>
                                <p class="font-semibold">
                                    ₦{{ number_format($item->available_amount / 100, 2) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Allocated</p>
                                <p class="font-semibold text-green-700">
                                    ₦{{ number_format($item->allocated_amount / 100, 2) }}
                                </p>
                            </div>

                        </div>

                        @if ($item->reason)
                            <p class="text-sm text-red-600 mt-3">
                                Reason: {{ $item->reason }}
                            </p>
                        @endif

                    </div>

                @empty

                    <p class="text-gray-500">
                        No allocation items found for this execution.
                    </p>

                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>
