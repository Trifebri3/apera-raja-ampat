@php
    $guideId = 'guide-' . \Illuminate\Support\Str::slug($title ?? uniqid());
@endphp
<div class="bg-cyan-950/25 border border-cyan-500/25 rounded-2xl overflow-hidden shadow-sm">
    <button
        type="button"
        onclick="document.getElementById('{{ $guideId }}').classList.toggle('hidden'); this.querySelector('.guide-chevron').classList.toggle('rotate-180');"
        class="w-full px-5 py-3.5 flex items-center justify-between gap-4 text-left hover:bg-cyan-950/35 transition-colors"
    >
        <div class="flex items-center gap-3">
            <span class="h-8 w-8 rounded-xl bg-cyan-400/15 text-cyan-400 flex items-center justify-center shrink-0">
                <i class="fa-solid fa-circle-info"></i>
            </span>
            <div>
                <div class="text-xs font-extrabold text-cyan-300 uppercase tracking-wider">
                    Panduan Fitur: {{ $title }}
                </div>
                <div class="text-xs text-slate-400">
                    {{ $summary }}
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            @if(!empty($publicUrl))
                <a href="{{ $publicUrl }}" target="_blank" onclick="event.stopPropagation()" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-slate-900 border border-slate-700 hover:border-cyan-400 text-[11px] font-bold text-cyan-300 transition-colors">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i> Lihat Halaman Publik
                </a>
            @endif
            <span class="text-[11px] font-bold text-slate-400 hidden md:inline">Buka / Tutup</span>
            <i class="fa-solid fa-chevron-down text-cyan-400 text-xs transition-transform duration-200 guide-chevron"></i>
        </div>
    </button>

    <div id="{{ $guideId }}" class="px-5 pb-4 pt-2 border-t border-cyan-500/15 bg-slate-950/40 space-y-3 text-xs text-slate-300">
        @if(!empty($steps))
            <div>
                <div class="font-bold text-white uppercase tracking-wider text-[11px] mb-1.5">
                    <i class="fa-solid fa-list-check text-cyan-400 mr-1"></i> Cara Mengelola:
                </div>
                <ul class="list-disc pl-5 space-y-1 text-slate-300 leading-relaxed">
                    @foreach($steps as $step)
                        <li>{!! $step !!}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!empty($tips))
            <div class="p-3 rounded-xl bg-amber-500/10 border border-amber-500/20 text-amber-200/95 flex items-start gap-2.5">
                <i class="fa-solid fa-lightbulb text-amber-400 mt-0.5 shrink-0"></i>
                <div>
                    <strong class="text-amber-300">Tips Penting:</strong> {!! $tips !!}
                </div>
            </div>
        @endif
    </div>
</div>
