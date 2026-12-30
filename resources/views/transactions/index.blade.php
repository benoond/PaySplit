
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Transaction History
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            All Transactions
                        </h3>
                        <p class="text-sm text-gray-500">
                            View your salary credits and split allocations.
                        </p>
                    </div>

                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center justify-center px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700 text-sm">
                        Back to Dashboard
                    </a>
                </div>

                @if($transactions->isEmpty())

                    <div class="text-center py-12">
                        <p class="text-gray-600 font-medium">
                            No transactions found.
                        </p>
                        <p class="text-sm text-gray-500 mt-2">
                            Your salary credits and allocations will appear here.
                        </p>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Reference
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Type
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Description
                                    </th>

                                    <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase">
                                        Amount
                                    </th>

                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase">
                                        Status
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Date
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @foreach($transactions as $transaction)
                                    <tr class="hover:bg-gray-50">

                                        <td class="px-4 py-4 text-sm text-gray-700 whitespace-nowrap">
                                            {{ $transaction->transaction_reference }}
                                        </td>

                                        <td class="px-4 py-4 text-sm text-gray-700 whitespace-nowrap">
                                            {{ ucwords(str_replace('_', ' ', $transaction->type)) }}
                                        </td>

                                        <td class="px-4 py-4 text-sm text-gray-600 min-w-[180px]">
                                            {{ $transaction->description ?? 'N/A' }}
                                        </td>

                                        <td class="px-4 py-4 text-sm text-gray-800 font-semibold text-right whitespace-nowrap">
                                            {{ $transaction->currency }}
                                            {{ number_format($transaction->amount / 100, 2) }}
                                        </td>

                                        <td class="px-4 py-4 text-center whitespace-nowrap">
                                            @if($transaction->status === 'completed')
                                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                                    Completed
                                                </span>
                                            @elseif($transaction->status === 'pending')
                                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                                    Pending
                                                </span>
                                            @elseif($transaction->status === 'failed')
                                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">
                                                    Failed
                                                </span>
                                            @else
                                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">
                                                    {{ ucfirst($transaction->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-4 py-4 text-sm text-gray-600 whitespace-nowrap">
                                            {{ $transaction->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $transactions->links() }}
                    </div>

                @endif

            </div>
        </div>
    </div>
</x-app-layout>
