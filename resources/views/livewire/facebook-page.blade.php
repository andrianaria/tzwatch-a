<div class="p-4">
    @if ($errorMessage)
        <div class="alert alert-error">{!! $errorMessage !!}</div>
    @endif
    <div class="flex mb-4">
        <div class="w-1/2 px-2">
            <label for="facebookPages" class="block text-sm font-medium text-gray-700">Select Account</label>
            <select id="facebookPages" wire:model="selectedBusinessId"
                class="mt-1 block w-full py-2 px-3 border rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
                <option value="">Select a Business Page Account</option>
                @foreach ($facebookPages as $page)
                    <option value="{{ $page->id }}">{{ $page->name }} - {{ $page->email }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-1/2 px-2">
            <label for="businessLists" class="block text-sm font-medium text-gray-700">Select
                Business Location</label>
            <select id="businessLists" wire:model="selectedBusinessLocationId"
                class="mt-1 block w-full py-2 px-3 border rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500">
                <option value="">Select a Facebook Business Page</option>
                @if ($businessLists)
                    @foreach ($businessLists as $business)
                        <option value="{{ $business['id'] }}">{{ $business['name'] }}</option>
                    @endforeach
                @endif
            </select>
        </div>

    </div>
    {{-- <div class="flex mb-4">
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
    </div> --}}

    <!-- Show the spinner when loading -->
    <div wire:loading>
        <i class="fas fa-spinner fa-spin"></i> Loading...
    </div>

    <!-- Hide the spinner when loading -->
    <div wire:loading.remove>
        @if (isset($overallRating['overall_star_rating']))
            <div class="mt-4 mb-4">
                Overall Rating: {{ $overallRating['overall_star_rating'] }} from {{ $overallRating['rating_count'] }}
                ratings
            </div>
        @endif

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
                            {{-- <th scope="col" class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Date of Review
                        </th> --}}
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Rating
                            </th>
                            {{-- <th scope="col" class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Reviewer
                        </th> --}}
                            <th scope="col"
                                class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Review
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($reviews as $review)
                            <tr>
                                {{-- <td class="px-6 py-4 whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($review['updateTime'])->format('d M Y, H:i') }}</td> --}}
                                <td class="px-6 py-4 whitespace-nowrap">
                                    {{-- {!! \App\Helpers\StarRatingHelper::convertToStars($review['starRating']) !!} --}}
                                    {{ $review['recommendation_type'] }}
                                </td>
                                {{-- <td class="px-6 py-4 whitespace-nowrap">
                                {{-- {{ $review['reviewer']['displayName'] }} --}}
                                {{-- </td> --}}
                                <td class="px-6 py-4 whitespace-normal">
                                    @if (isset($review['translated_text']))
                                        {!! nl2br(trim($review['translated_text'])) !!}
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

<script>
    $(document).ready(function() {
        // $('#businessLists').select2();

        // Listen for changes in the Select2 dropdown
        $('#businessLists').select2();.on('change', function() {
            @this.set('selectedBusinessLocationId', $(this).val());
        });
    });
</script>
