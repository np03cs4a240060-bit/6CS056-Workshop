@if (session('success'))
    <div role="alert" class="p-4 mb-4 rounded-md border border-green-300 bg-green-50 text-green-800 text-sm">
        {{ session('success') }}
    </div>
@endif

@if (session('status'))
    <div role="alert" class="p-4 mb-4 rounded-md border border-green-300 bg-green-50 text-green-800 text-sm">
        {{ session('status') }}
    </div>
@endif
```[cite: 5, 6, 7, 11, 21]

Save those files and refresh `/register` in your browser to check the navbar and `Register` button[cite: 21].