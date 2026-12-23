@php
    $showSnkModal = $this->showSnkModal;
    $activePromo = $this->promos[$this->selectedPromo];
@endphp

<!-- =================================================================== -->
<!-- MODAL POPUP SYARAT & KETENTUAN (S&K) LENGKAP                         -->
<!-- =================================================================== -->
@if ($showSnkModal)
    <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 backdrop-blur-xs p-4">
        <div 
            :class="nightMode 
                ? 'border border-[#e6dec8]/30 bg-[#121513] text-[#f4efe6] shadow-[inset_0_1px_0_0_rgba(255,248,231,0.18),0_25px_70px_rgba(0,0,0,0.95)]' 
                : 'bg-white text-slate-900 shadow-2xl'"
            class="w-full max-w-lg rounded-3xl p-6 sm:p-8 transition-colors duration-300"
        >
            <div :class="nightMode ? 'border-slate-800' : 'border-slate-100'" class="flex items-start justify-between gap-4 border-b pb-4">
                <div>
                    <span class="inline-block rounded-full bg-rose-100 px-3 py-0.5 text-xs font-bold text-rose-600">
                        Diskon {{ $activePromo['discount_percent'] }} • {{ $activePromo['label'] }}
                    </span>
                    <h3 :class="nightMode ? 'text-white' : 'text-slate-900'" class="mt-2 text-lg font-bold">
                        Syarat &amp; Ketentuan Promo ({{ $activePromo['badge'] }})
                    </h3>
                    <p :class="nightMode ? 'text-slate-400' : 'text-slate-500'" class="text-xs mt-0.5">
                        Periode Berlaku: <strong>{{ $activePromo['period'] }}</strong>
                    </p>
                </div>
                <button
                    type="button"
                    wire:click="closeSnkModal"
                    class="rounded-full p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 cursor-pointer"
                >
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div :class="nightMode ? 'text-slate-300' : 'text-slate-600'" class="mt-4 space-y-3 text-sm">
                <p :class="nightMode ? 'text-white' : 'text-slate-800'" class="font-medium">Ketentuan Penggunaan Diskon:</p>
                <ol class="list-decimal space-y-2 pl-5 text-xs sm:text-sm leading-relaxed">
                    @foreach ($activePromo['snk'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ol>
            </div>

            <div :class="nightMode ? 'border-slate-800' : 'border-slate-100'" class="mt-6 flex items-center justify-end gap-3 border-t pt-4">
                <button
                    type="button"
                    wire:click="closeSnkModal"
                    class="rounded-full bg-[#f06464] hover:bg-[#e05252] px-6 py-2.5 text-xs sm:text-sm font-semibold text-white shadow-sm transition cursor-pointer"
                >
                    Mengerti &amp; Tutup
                </button>
            </div>
        </div>
    </div>
@endif
