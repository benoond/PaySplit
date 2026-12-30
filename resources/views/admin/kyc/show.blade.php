<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Review KYC Submission
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 shadow-sm rounded-lg">

                <h3 class="text-lg font-semibold mb-5">
                    Applicant Information
                </h3>

                <div class="space-y-4">

                    <p><strong>Name:</strong>
                        {{ $kycRecord->user?->name }}
                    </p>

                    <p><strong>Email:</strong>
                        {{ $kycRecord->user?->email }}
                    </p>

                    <p><strong>Country:</strong>
                        {{ $kycRecord->country }}
                    </p>

                    <p><strong>Identity Type:</strong>
                        {{ strtoupper($kycRecord->identity_type) }}
                    </p>

                    <p><strong>Status:</strong>
                        {{ ucwords(str_replace('_', ' ', $kycRecord->status)) }}
                    </p>

                    <p><strong>Submitted:</strong>
                        {{ $kycRecord->submitted_at?->format('d M Y, h:i A') }}
                    </p>

                </div>

                @if (session('success'))
                    <div class="mb-4 rounded-md bg-green-100 p-4 text-green-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-md bg-red-100 p-4 text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-md bg-red-100 p-4 text-red-800">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if ($kycRecord->status === 'pending_review')

                    <div class="mt-8 border-t pt-6">

                        <h3 class="text-lg font-semibold mb-4">
                            Administrator Decision
                        </h3>

                        {{-- Approve --}}
                        <form method="POST"
                            action="{{ route('admin.kyc.approve', $kycRecord->id) }}"
                            class="mb-6">
                            @csrf

                            <button type="submit"
                                    onclick="return confirm('Are you sure you want to approve this KYC submission?')"
                                    style="background-color: #15803d; color: white; padding: 12px 24px; border-radius: 6px;">
                                Approve KYC
                            </button>
                        </form>

                        {{-- Reject --}}
                        <form method="POST"
                            action="{{ route('admin.kyc.reject', $kycRecord->id) }}">

                            @csrf

                            <label for="rejection_reason"
                                class="block font-medium text-gray-700 mb-2">
                                Reason for rejection
                            </label>

                            <textarea name="rejection_reason"
                                    id="rejection_reason"
                                    rows="3"
                                    required
                                    class="w-full rounded-md border-gray-300 shadow-sm"
                                    placeholder="Enter the reason for rejecting this submission">{{ old('rejection_reason') }}</textarea>

                            <button type="submit"
                                    onclick="return confirm('Are you sure you want to reject this KYC submission?')"
                                    style="background-color: #dc2626; color: white; padding: 12px 24px; border-radius: 6px; margin-top: 12px;">
                                Reject KYC
                            </button>

                        </form>

                    </div>

                @else

                    <div class="mt-6 rounded-md bg-gray-100 p-4">
                        This submission has already been reviewed.

                        @if ($kycRecord->rejection_reason)
                            <p class="mt-2">
                                <strong>Rejection reason:</strong>
                                {{ $kycRecord->rejection_reason }}
                            </p>
                        @endif
                    </div>

                @endif


                @if(in_array($kycRecord->status, ['approved', 'rejected']))
                    <div style="margin-top: 25px; padding: 20px; border: 1px solid #f59e0b; border-radius: 8px;">

                        <h3 style="font-size: 18px; font-weight: bold; margin-bottom: 10px;">
                            Reopen KYC Review
                        </h3>

                        <p style="margin-bottom: 15px;">
                            This will return this submission to Pending Review,
                            allowing an administrator to review it again.
                        </p>

                        <form method="POST"
                            action="{{ route('admin.kyc.reopen', $kycRecord->id) }}">
                            @csrf

                            <label for="reopen_reason" style="display: block; margin-bottom: 8px;">
                                Reason for reopening
                            </label>

                            <textarea
                                name="reopen_reason"
                                id="reopen_reason"
                                rows="3"
                                required
                                minlength="5"
                                maxlength="500"
                                placeholder="Explain why this KYC decision is being reversed..."
                                style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; margin-bottom: 12px;"
                            ></textarea>

                            @error('reopen_reason')
                                <p style="color: red; margin-bottom: 10px;">{{ $message }}</p>
                            @enderror

                            <button
                                type="submit"
                                onclick="return confirm('Are you sure you want to reopen this KYC submission?')"
                                style="background: #d97706; color: white; padding: 10px 18px; border: none; border-radius: 5px; cursor: pointer;"
                            >
                                Reopen KYC Review
                            </button>
                        </form>
                    </div>
                @endif


                <div class="mt-6">
                    <a href="{{ route('admin.kyc.index') }}"
                        style="
                            display: inline-block;
                            background-color: #374151;
                            color: #ffffff;
                            padding: 10px 18px;
                            border-radius: 6px;
                            text-decoration: none;
                            font-weight: 600;
                            margin-top: 20px;
                        ">
                            &larr; Back to KYC Submissions
                    </a>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>