
<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-900">
            Complete Your Profile
        </h2>

        <p class="mt-2 text-sm text-gray-600">
            Please provide your contact information to continue using PaySplit.
        </p>
    </div>

    <form method="POST" action="{{ route('profile.setup.update') }}">
        @csrf

        <!-- Phone Number -->
        <div>
            <x-input-label for="phone" value="Phone Number" />

            <x-text-input
                id="phone"
                name="phone"
                type="tel"
                class="mt-1 block w-full"
                :value="old('phone')"
                required
                autofocus
                placeholder="+2348012345678"
            />

            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
        </div>

        <!-- Country -->
        <div class="mt-4">
            <x-input-label for="country" value="Country" />

            <select
                id="country"
                name="country"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                required
            >
                <option value="">Select your country</option>

                <option value="Nigeria" @selected(old('country') == 'Nigeria')>
                    Nigeria
                </option>

                <option value="Ghana" @selected(old('country') == 'Ghana')>
                    Ghana
                </option>

                <option value="United Kingdom" @selected(old('country') == 'United Kingdom')>
                    United Kingdom
                </option>

                <option value="United States" @selected(old('country') == 'United States')>
                    United States
                </option>

                <option value="Other" @selected(old('country') == 'Other')>
                    Other
                </option>
            </select>

            <x-input-error :messages="$errors->get('country')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button class="w-full justify-center">
                Save and Continue
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
