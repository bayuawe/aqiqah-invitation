@if ($gifts && count($gifts) > 0)
    <div class="flex flex-col gap-4 animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
        @foreach ($gifts as $gift)
            <div class="bg-white rounded-lg shadow p-4 text-left space-y-2">
                <div class="font-semibold text-pink-500 text-lg">
                    {{ $gift->bank ? $gift->bank->name : '-' }}
                </div>
                <div class="flex items-center justify-between text-gray-800 text-sm">
                    <span>No. Rekening:
                        <span>{{ $gift->account_number }}</span>
                    </span>
                    <button type="button"
                        onclick="navigator.clipboard.writeText('{{ $gift->account_number }}'); this.innerText='Disalin'; setTimeout(()=>this.innerText='Salin',1500)"
                        class="text-pink-600 font-semibold hover:underline active:text-pink-800">
                        Salin
                    </button>
                </div>
                <div class="text-gray-700 text-sm">
                    a.n. {{ $gift->account_name }}
                </div>
            </div>
        @endforeach
    </div>
@else
    <p
        class="text-base text-white text-center leading-relaxed animate-fade-down animate-once animate-duration-1000 animate-ease-in-out">
        Belum ada data hadiah.
    </p>
@endif
