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
                class="mt-1 block w-full py-2 px-3 border rounded-md shadow-sm focus:ring focus:ring-indigo-200 focus:border-indigo-500"
                @if ($isLoading) disabled @endif>
                <option value="">Select a Facebook Business Page</option>
                @if ($businessLists)
                    @foreach ($businessLists as $business)
                        <option value="{{ $business['id'] }}">{{ $business['name'] }}</option>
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
            @if ($posts)
                <!-- Review table -->
                <!-- Pagination links -->
                <div class="mt-4 mb-4">
                    {{-- {{ $posts->links() }} --}}
                    @if (isset($postsPaging['previous']))
                        <button wire:click="fetchOtherPostPage('{{ $postsPaging['previous'] }}')"
                            class="btn btn-secondary mr-2">Previous</button>
                    @endif
                    @if (isset($postsPaging['next']))
                        <button wire:click="fetchOtherPostPage('{{ $postsPaging['next'] }}')"
                            class="btn btn-secondary">Next</button>
                    @endif
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full border divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date posted
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Thumbnail
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Caption
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Likes
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Comments
                                </th>
                                <td scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider"></td>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($posts as $post)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($post['timestamp'])->format('d M Y, H:i') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if (isset($post['media_url']))
                                            @if ($post['media_type'] == 'IMAGE' || $post['media_type'] == 'CAROUSEL_ALBUM')
                                                <img src="{{ $post['media_url'] }}" alt="Image">
                                            @elseif($post['media_type'] == 'VIDEO')
                                                <video controls width="320" height="240">
                                                    <source src="{{ $post['media_url'] }}" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            @else
                                            @endif
                                        @else
                                            @if (isset($post['thumbnail_url']))
                                                <img src="{{ $post['thumbnail_url'] }}" alt="Image">
                                            @endif
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-normal">
                                        @if (isset($post['translated_text']))
                                            {!! nl2br(trim($post['translated_text'])) !!}
                                        @else
                                            No Post
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $post['like_count'] }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $post['comments_count'] }}
                                    </td>
                                    <td>
                                        <button wire:click="viewComments('{{ $post['id'] }}')" type="button"
                                            class="btn-secondary ml-4">View Comments</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination links -->
                <div class="mt-4">
                    {{-- {{ $posts->links() }} --}}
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
    document.addEventListener('DOMContentLoaded', function() {
        // Listen for the Livewire event emitted from the backend
        window.addEventListener('redirectToComments', event => {
            window.location.href = event.detail.url; // Redirect the browser to the URL
        });
    });
</script>
