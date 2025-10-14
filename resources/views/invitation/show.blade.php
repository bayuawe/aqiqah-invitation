@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-b from-pink-100 to-purple-200 relative overflow-hidden">

        <!-- Wrapper scroll horizontal -->
        <div class="w-screen h-screen snap-y snap-mandatory overflow-y-scroll">

            <!-- Event Section -->
            <section id="event" class="w-full h-screen snap-start relative">
                <div
                    class="absolute inset-0 bg-gradient-to-br from-pink-400 via-pink-300 to-amber-300 bg-opacity-50 flex flex-col items-center justify-center text-white px-4">
                    <!-- Title -->
                    <div class="text-center mb-6">
                        <h1 class="text-xl font-bold text-white mb-2 animate-fade-down animate-duration-1000 animate-ease-in-out"> بِسْمِ اللهِ الرَّحْمنِ الرَّحِيمِ</h1>
                        <h1 class="text-xl font-bold text-white animate-fade-down animate-duration-800 animate-ease-in-out"> Assalamualaikum<br />Warrahmatullahi Wabarrakatuh</h1>
                        <p class="mt-1 text-sm text-gray-200 animate-fade-down animate-duration-600 animate-ease-in-out">Tanpa mengurangi rasa hormat. Kami bermaksud<br />
                            mengundang Bapak/Ibu/Saudara/I, pada acara<br />
                            {{ $invitation->title }} putri kami</p>
                    </div>
                    <h2 class="text-5xl mb-8 text-center font-birthstone animate-fade-down animate-duration-400 animate-ease-in-out">
                        {{ $invitation->name }}
                    </h2>

                    <!-- Box Info Acara -->
                    <div class="w-full px-4 mb-6 animate-fade-up animate-duration-1000 animate-ease-in-out" >
                        <div class="bg-white rounded-lg text-pink-500 p-6 space-y-3 shadow max-w-xs mx-auto">
                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                                </svg>
                                <span
                                    class="text-sm">{{ \Carbon\Carbon::parse($invitation->event_date)->isoFormat('dddd, D MMMM Y') }}</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                </svg>
                                <span class="text-sm">
                                    {{ \Carbon\Carbon::parse($invitation->event_time)->format('H:i') }} WIB
                                </span>
                            </div>

                            <div class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                                <span class="text-sm text-left">{{ $invitation->location }}</span>
                            </div>
                        </div>
                    </div>


                    <!-- Countdown Realtime -->
                    <div class="flex justify-center gap-4 animate-fade-up animate-duration-800 animate-ease-in-out">
                        <div class="bg-white text-pink-500 p-2 rounded text-center w-16">
                            <div class="text-2xl font-bold" id="days">0</div>
                            <div>Hari</div>
                        </div>
                        <div class="bg-white text-pink-500 p-2 rounded text-center w-16">
                            <div class="text-2xl font-bold" id="hours">0</div>
                            <div>Jam</div>
                        </div>
                        <div class="bg-white text-pink-500 p-2 rounded text-center w-16">
                            <div class="text-2xl font-bold" id="minutes">0</div>
                            <div>Menit</div>
                        </div>
                        <div class="bg-white text-pink-500 p-2 rounded text-center w-16">
                            <div class="text-2xl font-bold" id="seconds">0</div>
                            <div>Detik</div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- RSVP Section --}}
            <section id="rsvp"
                class="w-full min-h-screen bg-gradient-to-br from-pink-400 via-pink-300 to-amber-300 snap-start relative py-12">
                <div class="w-full max-w-md mx-auto px-4">
                    <!-- Title -->
                    <div class="text-center mb-6 animate-fade-down animate-duration-1000 animate-ease-in-out">
                        <h1 class="text-xl font-bold text-white">Konfirmasi Kehadiran</h1>
                        <p class="mt-1 text-sm text-gray-200">Mohon isi form berikut</p>
                    </div>

                    <!-- Alert -->
                    @if (session('success'))
                        <div class="mb-4 p-3 bg-green-500 text-white text-center rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Form -->
                    <form action="{{ route('rsvp.store') }}" method="POST" class="space-y-2 p-6 rounded-lg shadow animate-fade-up animate-duration-800 animate-ease-in-out">
                        @csrf
                        <div>
                            <label for="name" class="block mb-1 text-sm text-white">Nama Tamu</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="w-full px-3 py-2 rounded-lg border bg-white border-gray-300 focus:border-white focus:ring-white text-gray-800">
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="group" class="block mb-1 text-sm text-white">Group</label>
                            <input type="text" name="group" id="group" value="{{ old('group') }}"
                                class="w-full px-3 py-2 rounded-lg border bg-white border-gray-300 focus:border-white focus:ring-white text-gray-800">
                            @error('group')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block mb-1 text-sm text-white">No WhatsApp</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                                class="w-full px-3 py-2 rounded-lg border bg-white border-gray-300 focus:border-white focus:ring-white text-gray-800">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="attendance" class="block mb-1 text-sm text-white">Kehadiran</label>
                            <select name="attendance" id="attendance" required
                                class="w-full px-3 py-2 rounded-lg border bg-white border-gray-300 focus:border-white focus:ring-white text-gray-800">
                                <option value="">Pilih</option>
                                <option value="Hadir" {{ old('attendance') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                                <option value="Tidak Hadir" {{ old('attendance') == 'Tidak Hadir' ? 'selected' : '' }}>
                                    Tidak Hadir</option>
                            </select>
                            @error('attendance')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block mb-1 text-sm text-white">Komentar atau ucapan</label>
                            <textarea name="message" id="message" rows="3"
                                class="w-full px-3 py-2 rounded-lg border bg-white border-gray-300 focus:border-white focus:ring-white text-gray-800">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="w-full py-2 bg-white text-pink-500 rounded-lg font-semibold hover:bg-gray-200 active:bg-gray-300 transition">
                            Kirim
                        </button>
                    </form>

                    <!-- RSVP List -->
                    <div class="mt-8">
                        <h2 class="text-lg font-bold text-white mb-4 text-center">Daftar Kehadiran Tamu</h2>
                        @if (isset($rsvps) && $rsvps->count() > 0)
                            <div class="bg-white bg-opacity-90 rounded-lg p-4 max-h-72 overflow-y-auto shadow">
                                <ul class="divide-y divide-pink-100">
                                    @foreach ($rsvps as $rsvp)
                                        <li class="py-2">
                                            <div class="flex flex-col">
                                                <span class="font-semibold text-pink-500">{{ $rsvp->name }} |
                                                    {{ $rsvp->group }}</span>
                                                <span class="text-sm text-gray-700">
                                                    Kehadiran:
                                                    <span
                                                        class="font-semibold {{ $rsvp->attendance == 'Hadir' ? 'text-green-600' : 'text-red-500' }}">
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
                </div>
            </section>

            <!-- Google Maps Section -->
            <section id="map"
                class="w-full h-screen snap-start bg-gradient-to-br from-pink-400 via-pink-300 to-amber-300 flex flex-col justify-center">
                <div class="w-full max-w-sm mx-auto h-full flex flex-col justify-center px-6">
                    <!-- Title -->
                    <div class="text-center mb-6 animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
                        <h1 class="text-xl font-bold text-white">Lokasi Acara</h1>
                        <p class="mt-1 text-sm text-gray-200">Ikuti petunjuk di bawah ini</p>
                    </div>

                    <!-- Maps -->
                    <div class="w-full aspect-video rounded-lg overflow-hidden shadow-lg mb-6 bg-gray-100 animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
                        {!! $invitation->google_maps_embed !!}
                    </div>

                    <!-- Box Lokasi -->
                    <div class="bg-white rounded-lg text-pink-500 p-4 space-y-3 shadow mx-auto w-full animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
                        <div class="flex items-start gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>
                            <span class="text-base text-left">{{ $invitation->location }}</span>
                        </div>
                    </div>
                </div>
            </section>


            <!-- Gift Section -->
            <section id="gift"
                class="w-full min-h-screen snap-start bg-gradient-to-br from-pink-400 via-pink-300 to-amber-300 flex flex-col justify-center py-12">
                <div class="w-full max-w-sm mx-auto px-6">
                    <!-- Title -->
                    <div class="text-center mb-6 animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
                        <h1 class="text-xl font-bold text-white ">Hadiah</h1>
                        <p class="mt-1 text-sm text-gray-100 leading-relaxed">
                            Terima kasih telah menambah semangat acara syukuran anak kami dengan kehadiran dan hadiah indah
                            Anda.
                        </p>
                    </div>

                    @if ($gifts && count($gifts) > 0)
                        <div class="flex flex-col gap-4 animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
                            @foreach ($gifts as $gift)
                                <div class="bg-white rounded-lg shadow p-4 text-left space-y-2">
                                    <div class="font-semibold text-pink-500 text-lg">
                                        {{ $gift->bank ? $gift->bank->name : '-' }}
                                    </div>
                                    <div class="flex items-center justify-between text-gray-800 text-sm">
                                        <span>No. Rekening:
                                            <span>{{ $gift->account_number }}</span>
                                        </span>
                                        <button type="button"
                                            onclick="navigator.clipboard.writeText('{{ $gift->account_number }}'); this.innerText='Disalin'; setTimeout(()=>this.innerText='Salin',1500)"
                                            class="text-pink-600 font-semibold hover:underline active:text-pink-800">
                                            Salin
                                        </button>
                                    </div>
                                    <div class="text-gray-700 text-sm">
                                        a.n. {{ $gift->account_name }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-base text-white text-center leading-relaxed animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
                            Belum ada data hadiah.
                        </p>
                    @endif
                </div>
            </section>



            <!-- Thanks Section -->
            <section id="thank"
                class="w-full min-h-screen snap-start bg-gradient-to-br from-pink-400 via-pink-300 to-amber-300 flex flex-col justify-center py-12 ">
                <div class="w-full max-w-sm mx-auto text-center px-4">
                    @if ($invitation->thankyou_message)
                        <!-- Ucapan -->
                        <div class="text-center mb-8 bg-white rounded-lg shadow-md animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
                            <div class="py-4 px-4">
                                <h1 class="text-xl font-bold text-pink-500">Ucapan Terima Kasih</h1>
                                <p class="mt-2 text-sm text-pink-700 leading-relaxed">{{ $invitation->thankyou_message }}
                                </p>
                            </div>
                        </div>
                    @else
                        <p class="text-xl text-white leading-relaxed animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">Belum ada ucapan.</p>
                    @endif
                </div>

                <!-- Gallery -->
                <div class="w-full max-w-sm mx-auto px-4 mt-4 animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                        <div class="space-y-2">
                            <img class="w-full h-auto object-cover rounded-lg"
                                src="https://images.unsplash.com/photo-1540575861501-7cf05a4b125a?auto=format&fit=crop&w=560&q=80"
                                alt="Gallery Image">
                            <img class="w-full h-auto object-cover rounded-lg"
                                src="https://images.unsplash.com/photo-1668906093328-99601a1aa584?auto=format&fit=crop&w=560&q=80"
                                alt="Gallery Image">
                            <img class="w-full h-auto object-cover rounded-lg"
                                src="https://images.unsplash.com/photo-1567016526105-22da7c13161a?auto=format&fit=crop&w=560&q=80"
                                alt="Gallery Image">
                        </div>
                        <div class="space-y-2">
                            <img class="w-full h-auto object-cover rounded-lg"
                                src="https://images.unsplash.com/photo-1668584054131-d5721c515211?auto=format&fit=crop&w=560&q=80"
                                alt="Gallery Image">
                            <img class="w-full h-auto object-cover rounded-lg"
                                src="https://images.unsplash.com/photo-1664574654529-b60630f33fdb?auto=format&fit=crop&w=560&q=80"
                                alt="Gallery Image">
                        </div>
                        <div class="space-y-2">
                            <img class="w-full h-auto object-cover rounded-lg"
                                src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=560&q=80"
                                alt="Gallery Image">
                            <img class="w-full h-auto object-cover rounded-lg"
                                src="https://images.unsplash.com/photo-1586232702178-f044c5f4d4b7?auto=format&fit=crop&w=560&q=80"
                                alt="Gallery Image">
                            <img class="w-full h-auto object-cover rounded-lg"
                                src="https://images.unsplash.com/photo-1542125387-c71274d94f0a?auto=format&fit=crop&w=560&q=80"
                                alt="Gallery Image">
                        </div>
                        <div class="space-y-2">
                            <img class="w-full h-auto object-cover rounded-lg"
                                src="https://images.unsplash.com/photo-1668869713519-9bcbb0da7171?auto=format&fit=crop&w=560&q=80"
                                alt="Gallery Image">
                            <img class="w-full h-auto object-cover rounded-lg"
                                src="https://images.unsplash.com/photo-1668584054035-f5ba7d426401?auto=format&fit=crop&w=560&q=80"
                                alt="Gallery Image">
                        </div>
                    </div>
                </div>
            </section>

        </div>

        <!-- Bottom Navigation -->
        <div class="fixed bottom-0 left-0 right-0 z-50">
            <div class="flex justify-center p-2">
                <div class="flex bg-gradient-to-bl from-pink-400 via-pink-300 to-amber-300 rounded-lg p-1">
                    <nav class="flex gap-x-1">
                        <a href="#event"
                            class="nav-link py-2 px-3 inline-flex flex-col items-center text-sm font-medium rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5m-9-6h.008v.008H12v-.008ZM12 15h.008v.008H12V15Zm0 2.25h.008v.008H12v-.008ZM9.75 15h.008v.008H9.75V15Zm0 2.25h.008v.008H9.75v-.008ZM7.5 15h.008v.008H7.5V15Zm0 2.25h.008v.008H7.5v-.008Zm6.75-4.5h.008v.008h-.008v-.008Zm0 2.25h.008v.008h-.008V15Zm0 2.25h.008v.008h-.008v-.008Zm2.25-4.5h.008v.008H16.5v-.008Zm0 2.25h.008v.008H16.5V15Z" />
                            </svg>

                            <span class="hidden sm:inline">Event</span>
                        </a>
                        <a href="#rsvp"
                            class="nav-link py-2 px-3 inline-flex flex-col items-center text-sm font-medium rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" />
                            </svg>

                            <span class="hidden sm:inline">Rsvp</span>
                        </a>
                        <a href="#map"
                            class="nav-link py-2 px-3 inline-flex flex-col items-center text-sm font-medium rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                            </svg>

                            <span class="hidden sm:inline">Maps</span>
                        </a>
                        <a href="#gift"
                            class="nav-link py-2 px-3 inline-flex flex-col items-center text-sm font-medium rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 11.25v8.25a1.5 1.5 0 0 1-1.5 1.5H5.25a1.5 1.5 0 0 1-1.5-1.5v-8.25M12 4.875A2.625 2.625 0 1 0 9.375 7.5H12m0-2.625V7.5m0-2.625A2.625 2.625 0 1 1 14.625 7.5H12m0 0V21m-8.625-9.75h18c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125h-18c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" />
                            </svg>

                            <span class="hidden sm:inline">Hadiah</span>
                        </a>
                        <a href="#thank"
                            class="nav-link py-2 px-3 inline-flex flex-col items-center text-sm font-medium rounded-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" />
                            </svg>

                            <span class="hidden sm:inline">Thanks</span>
                        </a>
                    </nav>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Countdown Timer
        const eventDate = new Date(
            "{{ \Carbon\Carbon::parse($invitation->event_date)->format('Y-m-d') }} {{ \Carbon\Carbon::parse($invitation->event_time)->format('H:i:s') }}"
        ).getTime();

        const timer = setInterval(() => {
            const now = new Date().getTime();
            const distance = eventDate - now;

            if (distance <= 0) {
                clearInterval(timer);
                document.getElementById("days").innerText = 0;
                document.getElementById("hours").innerText = 0;
                document.getElementById("minutes").innerText = 0;
                document.getElementById("seconds").innerText = 0;
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((distance % (1000 * 60)) / 1000);

            document.getElementById("days").innerText = days;
            document.getElementById("hours").innerText = hours;
            document.getElementById("minutes").innerText = minutes;
            document.getElementById("seconds").innerText = seconds;
        }, 1000);

        // Smooth Scroll and Active Link Highlight
        document.addEventListener('DOMContentLoaded', () => {
            const sections = document.querySelectorAll('section');
            const navLinks = document.querySelectorAll('.nav-link');

            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    const id = entry.target.id;
                    const link = Array.from(navLinks).find(link => link.getAttribute('href') === '#' + id);
                    if (entry.isIntersecting && link) {
                        navLinks.forEach(l => l.classList.remove('active'));
                        link.classList.add('active');
                    }
                });
            }, {
                threshold: 0.6
            });

            sections.forEach(section => observer.observe(section));

            navLinks.forEach(link => {
                link.addEventListener('click', e => {
                    e.preventDefault();
                    const href = link.getAttribute('href');
                    document.querySelector(href).scrollIntoView({
                        behavior: 'smooth'
                    });
                });
            });
        });
    </script>
@endpush

@push('styles')
    <style>
        html {
            scroll-behavior: smooth;
        }

        .snap-y {
            scroll-snap-type: y mandatory;
        }

        .snap-start {
            scroll-snap-align: start;
        }

        .nav-link {
            color: white;
            transition: all 0.3s ease;
        }

        .nav-link.active {
            background-color: white;
            color: #3B82F6;
        }

        .nav-link.active svg {
            color: #3B82F6;
        }

        .nav-link:not(.active) {
            color: rgba(255, 255, 255, 0.8);
        }

        .nav-link:hover:not(.active) {
            background-color: rgba(255, 255, 255, 0.1);
        }
    </style>
@endpush
