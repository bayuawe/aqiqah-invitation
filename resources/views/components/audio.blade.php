{{-- 1. Elemen Audio (Tidak terlihat) --}}
<audio id="background-music" loop autoplay>
    <source
        src="https://res.cloudinary.com/dsjm9vjh1/video/upload/v1760425812/Maher_Zain_-_Nas_Teshbehlena_Official_Lyric_Video_%D9%85%D8%A7%D9%87%D8%B1_%D8%B2%D9%8A%D9%86_-_%D9%86%D8%A7%D8%B3_%D8%AA%D8%B4%D8%A8%D9%87%D9%84%D9%86%D8%A7_tmubvn.mp4"
        type="audio/mpeg">
    Browser Anda tidak mendukung elemen audio.
</audio>

{{-- 2. Tombol Kontrol (Floating Button, dipindahkan ke KANAN ATAS) --}}
<button id="toggle-music-button"
    class="fixed bottom-16 right-16 z-50 p-3 rounded-full bg-pink-500 text-white shadow-lg transition duration-300">
    {{-- Ikon default: Volume ON --}}
    <svg id="music-on-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
        stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
    </svg>

    {{-- Ikon untuk Volume MUTE --}}
    <svg id="music-off-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
        stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round"
            d="M17.25 9.75 19.5 12m0 0 2.25 2.25M19.5 12l2.25-2.25M19.5 12l-2.25 2.25m-10.5-6 4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
    </svg>

</button>

{{-- 3. Inisialisasi JavaScript (Diperbarui) --}}
@stack('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const audio = document.getElementById('background-music');
        const button = document.getElementById('toggle-music-button');
        const iconOn = document.getElementById('music-on-icon');
        const iconOff = document.getElementById('music-off-icon');
        const muteStorageKey = 'music_is_muted';
        const timeStorageKey = 'music_current_time'; // Kunci baru untuk menyimpan waktu

        // Fungsi untuk update ikon dan status
        const updateUI = (isMuted) => {
            if (isMuted) {
                iconOn.classList.add('hidden');
                iconOff.classList.remove('hidden');
                audio.muted = true;
            } else {
                iconOn.classList.remove('hidden');
                iconOff.classList.add('hidden');
                audio.muted = false;
            }
        };

        // --- 1. MUAT STATUS DAN POSISI DARI LOCAL STORAGE ---

        // Muat status mute
        const isMuted = localStorage.getItem(muteStorageKey) === 'true';
        updateUI(isMuted);

        // Muat posisi waktu lagu
        const savedTime = parseFloat(localStorage.getItem(timeStorageKey));
        if (!isNaN(savedTime) && savedTime > 0) {
            // Atur waktu posisi lagu yang tersimpan
            audio.currentTime = savedTime;
        }

        // Coba play. (Ini akan berjalan dengan waktu yang sudah di-set)
        audio.play().catch(() => {
            console.log('Autoplay diblokir. Musik akan diputar saat interaksi pertama.');
        });

        // --- 2. SIMPAN POSISI SAAT PINDAH HALAMAN/TUTUP BROWSER ---

        // Event listener yang menyimpan currentTime sebelum halaman di-unload (pindah halaman atau tutup)
        window.addEventListener('beforeunload', () => {
            // Hanya simpan currentTime jika lagu sedang dimainkan dan tidak muted
            if (!audio.paused && !audio.muted) {
                localStorage.setItem(timeStorageKey, audio.currentTime);
            }
        });


        // --- 3. LOGIKA TOMBOL (Tidak banyak berubah, hanya menggunakan kunci baru) ---

        // Handler untuk tombol
        button.addEventListener('click', () => {
            const currentMuteStatus = localStorage.getItem(muteStorageKey) === 'true';
            const newMuteStatus = !currentMuteStatus;

            // Simpan status baru ke Local Storage
            localStorage.setItem(muteStorageKey, newMuteStatus);

            // Jika di-mute, simpan currentTime = 0 agar lagu mulai dari awal saat di-unmute
            if (newMuteStatus) {
                localStorage.setItem(timeStorageKey, 0);
            }

            // Update UI dan status audio
            updateUI(newMuteStatus);

            // Jika audio dimainkan secara manual oleh user, pastikan ia berlanjut
            if (!newMuteStatus && audio.paused) {
                audio.play().catch(e => console.error("Gagal putar setelah klik:", e));
            }
        });

        // Penting: Coba putar kembali saat halaman pertama kali dimuat jika belum muted
        if (!isMuted) {
            audio.play().catch(() => {
                // ...
            });
        }
    });
</script>
