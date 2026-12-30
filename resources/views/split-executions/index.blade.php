
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Split History
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-5">
                    Salary Split Executions
                </h3>

                @forelse ($executions as $execution)

                    <div class="border rounded-lg p-5 mb-4">

                        <div class="flex flex-col md:flex-row md:justify-between gap-3">

                            <div>
                                <p class="font-semibold text-lg">
                                    ₦{{ number_format($execution->original_amount / 100, 2) }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    Reference:
                                    {{ $execution->execution_reference }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    {{ $execution->created_at->format('d M Y, h:i A') }}
                                </p>
                            </div>

                            <div>
                                <span class="px-3 py-1 rounded-full text-sm font-semibold
                                    {{ $execution->status === 'successful' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $execution->status === 'partially_completed' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $execution->status === 'failed' ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ ucfirst(str_replace('_', ' ', $execution->status)) }}
                                </span>
                            </div>

                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-5">

                            <div class="bg-gray-50 p-3 rounded">
                                <p class="text-sm text-gray-500">Allocated</p>
                                <p class="font-semibold text-green-700">
                                    ₦{{ number_format($execution->allocated_amount / 100, 2) }}
                                </p>
                            </div>

                            <div class="bg-gray-50 p-3 rounded">
                                <p class="text-sm text-gray-500">Remaining</p>
                                <p class="font-semibold">
                                    ₦{{ number_format($execution->remaining_amount / 100, 2) }}
                                </p>
                            </div>

                            <div class="bg-gray-50 p-3 rounded">
                                <p class="text-sm text-gray-500">Execution Type</p>
                                <p class="font-semibold">
                                    {{ ucfirst($execution->execution_type) }}
                                </p>
                            </div>

                        </div>

                        <div class="mt-5">
                            <a href="{{ route('split-executions.show', $execution->id) }}"
                               class="text-indigo-600 hover:text-indigo-800 font-medium">
                                View Allocation Details →
                            </a>
                        </div>

                    </div>

                @empty

                    <p class="text-gray-500">
                        No split executions have been recorded yet.
                    </p>

                @endforelse

                <div class="mt-6">
                    {{ $executions->links() }}
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
