@extends('layouts.app')

@section('content')
    @include('components.hanging-decor')
    @if (isset($invitation))
        {{-- Konten hanya tampil jika $invitation tersedia --}}
        <div class="min-h-screen bg-gradient-to-br from-pink-400 via-pink-300 to-amber-300 flex flex-col justify-center">
            <div class="w-full max-w-sm mx-auto text-center px-4 animate-fade-in">
                @include('invitation.partials.thankyou-message')
            </div>

            @include('invitation.partials.gallery')

            @include('invitation.partials.navigation')
        </div>
    @else
        {{-- Fallback jika $invitation tidak tersedia sama sekali --}}
        <div class="min-h-screen flex flex-col items-center justify-center text-center p-6 bg-pink-100">
            <h1 class="text-3xl font-bold text-pink-700">Ups! Data Undangan Hilang 😔</h1>
            <p class="mt-4 text-gray-600">
                Halaman ini tidak dapat dimuat karena data undangan tidak tersedia. Mohon periksa kembali link Anda.
            </p>
            <a href="{{ url('/') }}"
                class="mt-6 py-2 px-4 bg-pink-500 text-white rounded-lg shadow-md hover:bg-pink-600 transition">
                Kembali ke Halaman Utama
            </a>
        </div>
    @endif
@endsection

@push('styles')
    <style>
        .animate-fade-in {
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endpush
