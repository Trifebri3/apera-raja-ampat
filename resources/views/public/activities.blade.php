@extends('layouts.public')

@section('title', session('locale', 'en') == 'id' ? 'Aktivitas Pulau, Konservasi & Budaya Tradisional — Dayan Dive Homestay Raja Ampat' : 'Island Activities, Conservation & Culture — Dayan Dive Homestay Raja Ampat')

@section('meta_description', session('locale', 'en') == 'id' ? 'Eksplorasi aktivitas lengkap di Pulau Dayan Raja Ampat: Restorasi terumbu karang spider frame, pengamatan burung Cendrawasih Merah, menganyam noken adat, snorkeling penyu, dan jelajah Pianemo.' : 'Comprehensive island experiences on Dayan Island Raja Ampat: Coral spider frame restoration, Red Bird of Paradise watching in Batanta rainforest, traditional Papuan noken weaving, and Pianemo boat expeditions.')

@section('content')
@php
    $lang = session('locale', 'en');
    $activitiesBg = str_starts_with($settings['activities_image'], 'http') ? $settings['activities_image'] : asset('storage/' . $settings['activities_image']);

    $pillarsMeta = [
        'conservation' => [
            'id' => 'conservation-activities',
            'num' => '01',
            'tag_id' => 'Konservasi Bahari',
            'tag_en' => 'Marine Conservation',
            'title_id' => 'AKSI NYATA RESTORASI TERUMBU KARANG',
            'title_en' => 'CORAL RESTORATION & STEWARDSHIP',
            'desc_id' => 'Pengalaman langsung di mana setiap tamu terlibat menanam fragmen karang dan mengamankan suaka laut Selat Dampier bersama penjaga laut adat.',
            'desc_en' => 'Engage in hands-on conservation—actively assemble reef spider frames, plant mangroves, and patrol customary waters alongside indigenous sea rangers.',
            'bg' => 'bg-white',
            'icon' => 'fa-hands-holding-circle',
        ],
        'birdwatching' => [
            'id' => 'birdwatching-activities',
            'num' => '02',
            'tag_id' => 'Satwa Endemik Papua',
            'tag_en' => 'Endemic Papuan Wildlife',
            'title_id' => 'PENGAMATAN BURUNG CENDRAWASIH & RIMBA',
            'title_en' => 'BIRDWATCHING & RAINFOREST TREKS',
            'desc_id' => 'Menembus kabut pagi hutan hujan Pulau Batanta untuk menyaksikan langsung tarian burung Cendrawasih Merah dan Rangkong Papua di habitat aslinya.',
            'desc_en' => 'Venture into Batanta’s dawn rainforest canopy with indigenous trackers to witness wild Red Birds of Paradise and Papuan Hornbills.',
            'bg' => 'bg-[#FAF8F5]',
            'icon' => 'fa-dove',
        ],
        'culture' => [
            'id' => 'culture-activities',
            'num' => '03',
            'tag_id' => 'Kearifan & Tradisi Adat',
            'tag_en' => 'Indigenous Culture & Craft',
            'title_id' => 'KEGIATAN TRADISIONAL & BUDAYA PESISIR',
            'title_en' => 'TRADITIONAL CRAFTS & ISLAND HERITAGE',
            'desc_id' => 'Belajar menganyam tas Noken bersama mama-mama Papua, memancing tradisional ramah lingkungan, dan mendengarkan kisah adat Sasi Laut di tepi pantai.',
            'desc_en' => 'Learn traditional Noken weaving with Papuan village artisans, join sustainable handline fishing, and share ancestral ocean stories by the shore.',
            'bg' => 'bg-white',
            'icon' => 'fa-people-roof',
        ],
        'safari' => [
            'id' => 'safari-activities',
            'num' => '04',
            'tag_id' => 'Jelajah Laut & Pulau',
            'tag_en' => 'Marine Safaris & Kayaks',
            'title_id' => 'KAYAK LAGUNA & SAFARI KARST RAJA AMPAT',
            'title_en' => 'LAGOON KAYAKING & KARST EXPEDITIONS',
            'desc_id' => 'Dayung kayak tenang melintasi laguna penyu tanpa suara mesin, atau berlayar menuju gugusan pulau karst ikonik Pianemo dan Telaga Bintang.',
            'desc_en' => 'Glide silently by kayak across turtle-rich mangrove lagoons or set out on a full-day boat expedition to iconic Pianemo and Star Lagoon.',
            'bg' => 'bg-[#FAF8F5]',
            'icon' => 'fa-water',
        ],
    ];
