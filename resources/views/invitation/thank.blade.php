@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-pink-400 via-pink-300 to-amber-300 flex flex-col justify-center py-12">
        <div class="w-full max-w-sm mx-auto text-center px-4 animate-fade-in">
            @include('invitation.partials.thankyou-message')
        </div>

        <!-- Gallery -->
        @include('invitation.partials.gallery')

        <!-- Navigation -->
        @include('invitation.partials.navigation')
    </div>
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
