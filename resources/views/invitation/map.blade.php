@extends('layouts.app')

@section('content')
    @include('components.hanging-decor')

    @if (isset($invitation))
        {{-- Konten hanya tampil jika $invitation tersedia --}}
        <div class="min-h-screen bg-gradient-to-br from-pink-400 via-pink-300 to-amber-300 flex flex-col justify-center">
            <div class="w-full max-w-sm mx-auto px-6">
                <div class="text-center mb-6 animate-fade-in">
                    <h1 class="text-xl font-bold text-white animate-fade-down animate-delay-100">Lokasi Acara</h1>
                    <p class="mt-1 text-sm text-gray-200 animate-fade-down animate-delay-200">Ikuti petunjuk di bawah ini</p>
                </div>

                <div
                    class="w-full aspect-video rounded-lg overflow-hidden shadow-lg mb-6 bg-gray-100 animate-fade-in animate-delay-300">

                    {{-- KONDISI UNTUK EMBED MAPS --}}
                    @if (!empty($invitation->google_maps_embed))
                        {!! $invitation->google_maps_embed !!}
                    @else
                        {{-- Fallback jika kode embed kosong --}}
                        <div class="h-full w-full flex items-center justify-center bg-gray-200 p-4">
                            <p class="text-gray-600 text-center text-sm font-medium">
                                🗺️ Peta Lokasi Belum Disediakan. Silakan lihat alamat di bawah.
                            </p>
                        </div>
                    @endif
                </div>

                <div class="animate-fade-in animate-delay-400">
                    @include('invitation.partials.location-info')
                </div>
            </div>

            @include('invitation.partials.navigation')
        </div>
    @else
        {{-- Fallback jika $invitation tidak tersedia sama sekali --}}
        <div class="min-h-screen flex flex-col items-center justify-center text-center p-6 bg-pink-100">
            <h1 class="text-3xl font-bold text-pink-700">Ups! Data Undangan Hilang 😟</h1>
            <p class="mt-4 text-gray-600">
                Informasi lokasi tidak dapat dimuat. Mohon periksa kembali link Anda.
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
            animation: fadeIn 1s ease-in-out forwards;
            opacity: 0;
        }

        .animate-fade-down {
            animation: fadeDown 1s ease-in-out forwards;
            opacity: 0;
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

        @keyframes fadeDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-delay-100 {
            animation-delay: 100ms;
        }

        .animate-delay-200 {
            animation-delay: 200ms;
        }

        .animate-delay-300 {
            animation-delay: 300ms;
        }

        .animate-delay-400 {
            animation-delay: 400ms;
        }
    </style>
@endpush
