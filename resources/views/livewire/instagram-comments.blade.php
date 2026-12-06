<div class="p-4">
    @if ($errorMessage)
        <div class="alert alert-error">{!! $errorMessage !!}</div>
    @endif
    <div class="flex mb-4">
        <div class="w-1/4 px-2">
            {{-- <h2 class="font-semibold text-xl">Facebook post :</h2><br /> --}}
            @if (isset($post['media_url']))
                @if ($post['media_type'] == 'IMAGE' || $post['media_type'] == 'CAROUSEL_ALBUM')
                    <img width="200px" height="auto" src="{{ $post['media_url'] }}" alt="Image">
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
        </div>
        <div class="w-3/4 px-2">
            {!! $post['translated_text']['text'] !!}
        </div>
    </div>

    <div>
        <!-- Show the spinner when loading -->
        <div wire:loading>
            <i class="fas fa-spinner fa-spin"></i> Loading...
        </div>

        <!-- Hide the spinner when loading -->
        <div wire:loading.remove>
            @if ($comments)
                <!-- Comments table -->
                <!-- Pagination links -->
                <div class="mt-4 mb-4">
                    <div class="mt-4 mb-4">
                        {{-- {{ $posts->links() }} --}}
                        @if (isset($commentsPaging['previous']))
                            <button wire:click="fetchOtherCommentPage('{{ $commentsPaging['previous'] }}')"
                                class="btn btn-secondary mr-2">Previous</button>
                        @endif
                        @if (isset($commentsPaging['next']))
                            <button wire:click="fetchOtherCommentPage('{{ $commentsPaging['next'] }}')"
                                class="btn btn-secondary">Next</button>
                        @endif
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full border divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date posted
                                </th>
                                {{-- <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Name
                                </th> --}}
                                <th scope="col"
                                    class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Comment
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($comments as $comment)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($comment['timestamp'])->format('d M Y, H:i') }}
                                    </td>
                                    {{-- <td class="px-6 py-4 whitespace-nowrap">
                                        {{ $comment['from']['name'] }}
                                    </td> --}}
                                    <td class="px-6 py-4 whitespace-normal">
                                        @if (isset($comment['translated_text']))
                                            {!! nl2br(trim($comment['translated_text'])) !!}
                                        @else
                                            No Comment
                                        @endif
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
            @else
                No comment for this post.
            @endif
        </div>
    </div>
</div>
