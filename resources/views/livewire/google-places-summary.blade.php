<div class="p-4">
    @if ($errorMessage)
        <div class="alert alert-error">{!! $errorMessage !!}</div>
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

    </div>
    <div>
        <!-- Show the spinner when loading -->
        <div wire:loading>
            <i class="fas fa-spinner fa-spin"></i> Loading...
        </div>

        <!-- Hide the spinner when loading -->
        <div wire:loading.remove>
            @if ($businessLists && $business->count() > 0)
                <!-- Review table -->
                <!-- Pagination links -->
                <div class="mt-4 mb-4">
                    {{-- {{ $reviews->links() }} --}}
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full border divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Title
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Rating ⭐
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($businessLists as $business)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $business['title'] }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">⭐
                                        {{ number_format($business['rating'], 2) }}
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination links -->
                <div class="mt-4">
                    {{-- {{ $reviews->links() }} --}}
                </div>
            @endif
        </div>
    </div>
</div>
