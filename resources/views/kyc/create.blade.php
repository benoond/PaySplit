<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Identity Verification (KYC)
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg font-semibold mb-2">
                    Verify your identity
                </h3>

                <p class="text-sm text-gray-600 mb-6">
                    This is a sandbox demonstration. Use fictional demo
                    references only. Do not enter your real NIN or BVN.
                </p>

                @if (session('success'))
                    <div class="mb-4 rounded bg-green-100 p-3 text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($kyc)
                    <div class="mb-6 rounded border p-4">
                        <p class="font-medium">Current KYC status</p>
                        <p class="mt-1 text-blue-700">
                            {{ ucwords(str_replace('_', ' ', $kyc->status)) }}
                        </p>
                    </div>
                @endif

                <form method="POST" action="{{ route('kyc.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="identity_type"
                            class="block text-sm font-medium text-gray-700">
                            Identity type
                        </label>

                        <select name="identity_type" id="identity_type"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                                required>
                            <option value="">Select identity type</option>
                            <option value="nin">NIN</option>
                            <option value="bvn">BVN</option>
                        </select>
                        @error('identity_type')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-6">
                        <label for="identity_reference"
                            class="block text-sm font-medium text-gray-700">
                            Demo identity reference
                        </label>

                        <input type="text"
                            name="identity_reference"
                            id="identity_reference"
                            value="{{ old('identity_reference') }}"
                            placeholder="DEMO-NIN-12345"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm"
                            required>

                        @error('identity_reference')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            style="background-color: #4f46e5; color: white; padding: 12px 24px; border-radius: 6px; display: inline-block; cursor: pointer;">
                        Submit KYC
                    </button>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>