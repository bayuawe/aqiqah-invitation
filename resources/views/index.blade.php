@extends('layouts.app')

@section('content')
    @include('components.hanging-decor')
    <div class="px-4 h-screen flex flex-col items-center justify-center">
        <p class="italic text-6xl font-birthstone animate-fade-down animate-once animate-duration-1000">Undangan</p>
        <h1 class="text-2xl font-semibold mt-1 font duration-250 animate-fade-down animate-once animate-duration-1000">
            {{ $invitation->title }}</h1>

        <div
            class="mt-6 w-40 h-40 rounded-full overflow-hidden border-4 border-white shadow-lg duration-200 animate-jump-in">
            <img src="{{ $invitation->getFirstMediaUrl('cover', 'medium') }}" alt="Foto {{ $invitation->name }}"
                class="w-full h-full object-cover">
        </div>

        <h2 class="mt-4 text-xl font-bold animate-fade-down animate-once animate-duration-1000">{{ $invitation->name }}</h2>
        <p class="mt-1 text-sm animate-fade-down animate-once animate-duration-1000">
            Kepada Yth. Bapak/Ibu/Saudara/i</p>
        <p class="mt-1 text-lg font-semibold animate-fade-down animate-once animate-duration-1000">
            {{ $guestName ?? 'Tamu Undangan' }}</p>

        <a href="{{ route('invitation.show', ['id' => $invitation->id]) }}"
            class="py-3 px-4 inline-flex items-center gap-x-2 text-sm font-medium rounded-full border border-transparent bg-pink-500 text-white hover:bg-pink-600 focus:outline-hidden focus:bg-pink-600 disabled:opacity-50 disabled:pointer-events-none shadow-md mt-6 animate-fade-down animate-once animate-duration-1000">
            Buka Undangan
        </a>
    </div>
@endsection
