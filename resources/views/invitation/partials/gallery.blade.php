@if ($invitation->hasMedia('gallery'))
    <div
        class="w-full max-w-sm mx-auto px-4 mt-4 animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
            @foreach ($invitation->getMedia('gallery') as $media)
                <div class="space-y-2">
                    <img class="w-full h-auto object-cover rounded-lg" src="{{ $media->getUrl('medium') }}"
                        alt="Gallery Image">
                </div>
            @endforeach
        </div>
    </div>
@endif
