 
<x-app-layout>
<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('split-rules.index') }}" class="text-sm text-indigo-600 hover:underline">
            &larr; Back to Split Rules
        </a>
        <h1 class="text-2xl font-bold text-gray-900 mt-3">Edit Split Rule</h1>
        <p class="text-sm text-gray-600 mt-1">Update the destination, allocation type, amount, or priority.</p>
    </div>

    <div class="bg-white shadow-sm rounded-xl p-6">
        @if ($errors->any())
            <div class="mb-5 rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('split-rules.update', $splitRule->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Rule Name</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name', $splitRule->name) }}"
                    required
                    maxlength="100"
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
            </div>

            <div>
                <label for="destination_type" class="block text-sm font-medium text-gray-700 mb-1">Destination Type</label>
                <select
                    id="destination_type"
                    name="destination_type"
                    required
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="wallet" @selected(old('destination_type', $splitRule->wallet_id ? 'wallet' : 'beneficiary') === 'wallet')>Wallet</option>
                    <option value="beneficiary" @selected(old('destination_type', $splitRule->wallet_id ? 'wallet' : 'beneficiary') === 'beneficiary')>Beneficiary</option>
                </select>
            </div>

            <div>
                <label for="destination_id" class="block text-sm font-medium text-gray-700 mb-1">Select Destination</label>
                <select
                    id="destination_id"
                    name="destination_id"
                    required
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    @foreach ($wallets as $wallet)
                        <option
                            value="{{ $wallet->id }}"
                            data-type="wallet"
                            @selected((string) old('destination_id', $splitRule->wallet_id ?? '') === (string) $wallet->id && old('destination_type', $splitRule->wallet_id ? 'wallet' : 'beneficiary') === 'wallet')
                        >
                            {{ $wallet->name }} (Wallet)
                        </option>
                    @endforeach

                    @foreach ($beneficiaries as $beneficiary)
                        <option
                            value="{{ $beneficiary->id }}"
                            data-type="beneficiary"
                            @selected((string) old('destination_id', $splitRule->beneficiary_id ?? '') === (string) $beneficiary->id && old('destination_type', $splitRule->wallet_id ? 'wallet' : 'beneficiary') === 'beneficiary')
                        >
                            {{ $beneficiary->name }} (Beneficiary)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="rule_type" class="block text-sm font-medium text-gray-700 mb-1">Allocation Type</label>
                <select
                    id="rule_type"
                    name="rule_type"
                    required
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    <option value="fixed" @selected(old('rule_type', $splitRule->rule_type) === 'fixed')>Fixed Amount (₦)</option>
                    <option value="percentage" @selected(old('rule_type', $splitRule->rule_type) === 'percentage')>Percentage (%)</option>
                </select>
            </div>

            <div>
                <label for="value" id="value-label" class="block text-sm font-medium text-gray-700 mb-1">Amount</label>
                <input
                    id="value"
                    name="value"
                    type="number"
                    min="1"
                    step="1"
                    value="{{ old('value', $splitRule->rule_type === 'fixed' ? number_format($splitRule->value / 100, 0, '.', '') : number_format($splitRule->value / 100, 2, '.', '')) }}"
                    required
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                <p id="value-help" class="text-xs text-gray-500 mt-1"></p>
            </div>

            <div>
                <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">Priority</label>
                <select
                    id="priority"
                    name="priority"
                    required
                    class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500"
                >
                    @for ($i = 1; $i <= 10; $i++)
                        <option value="{{ $i }}" @selected((int) old('priority', $splitRule->priority) === $i)>
                            {{ $i }} {{ $i === 1 ? '(Highest)' : ($i === 10 ? '(Lowest)' : '') }}
                        </option>
                    @endfor
                </select>
            </div>

            <div class="flex flex-wrap gap-3 pt-3">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2.5 text-white font-semibold hover:bg-indigo-700">
                    Save Changes
                </button>
                <a href="{{ route('split-rules.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-gray-700 hover:bg-gray-50">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const destinationType = document.getElementById('destination_type');
    const destination = document.getElementById('destination_id');
    const ruleType = document.getElementById('rule_type');
    const valueInput = document.getElementById('value');
    const valueLabel = document.getElementById('value-label');
    const valueHelp = document.getElementById('value-help');

    function filterDestinations() {
        const type = destinationType.value;
        let firstVisible = null;

        Array.from(destination.options).forEach(option => {
            const visible = option.dataset.type === type;
            option.hidden = !visible;
            option.disabled = !visible;

            if (visible && !firstVisible) {
                firstVisible = option;
            }
        });

        if (!destination.selectedOptions.length ||
            destination.selectedOptions[0].dataset.type !== type) {
            destination.value = firstVisible ? firstVisible.value : '';
        }
    }

    function updateValueHelp() {
        if (ruleType.value === 'percentage') {
            valueLabel.textContent = 'Percentage (%)';
            valueInput.min = '0.01';
            valueInput.max = '100';
            valueInput.step = '0.01';
            valueHelp.textContent = 'Enter a percentage from 0.01 to 100.';

            if (Number(valueInput.value) > 100) {
                valueInput.value = '100';
            }
        } else {
            valueLabel.textContent = 'Fixed Amount (₦)';
            valueInput.min = '1';
            valueInput.removeAttribute('max');
            valueInput.step = '1';
            valueHelp.textContent = 'Enter a whole amount in Naira.';
        }
    }

    destinationType.addEventListener('change', filterDestinations);
    ruleType.addEventListener('change', updateValueHelp);

    filterDestinations();
    updateValueHelp();
});
</script>
</x-app-layout>