@extends('layouts.app')

@section('content')
    {{-- KONDISI UNTUK MEMERIKSA KEBERADAAN DATA $invitation --}}
    @if ($invitation)
        {{-- Konten Undangan (Hanya tampil jika data tersedia) --}}
        @include('components.hanging-decor')
        <div class="min-h-screen relative">
            <div class="text-center pt-16 mb-6 animate-fade-in">
                <h1 class="text-xl font-bold text-white mb-2 animate-fade-down animate-delay-100">
                    بِسْمِ اللهِ الرَّحْمنِ الرَّحِيمِ</h1>
                <h1 class="text-xl font-bold text-white animate-fade-down animate-delay-200">
                    Assalamualaikum<br />Warrahmatullahi Wabarrakatuh</h1>
                <p class="mt-1 text-sm text-gray-200 animate-fade-down animate-delay-300">
                    Tanpa mengurangi rasa hormat. Kami bermaksud<br />
                    mengundang Bapak/Ibu/Saudara/I, pada acara<br />
                    {{ $invitation->title }} putri kami</p>
            </div>
            <h2 class="text-5xl mb-8 text-center font-birthstone animate-fade-down animate-delay-400">
                {{ $invitation->name }}
            </h2>

            @include('invitation.partials.event-info')

            @include('invitation.partials.countdown')

            {{-- Navigasi ke Halaman Lain --}}
            @include('invitation.partials.navigation')

        </div>
    @else
        {{-- Konten Fallback jika $invitation tidak ditemukan --}}
        <div class="min-h-screen flex flex-col items-center justify-center text-center p-6 bg-pink-100">
            <h1 class="text-3xl font-bold text-pink-700">Ups! Undangan Tidak Ditemukan 😔</h1>
            <p class="mt-4 text-gray-600">
                Kami mohon maaf, data undangan yang Anda cari mungkin tidak tersedia,
                atau tautan yang Anda masukkan salah.
            </p>
            {{-- Anda bisa menambahkan tautan untuk kembali ke halaman utama --}}
            <a href="{{ url('/') }}"
                class="mt-6 py-2 px-4 bg-pink-500 text-white rounded-lg shadow-md hover:bg-pink-600 transition">
                Kembali ke Halaman Utama
            </a>
        </div>
    @endif
@endsection

@push('scripts')
    {{-- Scripts hanya di-include jika $invitation ada, untuk menghindari error jika data tidak ditemukan --}}
    @if ($invitation)
        @include('invitation.partials.scripts')
    @endif
@endpush
