<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Salary Account
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg font-bold mb-4">
                    My Salary Collection Account
                </h3>

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 text-red-700 p-3 mb-4 rounded">
                        {{ session('error') }}
                    </div>
                @endif

                @if($salaryAccount)

                    <p><strong>Account Name:</strong> {{ $salaryAccount->account_name }}</p>
                    <p><strong>Account Number:</strong> {{ $salaryAccount->account_number }}</p>
                    <p><strong>Bank:</strong> {{ $salaryAccount->bank_name }}</p>
                    <p><strong>Currency:</strong> {{ $salaryAccount->currency }}</p>
                    <p><strong>Status:</strong> {{ ucfirst($salaryAccount->status) }}</p>
                    <p><strong>Expected Salary Day:</strong> {{ $salaryAccount->expected_salary_day }}</p>

                    <p class="text-sm text-gray-500 mt-4">
                        This is a fictional sandbox account. It cannot receive real payments.
                    </p>

                @else

                    <p class="text-gray-600 mb-5">
                        You do not have a salary collection account yet.
                    </p>

                    <form method="POST" action="{{ route('salary-account.store') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="expected_salary_day" class="block font-medium mb-2">
                                Expected Salary Day
                            </label>

                            <input
                                type="number"
                                name="expected_salary_day"
                                id="expected_salary_day"
                                min="1"
                                max="31"
                                required
                                class="border-gray-300 rounded-md shadow-sm w-full"
                                value="{{ old('expected_salary_day') }}"
                                placeholder="Example: 25"
                            >

                            @error('expected_salary_day')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="bg-indigo-600 text-white px-5 py-2 rounded-md hover:bg-indigo-700">
                            Create Demo Salary Account
                        </button>
                    </form>

                @endif

            </div>
        </div>
    </div>
</x-app-layout>