@extends('layouts.app')

@section('content')
    @include('components.hanging-decor')
    <div class="min-h-screen relative">
        <!-- Greeting and Name -->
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

        <!-- Box Info Acara -->
        @include('invitation.partials.event-info')

        <!-- Countdown Realtime -->
        @include('invitation.partials.countdown')

        @include('invitation.partials.navigation')
    </div>
@endsection

@push('scripts')
    @include('invitation.partials.scripts')
@endpush
