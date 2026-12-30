<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            PaySplit Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    Welcome, Administrator
                </h3>

                <p class="text-gray-500">
                    Manage users and review KYC submissions.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Total Users</p>
                    <h3 class="text-3xl font-bold mt-2">
                        {{ $totalUsers }}
                    </h3>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <p class="text-sm text-gray-500">Total KYC Submissions</p>
                    <h3 class="text-3xl font-bold mt-2">
                        {{ $totalKyc }}
                    </h3>
                </div>

                <div class="bg-yellow-50 p-6 rounded-lg shadow">
                    <p class="text-sm text-yellow-700">Pending Reviews</p>
                    <h3 class="text-3xl font-bold text-yellow-700 mt-2">
                        {{ $pendingKyc }}
                    </h3>
                </div>

                <div class="bg-green-50 p-6 rounded-lg shadow">
                    <p class="text-sm text-green-700">Approved KYC</p>
                    <h3 class="text-3xl font-bold text-green-700 mt-2">
                        {{ $approvedKyc }}
                    </h3>
                </div>

                <div class="bg-red-50 p-6 rounded-lg shadow">
                    <p class="text-sm text-red-700">Rejected KYC</p>
                    <h3 class="text-3xl font-bold text-red-700 mt-2">
                        {{ $rejectedKyc }}
                    </h3>
                </div>

            </div>

            <div class="mt-8 bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-3">
                    KYC Management
                </h3>

                <p class="text-gray-600 mb-4">
                    Review pending identity verification submissions.
                </p>

                <a href="{{ route('admin.kyc.index') }}"
                   class="inline-block bg-indigo-600 text-white px-5 py-2 rounded-md hover:bg-indigo-700">
                    Manage KYC Submissions
                </a>
            </div>

        </div>
    </div>

</x-app-layout>