@endphp

<!-- 1. Header Banner -->
<section class="relative py-28 lg:py-36 bg-[#153D46] text-white overflow-hidden border-b border-[#0F2C33]">
    <div class="absolute inset-0 bg-cover bg-center transform scale-105 transition-transform duration-1000" style="background-image: url('{{ $activitiesBg }}');"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-[#153D46]/40 to-black/60"></div>

    <div class="relative z-10 max-w-4xl mx-auto px-6 text-center space-y-5">
        <div class="text-[10px] md:text-xs font-semibold tracking-[0.25em] uppercase text-[#D7C7A5]">
            <span>PULAU DAYAN</span> &bull;
            <span>SELAT DAMPIER</span> &bull;
            <span class="text-emerald-400">PENGALAMAN OTENTIK</span>
        </div>

        <h1 class="font-editorial text-4xl sm:text-6xl font-normal tracking-wide uppercase leading-tight text-white drop-shadow-md">
            {{ $lang == 'id' ? $settings['activities_title_id'] : $settings['activities_title_en'] }}
        </h1>

        <p class="text-xs sm:text-sm md:text-base text-slate-100 max-w-2xl mx-auto leading-relaxed font-normal tracking-wide drop-shadow">
            {{ $lang == 'id' ? $settings['activities_desc_id'] : $settings['activities_desc_en'] }}
        </p>

        <div class="pt-2 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="#conservation-activities" class="btn-apera-white w-full sm:w-auto">
                {{ $lang == 'id' ? 'AKSI KONSERVASI' : 'CONSERVATION WORK' }}
            </a>
            <a href="#culture-activities" class="btn-apera-outline w-full sm:w-auto">
                {{ $lang == 'id' ? 'TRADISI & BUDAYA' : 'CULTURE & NATURE' }}
            </a>
        </div>
    </div>
</section>

<!-- 2. Four Activity Pillars Quick Nav -->
<section class="py-16 bg-[#FAF8F5] border-b border-[#D7C7A5]/40 text-[#252B29]">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            @foreach($pillarsMeta as $key => $meta)
                <a href="#{{ $meta['id'] }}" class="p-6 bg-white border border-[#D7C7A5]/40 space-y-2 hover:border-[#153D46] transition-colors block">
                    <i class="fa-solid {{ $meta['icon'] }} text-2xl text-[#153D46]"></i>
                    <h4 class="font-editorial text-sm font-semibold uppercase tracking-wider text-[#153D46]">
                        {{ $lang == 'id' ? $meta['tag_id'] : $meta['tag_en'] }}
                    </h4>
                    <p class="text-[11px] text-slate-600">
                        {{ ($activitiesByPillar[$key] ?? collect())->count() }} {{ $lang == 'id' ? 'Program Aktif' : 'Active Programs' }}
                    </p>
                </a>
            @endforeach
        </div>
    </div>
</section>

<!-- 3. Dynamic Pillar Sections -->
@foreach($pillarsMeta as $pillarKey => $meta)
    @php
        $items = $activitiesByPillar[$pillarKey] ?? collect();
    @endphp
    <section id="{{ $meta['id'] }}" class="py-20 lg:py-24 {{ $meta['bg'] }} border-b border-[#D7C7A5]/40">
        <div class="max-w-7xl mx-auto px-6 space-y-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end border-b border-[#D7C7A5]/40 pb-8">
                <div class="lg:col-span-6 space-y-2">
                    <span class="text-[10px] font-bold tracking-[0.2em] uppercase text-[#527B78] block">
                        {{ $lang == 'id' ? "Pilar {$meta['num']} • {$meta['tag_id']}" : "Pillar {$meta['num']} • {$meta['tag_en']}" }}
                    </span>
                    <h2 class="font-editorial text-3xl sm:text-4xl text-[#153D46] uppercase tracking-wide font-medium leading-tight">
                        {{ $lang == 'id' ? $meta['title_id'] : $meta['title_en'] }}
                    </h2>
                </div>
                <div class="lg:col-span-6">
                    <p class="text-xs sm:text-sm text-[#252B29]/80 leading-relaxed">
                        {{ $lang == 'id' ? $meta['desc_id'] : $meta['desc_en'] }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($items as $act)
                    @php
                        $actTitle = $lang == 'id' ? $act->title_id : $act->title_en;
                        $actSub = $lang == 'id' ? $act->subtitle_id : $act->subtitle_en;
                        $actDesc = $lang == 'id' ? $act->description_id : $act->description_en;
                        $actImpact = $lang == 'id' ? $act->impact_note_id : $act->impact_note_en;
                        $actImg = $act->image
                            ? (str_starts_with($act->image, 'http') ? $act->image : asset('storage/' . $act->image))
                            : 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=800&q=80';
                        $waText = urlencode("Halo Dayan Dive Homestay, saya ingin mengikuti aktivitas: {$actTitle}. Mohon informasi jadwalnya.");
                    @endphp

                    <div class="bg-white border border-[#D7C7A5]/50 overflow-hidden group hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <div class="h-56 overflow-hidden relative bg-slate-100">
                                <img src="{{ $actImg }}" alt="{{ $actTitle }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                                @if($act->best_time)
                                <div class="absolute top-3 right-3 bg-[#153D46]/90 text-white text-[10px] font-bold uppercase tracking-wider px-2.5 py-1">
                                    <i class="fa-regular fa-clock mr-1 text-[#D7C7A5]"></i> {{ $act->best_time }}
                                </div>
                                @endif
                            </div>

                            <div class="p-6 space-y-3">
                                @if($actSub)
                                <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#527B78] block">{{ $actSub }}</span>
                                @endif
                                <h3 class="font-editorial text-xl text-[#153D46] font-semibold uppercase tracking-wide leading-snug">
                                    {{ $actTitle }}
                                </h3>
                                <div class="text-xs text-[#252B29]/80 leading-relaxed space-y-2 [&_img]:rounded-lg [&_img]:my-2 [&_img]:max-w-full [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5">
                                    {!! $actDesc !!}
                                </div>

                                <div class="flex items-center justify-between pt-3 border-t border-[#D7C7A5]/40 text-xs">
                                    <span class="text-slate-600 font-semibold">
                                        <i class="fa-solid fa-hourglass-half text-[#527B78] mr-1"></i> {{ $act->duration }}
                                    </span>
                                    <span class="font-bold text-[#153D46]">
                                        {{ $act->price > 0 ? 'Rp ' . number_format($act->price, 0, ',', '.') : ($lang == 'id' ? 'Gratis / Inklusif' : 'Complimentary') }}
                                    </span>
                                </div>

                                @if($actImpact)
                                <div class="p-2.5 bg-[#F5F2EA] text-[11px] font-semibold text-[#153D46] border-l-2 border-[#527B78]">
                                    <i class="fa-solid fa-leaf text-[#527B78] mr-1"></i> {{ $actImpact }}
                                </div>
                                @endif
                            </div>
                        </div>

                        <div class="px-6 pb-6">
                            <a href="https://wa.me/6281240124494?text={{ $waText }}" target="_blank" class="btn-apera-ocean w-full text-center block text-[10px] py-2.5">
                                <i class="fa-brands fa-whatsapp mr-1.5"></i> {{ $lang == 'id' ? 'Ikuti Aktivitas Ini' : 'Book This Activity' }}
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-10 text-center text-slate-500 text-xs bg-white border border-[#D7C7A5]/40">
                        {{ $lang == 'id' ? 'Belum ada aktivitas pada kategori ini.' : 'No activities added in this pillar yet.' }}
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endforeach
@endsection
