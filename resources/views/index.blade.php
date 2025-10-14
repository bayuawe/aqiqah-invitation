@extends('layouts.app')

@section('content')
    @if ($invitation)
        @include('components.hanging-decor')
        <div class="px-4 h-screen flex flex-col items-center justify-center">
            <p class="italic text-6xl font-birthstone animate-fade-down animate-once animate-duration-1000">Undangan</p>
            <h1 class="text-2xl font-semibold mt-1 font duration-250 animate-fade-down animate-once animate-duration-1000">
                {{ $invitation->title }}</h1>

            <div
                class="mt-6 w-40 h-40 rounded-full overflow-hidden border-4 border-white shadow-lg duration-200 animate-jump-in">
                
                {{-- KONDISI UNTUK FOTO COVER --}}
                @if ($invitation->hasMedia('cover'))
                    {{-- Opsi 1: Jika gambar cover ada --}}
                    <img src="{{ $invitation->getFirstMediaUrl('cover', 'medium') }}" alt="Foto {{ $invitation->name }}"
                         class="w-full h-full object-cover">
                @else
                    {{-- Opsi 2: Jika gambar cover TIDAK ada, gunakan gambar random dari Unsplash Source --}}
                    @php
                        // Tentukan ukuran yang sesuai dengan w-40 h-40 (misal: 160x160 piksel)
                        $unsplashUrl = 'https://source.unsplash.com/random/160x160/?wedding,abstract'; 
                    @endphp
                    <img src="{{ $unsplashUrl }}" alt="Foto Random Placeholder" 
                         class="w-full h-full object-cover">
                @endif
                {{-- AKHIR KONDISI FOTO COVER --}}
                
            </div>

            <p class="mt-4 text-xs animate-fade-down animate-once animate-duration-1000">
                Anak dari <br> Della Febrianti Surya & Raja Milki Nur Andrian</p>
            <h2 class="mt-2 text-4xl font-bold animate-fade-down animate-once animate-duration-1000 font-birthstone">{{ $invitation->name }}</h2>
            <p class="mt-1 text-sm animate-fade-down animate-once animate-duration-1000">
                Kepada Yth. Bapak/Ibu/Saudara/i</p>
            <p class="mt-1 text-lg font-semibold animate-fade-down animate-once animate-duration-1000">
                {{ $guestName ?? 'Tamu Undangan' }}</p>

            <a href="{{ route('invitation.show', ['id' => $invitation->id]) }}"
                class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-full border border-transparent bg-pink-500 text-white hover:bg-pink-600 focus:outline-hidden focus:bg-pink-600 disabled:opacity-50 disabled:pointer-events-none shadow-md mt-6 animate-fade-down animate-once animate-duration-1000">
                Buka Undangan
            </a>
        </div>
    @else
        {{-- Konten Fallback Undangan Tidak Ditemukan --}}
        <div class="px-4 h-screen flex flex-col items-center justify-center text-center">
            <h1 class="text-2xl font-semibold text-gray-700">Oops! Undangan Tidak Ditemukan</h1>
            <p class="mt-4 text-gray-500">Mohon periksa kembali tautan undangan Anda.</p>
            <a href="{{ url('/') }}" class="mt-6 py-2 px-4 bg-pink-500 text-white rounded-full">Kembali ke Beranda</a>
        </div>
    @endif
@endsection