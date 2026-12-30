<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Wallets
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-lg font-bold mb-5">
                    Create a New Wallet
                </h3>

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('wallets.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Wallet Name</label>

                        <input
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            maxlength="100"
                            class="w-full border-gray-300 rounded-md"
                            placeholder="Example: House Rent"
                        >

                        @error('name')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Category</label>

                        <select name="category" required
                            class="w-full border-gray-300 rounded-md">

                            <option value="">Select category</option>
                            <option value="savings">Savings</option>
                            <option value="rent">Rent</option>
                            <option value="education">Education</option>
                            <option value="bills">Bills</option>
                            <option value="emergency">Emergency</option>
                            <option value="other">Other</option>

                        </select>

                        @error('category')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Target Amount (₦) - Optional
                        </label>

                        <input
                            type="number"
                            name="target_amount"
                            min="1"
                            step="1"
                            value="{{ old('target_amount') }}"
                            class="w-full border-gray-300 rounded-md"
                            placeholder="Example: 50000"
                        >

                        @error('target_amount')
                            <p class="text-red-600 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Description</label>

                        <textarea
                            name="description"
                            rows="3"
                            maxlength="500"
                            class="w-full border-gray-300 rounded-md"
                            placeholder="What is this wallet for?"
                        >{{ old('description') }}</textarea>
                    </div>

                    <button type="submit"
                        class="bg-indigo-600 text-white px-5 py-2 rounded-md hover:bg-indigo-700">
                        Create Wallet
                    </button>

                </form>

            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg mt-6">

                <h3 class="text-lg font-bold mb-5">My Wallets</h3>

                @forelse($wallets as $wallet)

                    <div class="border rounded-lg p-4 mb-4">

                        <h4 class="font-bold text-lg">
                            {{ $wallet->name }}
                        </h4>

                        <p>Category: {{ ucfirst($wallet->category) }}</p>

                        <p>
                            Target:
                            @if($wallet->target_amount !== null)
                                ₦{{ number_format(intdiv($wallet->target_amount, 100)) }}
                            @else
                                Not set
                            @endif
                        </p>

                        <p>Status: {{ ucfirst($wallet->status) }}</p>

                        <p class="text-gray-600 text-sm mt-2">
                            {{ $wallet->description }}
                        </p>

                    </div>

                @empty

                    <p class="text-gray-500">
                        You have not created any wallets yet.
                    </p>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>