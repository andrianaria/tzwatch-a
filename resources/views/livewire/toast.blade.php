<div x-data="{ show: false }" x-init="() => { $watch('show', value => value && setTimeout(() => show = false, 3000)) }" x-show="show" x-on:show-toast.window="show = true"
    class="fixed bottom-0 right-0 m-4 bg-green-500 text-white p-4 rounded shadow">
    {{ $message }}
</div>
