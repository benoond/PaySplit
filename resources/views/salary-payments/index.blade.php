
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Sandbox Salary Payments
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 text-red-800 p-4 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-yellow-100 border border-yellow-300 text-yellow-900 p-4 rounded">
                <strong>Demo only:</strong>
                Payments entered here are fictional test records.
                No real money is received or transferred.
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">
                    Record a Simulated Salary
                </h3>

                @if (!$salaryAccount)
                    <p class="text-red-600">
                        You need to create a salary account before recording a payment.
                    </p>
                @else
                    <p class="text-sm text-gray-600 mb-4">
                        Salary account:
                        <strong>{{ $salaryAccount->account_name }}</strong>
                    </p>

                    <form method="POST" action="{{ route('salary-payments.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="amount" class="block text-sm font-medium text-gray-700">
                                Salary Amount (₦)
                            </label>

                            <input
                                type="number"
                                name="amount"
                                id="amount"
                                step="0.01"
                                min="0.01"
                                max="100000000"
                                value="{{ old('amount') }}"
                                required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            >

                            @error('amount')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="payment_description" class="block text-sm font-medium text-gray-700">
                                Description (Optional)
                            </label>

                            <input
                                type="text"
                                name="payment_description"
                                id="payment_description"
                                value="{{ old('payment_description') }}"
                                placeholder="e.g. December demo salary"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            >

                            @error('payment_description')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-md"
                        >
                            Record Demo Salary
                        </button>
                    </form>
                @endif
            </div>

            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">
                    Salary Payment History
                </h3>

                @forelse ($payments as $payment)
                    <div class="border-b py-4 flex flex-col sm:flex-row sm:justify-between gap-2">
                        <div>
                            <p class="font-medium">
                                ₦{{ number_format($payment->amount / 100, 2) }}
                            </p>

                            <p class="text-sm text-gray-500">
                                {{ $payment->payment_description }}
                            </p>

                            <p class="text-xs text-gray-500">
                                Reference: {{ $payment->provider_reference }}
                            </p>
                        </div>

                        <div class="text-sm">
                            <span class="text-green-700 font-semibold">
                                {{ ucfirst($payment->status) }}
                            </span>

                            <p class="text-gray-500">
                                {{ $payment->created_at->format('d M Y, h:i A') }}
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">
                        No salary payments recorded yet.
                    </p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
