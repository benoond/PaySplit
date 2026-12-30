
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Audit Logs
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-800">
                        Administrative Activity
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Review administrative actions and their history.
                    </p>
                </div>

                @if($auditLogs->isEmpty())

                    <div class="text-center py-12">
                        <p class="text-gray-600 font-medium">
                            No audit records found.
                        </p>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Administrator
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Action
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Affected User
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Details
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">
                                        Date
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @foreach($auditLogs as $log)
                                    <tr class="hover:bg-gray-50">

                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            {{ $log->actor?->name ?? 'System / Unknown' }}
                                        </td>

                                        <td class="px-4 py-4 text-sm">
                                            <span class="inline-flex px-2 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-medium">
                                                {{ ucwords(str_replace('_', ' ', $log->action)) }}
                                            </span>
                                        </td>

                                        <td class="px-4 py-4 text-sm text-gray-700">
                                            {{ $log->subject?->name ?? 'N/A' }}
                                        </td>

                                        <td class="px-4 py-4 text-sm text-gray-600 min-w-[200px]">
                                            @if(is_array($log->metadata) && count($log->metadata))
                                                @foreach($log->metadata as $key => $value)
                                                    <div>
                                                        <span class="font-medium">
                                                            {{ ucwords(str_replace('_', ' ', $key)) }}:
                                                        </span>

                                                        {{ is_scalar($value) ? $value : json_encode($value) }}
                                                    </div>
                                                @endforeach
                                            @else
                                                N/A
                                            @endif
                                        </td>

                                        <td class="px-4 py-4 text-sm text-gray-600 whitespace-nowrap">
                                            {{ $log->created_at ? \Carbon\Carbon::parse($log->created_at)->format('d M Y, h:i A') : 'N/A' }}
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $auditLogs->links() }}
                    </div>

                @endif

                <div class="mt-6">
                    <a href="{{ route('admin.dashboard') }}"
                       class="inline-flex px-4 py-2 bg-gray-800 text-white rounded-md hover:bg-gray-700">
                        Back to Admin Dashboard
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
