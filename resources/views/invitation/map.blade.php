@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-pink-400 via-pink-300 to-amber-300 flex flex-col justify-center">
        <div class="w-full max-w-sm mx-auto px-6">
            <!-- Title -->
            <div class="text-center mb-6 animate-fade-in">
                <h1 class="text-xl font-bold text-white animate-fade-down animate-delay-100">Lokasi Acara</h1>
                <p class="mt-1 text-sm text-gray-200 animate-fade-down animate-delay-200">Ikuti petunjuk di bawah ini</p>
            </div>

            <!-- Maps -->
            <div
                class="w-full aspect-video rounded-lg overflow-hidden shadow-lg mb-6 bg-gray-100 animate-fade-in animate-delay-300">
                {!! $invitation->google_maps_embed !!}
            </div>

            <!-- Box Lokasi -->
            <div class="animate-fade-in animate-delay-400">
                @include('invitation.partials.location-info')
            </div>
        </div>

        <!-- Navigation -->
        @include('invitation.partials.navigation')
    </div>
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
