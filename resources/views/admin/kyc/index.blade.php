<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            KYC Submissions
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm rounded-lg p-6">

                <h3 class="text-lg font-semibold mb-5">
                    Identity Verification Records
                </h3>

                @if ($kycRecords->isEmpty())
                    <p class="text-gray-500">
                        No KYC submissions found.
                    </p>
                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        User
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Identity Type
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Status
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Submitted
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200">

                                @foreach ($kycRecords as $record)
                                    <tr>
                                        <td class="px-4 py-4 text-sm">
                                            {{ $record->user?->name ?? 'Unknown User' }}
                                            <br>
                                            <span class="text-gray-500">
                                                {{ $record->user?->email }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-4 text-sm uppercase">
                                            {{ $record->identity_type }}
                                        </td>

                                        <td class="px-4 py-4 text-sm">
                                            {{ ucwords(str_replace('_', ' ', $record->status)) }}
                                        </td>

                                        <td class="px-4 py-4 text-sm">
                                            {{ $record->submitted_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-4 text-sm">
                                            <a href="{{ route('admin.kyc.show', $record->id) }}"
                                            class="inline-block rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">
                                                Review
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    <div class="mt-5">
                        {{ $kycRecords->links() }}
                    </div>

                @endif

            </div>

        </div>
    </div>

</x-app-layout>