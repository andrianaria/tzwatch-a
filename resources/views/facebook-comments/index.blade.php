<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <a href="{{ route('facebook.posts') }}">
                <i class="fas fa-chevron-left mr-2 text-gray-600 text-md"></i>
            </a>
            {{ __('Facebook Post Comments') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                @livewire('facebook-comments', ['business_id' => $businessId, 'location_id' => $locationId, 'post_id' => $postId], key($post))
            </div>
        </div>
    </div>
</x-app-layout>
