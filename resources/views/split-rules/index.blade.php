```blade
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Salary Split Rules
            </h2>

            <a href="{{ route('dashboard') }}"
               class="text-indigo-600 hover:text-indigo-800 font-medium">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            {{-- General Error Message --}}
            @if(session('error'))
                <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg mb-6">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <p class="font-semibold mb-2">
                        Please correct the following:
                    </p>

                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Page Introduction --}}
            <div class="mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    Manage Your Salary Allocation
                </h3>

                <p class="text-gray-600 mt-2">
                    Create rules to determine how your salary should be
                    distributed between your wallets and beneficiaries.
                </p>
            </div>

            {{-- Create Split Rule Form --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-5 sm:p-7 mb-8">

                <div class="border-b border-gray-200 pb-4 mb-6">
                    <h3 class="text-lg font-bold text-gray-800">
                        Create New Split Rule
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Complete the fields below to create a salary allocation rule.
                    </p>
                </div>

                <form method="POST" action="{{ route('split-rules.store') }}">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- Rule Name --}}
                        <div>
                            <label for="name"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Rule Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                required
                                maxlength="100"
                                placeholder="Example: Monthly House Rent"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            @error('name')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Destination Type --}}
                        <div>
                            <label for="destination_type"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Destination Type
                            </label>

                            <select
                                name="destination_type"
                                id="destination_type"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Select destination type</option>

                                <option value="wallet"
                                    @selected(old('destination_type') === 'wallet')>
                                    Wallet
                                </option>

                                <option value="beneficiary"
                                    @selected(old('destination_type') === 'beneficiary')>
                                    Beneficiary
                                </option>
                            </select>

                            @error('destination_type')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Destination --}}
                        <div>
                            <label for="destination_id"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Select Destination
                            </label>

                            <select
                                name="destination_id"
                                id="destination_id"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Select a destination</option>

                                @foreach($wallets as $wallet)
                                    <option
                                        value="{{ $wallet->id }}"
                                        data-type="wallet"
                                        @selected(old('destination_id') == $wallet->id && old('destination_type') === 'wallet')
                                    >
                                        Wallet: {{ $wallet->name }}
                                    </option>
                                @endforeach

                                @foreach($beneficiaries as $beneficiary)
                                    <option
                                        value="{{ $beneficiary->id }}"
                                        data-type="beneficiary"
                                        @selected(old('destination_id') == $beneficiary->id && old('destination_type') === 'beneficiary')
                                    >
                                        Beneficiary: {{ $beneficiary->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('destination_id')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror

                            @if($wallets->isEmpty() && $beneficiaries->isEmpty())
                                <p class="text-amber-700 text-sm mt-2">
                                    You need to create a wallet or beneficiary before adding a split rule.
                                </p>
                            @endif
                        </div>

                        {{-- Rule Type --}}
                        <div>
                            <label for="rule_type"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Allocation Type
                            </label>

                            <select
                                name="rule_type"
                                id="rule_type"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                <option value="">Select allocation type</option>

                                <option value="fixed"
                                    @selected(old('rule_type') === 'fixed')>
                                    Fixed Amount (₦)
                                </option>

                                <option value="percentage"
                                    @selected(old('rule_type') === 'percentage')>
                                    Percentage (%)
                                </option>
                            </select>

                            @error('rule_type')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Value --}}
                        <div>
                            <label for="value"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Amount or Percentage
                            </label>

                            <input
                                type="number"
                                name="value"
                                id="value"
                                value="{{ old('value') }}"
                                min="1"
                                step="0.01"
                                required
                                placeholder="Example: 20000 or 10"
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >

                            <p id="value_help" class="text-xs text-gray-500 mt-2">
                                Enter the amount in Naira or a percentage.
                            </p>

                            @error('value')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Priority --}}
                        <div>
                            <label for="priority"
                                   class="block text-sm font-semibold text-gray-700 mb-2">
                                Processing Priority
                            </label>

                            <select
                                name="priority"
                                id="priority"
                                required
                                class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                            >
                                @for($i = 1; $i <= 10; $i++)
                                    <option value="{{ $i }}"
                                        @selected(old('priority', 1) == $i)>
                                        Priority {{ $i }}
                                        @if($i === 1)
                                            (Highest)
                                        @elseif($i === 10)
                                            (Lowest)
                                        @endif
                                    </option>
                                @endfor
                            </select>

                            @error('priority')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    {{-- Priority Explanation --}}
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-6">
                        <p class="text-sm text-blue-800">
                            <strong>Priority explanation:</strong>
                            Rules with priority 1 are processed first.
                            Rules with the same priority are processed in creation order.
                        </p>
                    </div>

                    {{-- Submit --}}
                    <div class="mt-6 flex flex-wrap gap-3">

                        <button
                            type="submit"
                            @disabled($wallets->isEmpty() && $beneficiaries->isEmpty())
                            class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 disabled:bg-gray-400 text-white font-semibold px-6 py-3 rounded-lg transition"
                        >
                            Save Split Rule
                        </button>

                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center justify-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold px-6 py-3 rounded-lg transition">
                            Cancel
                        </a>

                    </div>

                </form>

            </div>

            {{-- Existing Split Rules --}}
            <div class="bg-white shadow-sm rounded-xl border border-gray-200 p-5 sm:p-7">

                <div class="flex flex-wrap justify-between items-center gap-3 border-b border-gray-200 pb-4 mb-6">

                    <div>
                        <h3 class="text-lg font-bold text-gray-800">
                            My Split Rules
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Your saved salary allocation instructions.
                        </p>
                    </div>

                    <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-semibold">
                        {{ $splitRules->count() }} Rules
                    </span>

                </div>

                @forelse($splitRules as $rule)

                    <div class="border border-gray-200 rounded-xl p-4 sm:p-5 mb-4 hover:border-indigo-300 transition">

                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3">

                            <div class="min-w-0">

                                <h4 class="font-bold text-gray-800 text-lg break-words">
                                    {{ $rule->name }}
                                </h4>

                                <p class="text-sm text-gray-500 mt-1">
                                    Destination:
                                    <strong>
                                        {{ $rule->wallet?->name ?? $rule->beneficiary?->name ?? 'Unavailable' }}
                                    </strong>
                                </p>

                                <p class="text-sm text-gray-500 mt-1">
                                    Destination Type:
                                    {{ $rule->wallet ? 'Wallet' : 'Beneficiary' }}
                                </p>

                            </div>

                            <span class="px-3 py-1 rounded-full text-xs font-semibold self-start
                                {{ $rule->status === 'active'
                                    ? 'bg-green-100 text-green-800'
                                    : 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($rule->status) }}
                            </span>

                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-5 pt-4 border-t border-gray-100">

                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">
                                    Allocation Type
                                </p>

                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ ucfirst($rule->rule_type) }}
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">
                                    Allocation Value
                                </p>

                                <p class="font-semibold text-gray-800 mt-1">
                                    @if($rule->rule_type === 'fixed')
                                        ₦{{ number_format($rule->value / 100, 2) }}
                                    @else
                                        {{ number_format($rule->value / 100, 2) }}%
                                    @endif
                                </p>
                            </div>

                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wide">
                                    Priority
                                </p>

                                <p class="font-semibold text-gray-800 mt-1">
                                    {{ $rule->priority }}
                                </p>
                            </div>

                        </div>
                        <div class="flex flex-wrap items-center gap-2 mt-5 pt-4 border-t border-gray-200">

                            {{-- Edit --}}
                            <a href="{{ route('split-rules.edit', $rule->id) }}"
                            class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                                Edit
                            </a>

                            {{-- Activate / Deactivate --}}
                            <form method="POST" action="{{ route('split-rules.status', $rule->id) }}">
                                @csrf
                                @method('PATCH')

                                @if ($rule->status === 'active')
                                    <button type="submit"
                                        class="inline-flex items-center rounded-lg bg-yellow-100 px-4 py-2 text-sm font-semibold text-yellow-800 hover:bg-yellow-200">
                                        Deactivate
                                    </button>
                                @else
                                    <button type="submit"
                                        class="inline-flex items-center rounded-lg bg-green-100 px-4 py-2 text-sm font-semibold text-green-800 hover:bg-green-200">
                                        Activate
                                    </button>
                                @endif
                            </form>

                            {{-- Delete --}}
                            <form method="POST"
                                action="{{ route('split-rules.destroy', $rule->id) }}"
                                onsubmit="return confirm('Are you sure you want to delete this split rule?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="inline-flex items-center rounded-lg bg-red-100 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-200">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </div>

                @empty

                    <div class="text-center py-12">

                        <div class="text-4xl mb-3">📋</div>

                        <h4 class="font-semibold text-gray-700">
                            No Split Rules Yet
                        </h4>

                        <p class="text-gray-500 text-sm mt-2">
                            Create your first split rule using the form above.
                        </p>

                    </div>

                @endforelse

            </div>

            
        </div>
    </div>

    {{-- Destination and Value Field Behaviour --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const typeSelect = document.getElementById('destination_type');
            const destinationSelect = document.getElementById('destination_id');
            const ruleTypeSelect = document.getElementById('rule_type');
            const valueInput = document.getElementById('value');
            const valueHelp = document.getElementById('value_help');

            function filterDestinations() {

                const selectedType = typeSelect.value;
                const previousValue = destinationSelect.value;

                Array.from(destinationSelect.options).forEach(option => {

                    if (!option.value) {
                        option.hidden = false;
                        return;
                    }

                    option.hidden = option.dataset.type !== selectedType;

                });

                const selectedOption = destinationSelect.selectedOptions[0];

                if (
                    selectedOption &&
                    selectedOption.value &&
                    selectedOption.dataset.type !== selectedType
                ) {
                    destinationSelect.value = '';
                }
            }

            function updateValueHelp() {

                if (ruleTypeSelect.value === 'fixed') {

                    valueInput.placeholder = 'Example: 20000';
                    valueInput.step = '1';
                    valueHelp.textContent =
                        'Enter a whole amount in Naira. Example: 20000 for ₦20,000.';

                } else if (ruleTypeSelect.value === 'percentage') {

                    valueInput.placeholder = 'Example: 10';
                    valueInput.step = '0.01';
                    valueInput.max = '100';
                    valueHelp.textContent =
                        'Enter a percentage between 1 and 100. Example: 10 for 10%.';

                } else {

                    valueInput.placeholder = 'Enter amount or percentage';
                    valueHelp.textContent =
                        'Select an allocation type to see the required format.';

                }
            }

            typeSelect.addEventListener('change', filterDestinations);
            ruleTypeSelect.addEventListener('change', updateValueHelp);

            filterDestinations();
            updateValueHelp();

        });
    </script>

</x-app-layout>
```