@php
    $guideId = 'guide-' . \Illuminate\Support\Str::slug($title ?? uniqid());
@endphp
<div class="bg-sky-50/70 border border-sky-200 rounded-2xl overflow-hidden shadow-xs">
    <button
        type="button"
        onclick="document.getElementById('{{ $guideId }}').classList.toggle('hidden'); this.querySelector('.guide-chevron').classList.toggle('rotate-180');"
        class="w-full px-5 py-3.5 flex items-center justify-between gap-4 text-left hover:bg-sky-100/60 transition-colors cursor-pointer"
    >
        <div class="flex items-center gap-3">
            <span class="h-9 w-9 rounded-xl bg-[#153D46] text-white flex items-center justify-center shrink-0 shadow-xs">
                <i class="fa-solid fa-circle-info"></i>
            </span>
            <div>
                <div class="text-xs font-extrabold text-[#153D46] uppercase tracking-wider">
                    Panduan Fitur: {{ $title }}
                </div>
                <div class="text-xs text-slate-600 mt-0.5">
                    {{ $summary }}
                </div>
            </div>
        </div>
        <div class="flex items-center gap-3 shrink-0">
            @if(!empty($publicUrl))
                <a href="{{ $publicUrl }}" target="_blank" onclick="event.stopPropagation()" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-sky-200 hover:border-[#153D46] text-[11px] font-bold text-[#153D46] transition-colors">
                    <i class="fa-solid fa-arrow-up-right-from-square text-[10px]"></i> Lihat Halaman Publik
                </a>
            @endif
            <span class="text-[11px] font-bold text-slate-500 hidden md:inline">Buka / Tutup</span>
            <i class="fa-solid fa-chevron-down text-[#153D46] text-xs transition-transform duration-200 guide-chevron"></i>
        </div>
    </button>

    <div id="{{ $guideId }}" class="px-5 pb-4 pt-3 border-t border-sky-200/80 bg-white space-y-3 text-xs text-slate-700">
        @if(!empty($steps))
            <div>
                <div class="font-bold text-[#153D46] uppercase tracking-wider text-[11px] mb-1.5">
                    <i class="fa-solid fa-list-check text-emerald-600 mr-1"></i> Cara Mengelola:
                </div>
                <ul class="list-disc pl-5 space-y-1 text-slate-600 leading-relaxed">
                    @foreach($steps as $step)
                        <li>{!! $step !!}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!empty($tips))
            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 flex items-start gap-2.5">
                <i class="fa-solid fa-lightbulb text-amber-500 mt-0.5 shrink-0"></i>
                <div>
                    <strong class="text-amber-800">Tips Penting:</strong> {!! $tips !!}
                </div>
            </div>
        @endif
    </div>
</div>
