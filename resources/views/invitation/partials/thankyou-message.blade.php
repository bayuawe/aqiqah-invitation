@if ($invitation->thankyou_message)
    <!-- Ucapan -->
    <div
        class="text-center mb-8 bg-white rounded-lg shadow-md animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
        <div class="py-4 px-4">
            <h1 class="text-xl font-bold text-pink-500">Ucapan Terima Kasih</h1>
            <p class="mt-2 text-sm text-pink-700 leading-relaxed">{{ $invitation->thankyou_message }}</p>
        </div>
    </div>
@else
    <p
        class="text-xl text-white leading-relaxed animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
        Belum ada ucapan.</p>
@endif
