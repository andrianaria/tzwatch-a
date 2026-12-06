<div class="p-4">
    @if ($alertMessage)
        <div class="flex bg-red-300 text-red-950 border-red-50 mb-4 rounded p-3 font-semibold">
            <div>
                <i class="fas fa-triangle-exclamation mr-2"></i> {!! $alertMessage !!}
            </div>
        </div>
    @endif
    <div class="flex mb-4">
        <div class="w-1/2 px-2">
            <label for="googleBusiness" class="block text-sm font-medium text-gray-700">Select Account</label>
            <select id="googleBusiness" wire:model="selectedBusinessId"
                class="mt-1 block w-full py-2 px-3 border rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
                <option value="">Select a Google Business Account</option>
                @foreach ($googleBusinesses as $business)
                    <option value="{{ $business->id }}">{{ $business->name }} - {{ $business->email }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-1/2 px-2">
            <label for="businessLists" class="block text-sm font-medium text-gray-700">Select
                Business Location</label>
            <select id="businessLists" wire:model="selectedBusinessLocationId"
                class="mt-1 block w-full py-2 px-3 border rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
                <option value="">Select a Google Business Location</option>
                @if ($businessLists)
                    @foreach ($businessLists as $business)
                        <option value="{{ $business['name'] }}">{{ $business['title'] }}</option>
                    @endforeach
                @endif
            </select>
        </div>

    </div>
    <div class="flex mb-4">
        <div class="w-1/4 px-2">
            <label for="startDate" class="block text-sm font-medium text-gray-700">Start Date</label>
            <input type="date" id="startDate" wire:model="selectedStartDate"
                class="mt-1 block w-full py-2 px-3 border rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
        </div>
        <div class="w-1/4 pl-2">
            <label for="endDate" class="block text-sm font-medium text-gray-700">End Date</label>
            <input type="date" id="endDate" wire:model="selectedEndDate"
                class="mt-1 block w-full py-2 px-3 border rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
        </div>
    </div>
    <div>
        <!-- Show the spinner when loading -->
        <div wire:loading>
            <i class="fas fa-spinner fa-spin"></i> Loading...
        </div>


        <!-- Hide the spinner when loading -->
        <div wire:loading.remove>
            <p>
            <h2 class="text-md font-semibold text-gray-900 dark:text-white"> Average rating of
                {{ number_format($averageRating, 2) }} from
                {{ $totalRating }} ratings</h2>
            </p>
            @if ($reviews && $reviews->count() > 0)
                <!-- Review table -->
                <!-- Pagination links -->
                <div class="mt-4 mb-4">
                    {{ $reviews->links() }}
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full border divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date of Review
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Rating
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Reviewer
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Review
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($reviews as $review)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($review['updateTime'])->format('d M Y, H:i') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{!! \App\Helpers\StarRatingHelper::convertToStars($review['starRating']) !!}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $review['reviewer']['displayName'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-normal">
                                        @if (isset($review['comment']))
                                            {!! nl2br(trim($review['comment'])) !!}
                                        @else
                                            No Review
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination links -->
                <div class="mt-4">
                    {{ $reviews->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // $('#businessLists').select2();

        // Listen for changes in the Select2 dropdown
        $('#businessLists').select2().on('change', function() {
            @this.set('selectedBusinessLocationId', $(this).val());
        });
    });
</script>
