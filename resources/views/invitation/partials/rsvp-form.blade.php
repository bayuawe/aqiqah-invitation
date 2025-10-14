<!-- Form -->
<form action="{{ route('rsvp.store') }}" method="POST"
    class="space-y-2 animate-fade-up animate-duration-800 animate-ease-in-out">
    @csrf
    <div>
        <label for="name" class="block mb-1 text-sm text-white">Nama Tamu</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" required
            class="w-full px-3 py-2 rounded-lg border bg-white border-gray-300 focus:border-white focus:ring-white text-gray-800">
        @error('name')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="group" class="block mb-1 text-sm text-white">Group</label>
        <input type="text" name="group" id="group" value="{{ old('group') }}"
            class="w-full px-3 py-2 rounded-lg border bg-white border-gray-300 focus:border-white focus:ring-white text-gray-800">
        @error('group')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="phone" class="block mb-1 text-sm text-white">No WhatsApp</label>
        <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
            class="w-full px-3 py-2 rounded-lg border bg-white border-gray-300 focus:border-white focus:ring-white text-gray-800">
        @error('phone')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="attendance" class="block mb-1 text-sm text-white">Kehadiran</label>
        <select name="attendance" id="attendance" required
            class="w-full px-3 py-2 rounded-lg border bg-white border-gray-300 focus:border-white focus:ring-white text-gray-800">
            <option value="">Pilih</option>
            <option value="Hadir" {{ old('attendance') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
            <option value="Tidak Hadir" {{ old('attendance') == 'Tidak Hadir' ? 'selected' : '' }}>Tidak Hadir</option>
        </select>
        @error('attendance')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="message" class="block mb-1 text-sm text-white">Komentar atau ucapan</label>
        <textarea name="message" id="message" rows="3"
            class="w-full px-3 py-2 rounded-lg border bg-white border-gray-300 focus:border-white focus:ring-white text-gray-800">{{ old('message') }}</textarea>
        @error('message')
            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit"
        class="w-full py-2 bg-white text-pink-500 rounded-lg font-semibold hover:bg-gray-200 active:bg-gray-300 transition">
        Kirim
    </button>
</form>
