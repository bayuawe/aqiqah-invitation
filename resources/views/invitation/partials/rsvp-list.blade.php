<!-- RSVP List -->
<div class="mt-8">
    <h2 class="text-lg font-bold text-white mb-4 text-center">Daftar Kehadiran Tamu</h2>
    @if (isset($rsvps) && $rsvps->count() > 0)
        <div class="bg-white bg-opacity-90 rounded-lg p-4 max-h-72 overflow-y-auto shadow">
            <ul class="divide-y divide-pink-100">
                @foreach ($rsvps as $rsvp)
                    <li class="py-2">
                        <div class="flex flex-col">
                            <span class="font-semibold text-pink-500">{{ $rsvp->name }}
                                {{ $rsvp->group ? '| ' . $rsvp->group : '' }}</span>
                            <span class="text-sm text-gray-700">
                                <span
                                    class="font-semibold {{ $rsvp->attendance == 'Hadir' ? 'inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium text-white bg-teal-500' : 'inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium text-white bg-red-500' }}">
                                    {{ $rsvp->attendance }}
                                </span>
                            </span>
                            @if ($rsvp->message)
                                <span class="text-gray-600 italic mt-1">"{{ $rsvp->message }}"</span>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @else
        <div class="text-center text-white text-opacity-80">Belum ada konfirmasi kehadiran.</div>
    @endif
</div>
