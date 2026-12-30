<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Beneficiaries
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg font-bold mb-5">
                    Add Demo Beneficiary
                </h3>

                <form method="POST" action="{{ route('beneficiaries.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Beneficiary Label
                        </label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            maxlength="100"
                            class="w-full border-gray-300 rounded-md"
                            placeholder="Example: Monthly Family Support"
                        >

                        @error('name')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Demo Bank Name
                        </label>

                        <input
                            type="text"
                            name="bank_name"
                            value="{{ old('bank_name') }}"
                            required
                            maxlength="100"
                            class="w-full border-gray-300 rounded-md"
                            placeholder="Example: PaySplit Demo Bank"
                        >

                        @error('bank_name')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Demo Account Number
                        </label>

                        <input
                            type="text"
                            name="account_number"
                            value="{{ old('account_number') }}"
                            required
                            maxlength="10"
                            minlength="10"
                            pattern="[0-9]{10}"
                            inputmode="numeric"
                            class="w-full border-gray-300 rounded-md"
                            placeholder="Enter 10-digit demo number"
                        >

                        @error('account_number')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Demo Account Name
                        </label>

                        <input
                            type="text"
                            name="account_name"
                            value="{{ old('account_name') }}"
                            required
                            maxlength="100"
                            class="w-full border-gray-300 rounded-md"
                            placeholder="Example: Demo Recipient"
                        >

                        @error('account_name')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Narration (Optional)
                        </label>

                        <input
                            type="text"
                            name="narration"
                            value="{{ old('narration') }}"
                            maxlength="255"
                            class="w-full border-gray-300 rounded-md"
                            placeholder="Example: Monthly support"
                        >
                    </div>

                    <button type="submit"
                        class="bg-indigo-600 text-white px-5 py-2 rounded-md hover:bg-indigo-700">
                        Add Beneficiary
                    </button>
                </form>

                <p class="text-sm text-gray-500 mt-4">
                    Sandbox demonstration only. No real bank account details or transfers are used.
                </p>

            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg mt-6">

                <h3 class="text-lg font-bold mb-5">
                    Saved Beneficiaries
                </h3>

                @forelse($beneficiaries as $beneficiary)

                    <div class="border rounded-lg p-4 mb-4">
                        <h4 class="font-bold text-lg">
                            {{ $beneficiary->name }}
                        </h4>

                        <p>Account Name: {{ $beneficiary->account_name }}</p>
                        <p>Account Number: {{ $beneficiary->account_number }}</p>
                        <p>Bank: {{ $beneficiary->bank_name }}</p>
                        <p>Status: {{ ucfirst($beneficiary->status) }}</p>
                    </div>

                @empty

                    <p class="text-gray-500">
                        You have not added any beneficiaries yet.
                    </p>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>