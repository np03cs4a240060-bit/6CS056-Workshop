@props(['type' => 'success'])
@if (session('success'))
    <div class="mb-6 rounded-md border border-green-300 bg-green-50 p-4 text-sm text-green-800">
        {{ session('success') }}
    </div>
@endif