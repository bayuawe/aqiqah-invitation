<!-- Alert -->
@if (session('success'))
    <div class="mb-4 p-3 bg-green-500 text-white text-center rounded-lg">
        {{ session('success') }}
    </div>
@endif
