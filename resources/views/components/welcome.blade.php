<div class="p-6 lg:p-8 bg-white border-b border-gray-200">
    {{-- <x-application-logo class="block h-12 w-40" /> --}}

    <h1 class="mt-8 text-2xl font-medium text-gray-900">
        Welcome {{ auth()->user()->name }}
    </h1>

    <p class="mt-6 text-gray-500 leading-relaxed">

    </p>
</div>

<div class="bg-gray-200 bg-opacity-25 gap-6 lg:gap-8 p-6 lg:p-8">
    <div>
        @livewire('google-places-summary')
        {{-- <div class="flex items-center">
                <@livewire('google-places-summary')>
            </div>

            <p class="mt-4 text-gray-500 text-sm leading-relaxed">

            </p> --}}
    </div>
</div>
