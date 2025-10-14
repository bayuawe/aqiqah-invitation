@extends('layouts.app')

@section('content')
    @include('components.hanging-decor')
    <div class="w-full max-w-md mx-auto px-4">
        <!-- Title -->
        <div class="text-center pt-16 mb-6 animate-fade-in">
            <h1 class="text-xl font-bold text-white animate-fade-down animate-delay-100">Konfirmasi Kehadiran</h1>
            <p class="mt-1 text-sm text-gray-200 animate-fade-down animate-delay-200">Mohon isi form berikut</p>
        </div>

        @include('invitation.partials.rsvp-alert')
        @include('invitation.partials.rsvp-form')
        @include('invitation.partials.rsvp-list')
    </div>

    <!-- Navigation -->
    @include('invitation.partials.navigation')
@endsection

@push('styles')
    <style>
        .animate-fade-in {
            animation: fadeIn 1s ease-in-out;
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
