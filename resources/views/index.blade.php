@extends('layouts.app')

@section('content')
    @include('components.hanging-decor')
    <div class="px-4 flex flex-col items-center">
        <p class="italic text-6xl font-birthstone">Undangan</p>
        <h1 class="text-2xl font-semibold mt-1 font">Tasmiyah & Aqiqah</h1>

        <!-- Foto anak -->
        <div class="mt-6 w-40 h-40 rounded-full overflow-hidden border-4 border-white shadow-lg">
            <img src="/images/anak.jpg" alt="Foto Anak" class="w-full h-full object-cover">
        </div>

        <h2 class="mt-4 text-xl font-bold">Elena Taruni Prameswari</h2>
        <p class="mt-2 text-sm text-gray-200">Kepada Yth:<br>Bapak/Ibu/Saudara/i</p>
        <p class="mt-1 text-lg font-semibold">Nama Tamu</p>

        <button
            class="mt-4 bg-red-500 hover:bg-red-600 px-6 py-2 rounded-full text-white font-semibold shadow-md transition">
            Buka Undangan
        </button>
    </div>
@endsection
