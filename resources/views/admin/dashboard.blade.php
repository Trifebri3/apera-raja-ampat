@extends('layouts.admin')

@section('title', 'Admin Control Panel - Dayan Dive Homestay')

@section('content')
@php
    $lang = session('locale', 'id');
@endphp

<div class="space-y-8 text-slate-200">
    
    <!-- Top banner -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border-b border-slate-800 pb-6">
        <div>
            <span class="text-xs font-bold text-cyan-400 uppercase tracking-widest">
                Dayan Dive Homestay Management System
            </span>
            <h2 class="text-2xl md:text-3xl font-extrabold text-white mt-1 tracking-tight">
                Admin Control Panel
            </h2>
            <p class="text-xs text-slate-400 mt-1">
                Authorized as: <span class="font-bold text-cyan-400">{{ session('admin_user') }}</span>
            </p>
        </div>

        <a href="{{ route('admin.logout') }}" class="px-3.5 py-1.5 border border-slate-800 hover:border-slate-700 text-slate-300 hover:text-white rounded-lg text-xs font-bold transition-all flex items-center gap-1.5 shadow-sm bg-slate-900">
            <i class="fa-solid fa-right-from-bracket"></i> Sign Out
        </a>
    </div>

    @if(session('admin_success'))
    <div class="bg-emerald-950/40 border border-emerald-850 text-emerald-400 p-4 rounded-xl text-xs flex items-center gap-2 max-w-xl mx-auto shadow-sm">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('admin_success') }}</span>
    </div>
    @endif

    @if ($errors->any())
    <div class="bg-rose-950/40 border border-rose-850 text-rose-400 p-4 rounded-xl text-xs max-w-xl mx-auto space-y-1 shadow-sm">
        <div class="font-bold"><i class="fa-solid fa-triangle-exclamation"></i> Please fix the following errors:</div>
        <ul class="list-disc pl-4 space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Content Panels -->
    <div class="space-y-6">

        <!-- 1. MANAGE OUR TEAM TAB -->
        <div id="panel-tab-team" class="space-y-6">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-users text-cyan-400"></i> Manage Our Team
                    </h3>
                    <p class="text-xs text-slate-400">Configure members displayed on the about page</p>
                </div>
                <button onclick="openModal('modal-add-team')" class="px-3 py-1.5 bg-cyan-400 hover:bg-cyan-500 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-md flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i> Add Member
                </button>
            </div>

            <!-- Table Indexing -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                            <th class="py-4 px-5 w-20">Photo</th>
                            <th class="py-4 px-5">Name</th>
                            <th class="py-4 px-5">Role (ID / EN)</th>
                            <th class="py-4 px-5 w-24 text-center">Order</th>
                            <th class="py-4 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 font-medium">
                        @forelse($team as $member)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-4 px-5">
                                @if($member->image)
                                    <img src="{{ str_starts_with($member->image, 'http') ? $member->image : asset('storage/' . $member->image) }}" class="h-10 w-10 object-cover rounded-full border border-slate-800">
                                @else
                                    <div class="h-10 w-10 rounded-full bg-slate-800 flex items-center justify-center text-slate-505"><i class="fa-solid fa-user"></i></div>
                                @endif
                            </td>
                            <td class="py-4 px-5 font-bold text-white text-base">{{ $member->name }}</td>
                            <td class="py-4 px-5">
                                <div class="text-slate-200 font-semibold">{{ $member->role_id }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">{{ $member->role_en }}</div>
                            </td>
                            <td class="py-4 px-5 text-center text-slate-300 font-bold">{{ $member->order_weight }}</td>
                            <td class="py-4 px-5 text-right space-x-2.5">
                                <button onclick="showTeamMember({{ json_encode($member) }})" class="p-1 text-cyan-400 hover:text-cyan-300" title="Show Details"><i class="fa-solid fa-eye text-base"></i></button>
                                <button onclick="editTeamMember({{ json_encode($member) }})" class="p-1 text-amber-400 hover:text-amber-300" title="Edit"><i class="fa-solid fa-pen text-base"></i></button>
                                <form action="{{ route('admin.team.delete', $member->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this team member?')">
                                    @csrf
                                    <button type="submit" class="p-1 text-rose-500 hover:text-rose-400" title="Delete"><i class="fa-solid fa-trash text-base"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-slate-500 text-sm">No team members registered yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>
                {{ $team->appends(request()->query())->links() }}
            </div>
        </div>

        <!-- 2. CONSERVATION AREAS TAB -->
        <div id="panel-tab-conservation" class="hidden space-y-6">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-draw-polygon text-cyan-400"></i> Conservation Areas (GPS & Zones)
                    </h3>
                    <p class="text-xs text-slate-400">Configure point markers and custom colored zones on the conservation page</p>
                </div>
                <button onclick="openModal('modal-add-area'); initAddAreaMap();" class="px-3 py-1.5 bg-cyan-400 hover:bg-cyan-500 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-md flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i> Add Area
                </button>
            </div>

            <!-- Table Indexing -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                            <th class="py-4 px-5">Location Name</th>
                            <th class="py-4 px-5 w-48">GPS Center Coordinates</th>
                            <th class="py-4 px-5 w-32">Health</th>
                            <th class="py-4 px-5 w-44">Biodiversity / Carbon</th>
                            <th class="py-4 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 font-medium">
                        @forelse($areas as $area)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-4 px-5 font-bold text-white text-base">{{ $area->location_name_id }}</td>
                            <td class="py-4 px-5 font-semibold text-cyan-400 text-sm">
                                Lat: {{ number_format($area->latitude, 6) }}<br>
                                Lng: {{ number_format($area->longitude, 6) }}
                            </td>
                            <td class="py-4 px-5">
                                @if($area->health_status === 'good')
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold bg-emerald-955/30 border border-emerald-500/30 text-emerald-400 uppercase tracking-wider">Good</span>
                                @elseif($area->health_status === 'warning')
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold bg-amber-955/30 border border-amber-500/30 text-amber-400 uppercase tracking-wider">Attention</span>
                                @else
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold bg-rose-955/30 border border-rose-500/30 text-rose-400 uppercase tracking-wider">Critical</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-sm">
                                <div class="font-semibold text-slate-200">Bio Index: {{ $area->biodiversity_index }}/10</div>
                                <div class="text-xs text-slate-400 mt-0.5">Carbon: {{ $area->carbon_stock }} t</div>
                            </td>
                            <td class="py-4 px-5 text-right space-x-2.5">
                                <button onclick="showConservationArea({{ json_encode($area) }})" class="p-1 text-cyan-400 hover:text-cyan-300" title="Show Details"><i class="fa-solid fa-eye text-base"></i></button>
                                <button onclick="editConservationArea({{ json_encode($area) }})" class="p-1 text-amber-400 hover:text-amber-300" title="Edit"><i class="fa-solid fa-pen text-base"></i></button>
                                <form action="{{ route('admin.area.delete', $area->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this conservation area?')">
                                    @csrf
                                    <button type="submit" class="p-1 text-rose-500 hover:text-rose-400" title="Delete"><i class="fa-solid fa-trash text-base"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-slate-500 text-sm">No conservation areas registered yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>
                {{ $areas->appends(request()->query())->links() }}
            </div>
        </div>

        <!-- 3. TOUR & DIVE PACKAGES TAB -->
        <div id="panel-tab-packages" class="hidden space-y-6">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-compass text-cyan-400"></i> Tour & Dive Packages
                    </h3>
                    <p class="text-xs text-slate-400">Configure available tourism experiences and packages</p>
                </div>
                <button onclick="openModal('modal-add-package')" class="px-3 py-1.5 bg-cyan-400 hover:bg-cyan-500 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-md flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i> Add Package
                </button>
            </div>

            <!-- Table Indexing -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                            <th class="py-4 px-5">Title</th>
                            <th class="py-4 px-5 w-36">Category</th>
                            <th class="py-4 px-5 w-32">Price</th>
                            <th class="py-4 px-5 w-32">Duration</th>
                            <th class="py-4 px-5 w-32">CO2 Offset</th>
                            <th class="py-4 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 font-medium">
                        @foreach($packages as $pkg)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-4 px-5 font-bold text-white text-base">{{ $pkg->title }}</td>
                            <td class="py-4 px-5 uppercase text-cyan-400 text-xs font-semibold tracking-wider">{{ $pkg->category }}</td>
                            <td class="py-4 px-5 font-semibold text-slate-200">Rp {{ number_format($pkg->price, 0, ',', '.') }}</td>
                            <td class="py-4 px-5 text-slate-300 text-sm">{{ $pkg->duration }}</td>
                            <td class="py-4 px-5 text-emerald-450 font-extrabold text-sm"><i class="fa-solid fa-leaf mr-0.5"></i> {{ $pkg->carbon_offset_estimate }} kg</td>
                            <td class="py-4 px-5 text-right space-x-2.5">
                                <button onclick="showPackage({{ json_encode($pkg) }})" class="p-1 text-cyan-400 hover:text-cyan-300" title="Show Details"><i class="fa-solid fa-eye text-base"></i></button>
                                <button onclick="editPackage({{ json_encode($pkg) }})" class="p-1 text-amber-400 hover:text-amber-300" title="Edit"><i class="fa-solid fa-pen text-base"></i></button>
                                <form action="{{ route('admin.package.delete', $pkg->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this package?')">
                                    @csrf
                                    <button type="submit" class="p-1 text-rose-500 hover:text-rose-400" title="Delete"><i class="fa-solid fa-trash text-base"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>
                {{ $packages->appends(request()->query())->links() }}
            </div>
        </div>

        <!-- 4. EDUCATIONAL ARTICLES TAB -->
        <div id="panel-tab-articles" class="hidden space-y-6">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-book-open text-cyan-400"></i> Educational Articles
                    </h3>
                    <p class="text-xs text-slate-400">Configure articles posted to the education hub</p>
                </div>
                <button onclick="openModal('modal-add-article')" class="px-3 py-1.5 bg-cyan-400 hover:bg-cyan-500 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-md flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i> Write Article
                </button>
            </div>

            <!-- Table Indexing -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                            <th class="py-4 px-5">Title</th>
                            <th class="py-4 px-5 w-44">Category</th>
                            <th class="py-4 px-5 w-48">Author</th>
                            <th class="py-4 px-5 w-32">Read Duration</th>
                            <th class="py-4 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 font-medium">
                        @foreach($articles as $art)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-4 px-5 font-bold text-white text-base">{{ $art->title }}</td>
                            <td class="py-4 px-5 text-slate-200 text-sm">{{ $art->category }}</td>
                            <td class="py-4 px-5 text-slate-300 text-sm">{{ $art->author }}</td>
                            <td class="py-4 px-5 text-slate-400 text-sm">{{ $art->read_time }}</td>
                            <td class="py-4 px-5 text-right space-x-2.5">
                                <button onclick="showArticle({{ json_encode($art) }})" class="p-1 text-cyan-400 hover:text-cyan-300" title="Show Details"><i class="fa-solid fa-eye text-base"></i></button>
                                <button onclick="editArticle({{ json_encode($art) }})" class="p-1 text-amber-400 hover:text-amber-300" title="Edit"><i class="fa-solid fa-pen text-base"></i></button>
                                <form action="{{ route('admin.article.delete', $art->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this article?')">
                                    @csrf
                                    <button type="submit" class="p-1 text-rose-500 hover:text-rose-400" title="Delete"><i class="fa-solid fa-trash text-base"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>
                {{ $articles->appends(request()->query())->links() }}
            </div>
        </div>

        <!-- 5. MANAGE MAP SPOTS TAB -->
        <div id="panel-tab-spots" class="hidden space-y-6">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-map-location-dot text-cyan-400"></i> Manage Map Spots (Leaflet GIS)
                    </h3>
                    <p class="text-xs text-slate-400">Configure interactive markers on the eco-map</p>
                </div>
                <button onclick="openModal('modal-add-spot')" class="px-3 py-1.5 bg-cyan-400 hover:bg-cyan-500 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-md flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i> Add Map Spot
                </button>
            </div>

            <!-- Table Indexing -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                            <th class="py-4 px-5">Spot Name</th>
                            <th class="py-4 px-5 w-44">Category</th>
                            <th class="py-4 px-5 w-64">GPS Coordinates</th>
                            <th class="py-4 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 font-medium">
                        @foreach($spots as $spot)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-4 px-5 font-bold text-white text-base">{{ $spot->name }}</td>
                            <td class="py-4 px-5 uppercase text-cyan-400 text-xs font-semibold tracking-wider">{{ $spot->category }}</td>
                            <td class="py-4 px-5 text-slate-300 font-mono text-sm">Lat: {{ number_format($spot->latitude, 6) }}, Lng: {{ number_format($spot->longitude, 6) }}</td>
                            <td class="py-4 px-5 text-right space-x-2.5">
                                <button onclick="showSpot({{ json_encode($spot) }})" class="p-1 text-cyan-400 hover:text-cyan-300" title="Show Details"><i class="fa-solid fa-eye text-base"></i></button>
                                <button onclick="editSpot({{ json_encode($spot) }})" class="p-1 text-amber-400 hover:text-amber-300" title="Edit"><i class="fa-solid fa-pen text-base"></i></button>
                                <form action="{{ route('admin.spot.delete', $spot->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this map spot?')">
                                    @csrf
                                    <button type="submit" class="p-1 text-rose-500 hover:text-rose-400" title="Delete"><i class="fa-solid fa-trash text-base"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>
                {{ $spots->appends(request()->query())->links() }}
            </div>
        </div>

        <!-- 6. MANAGE HOMEPAGE TAB -->
        <div id="panel-tab-homepage" class="hidden space-y-6">
            <div class="border-b border-slate-800 pb-3">
                <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                    <i class="fa-solid fa-window-maximize text-cyan-400"></i> Manage Homepage Content
                </h3>
                <p class="text-xs text-slate-400">Modify dynamic texts and story banners on the main front page</p>
            </div>

            <div class="bg-slate-900 border border-slate-800 p-6 rounded-2xl shadow-sm space-y-6 max-w-4xl">
                <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-8 text-sm">
                    @csrf
                    
                    <!-- SECTION 1: HOMEPAGE SETTINGS -->
                    <div class="space-y-4">
                        <h4 class="text-sm font-bold text-cyan-400 border-b border-slate-800 pb-2 uppercase tracking-wider">1. Homepage Settings</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Hero Title (Indonesian)</label>
                                <input type="text" name="hero_title_id" value="{{ $settings['hero_title_id'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Hero Title (English)</label>
                                <input type="text" name="hero_title_en" value="{{ $settings['hero_title_en'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Hero Description (Indonesian)</label>
                                <textarea name="hero_desc_id" rows="3" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['hero_desc_id'] }}</textarea>
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Hero Description (English)</label>
                                <textarea name="hero_desc_en" rows="3" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['hero_desc_en'] }}</textarea>
                            </div>
                        </div>

                        <div>
                            <label class="font-bold text-slate-400 block mb-1 text-xs">Hero Background YouTube Video ID (e.g. A6rSeLzvClg)</label>
                            <input type="text" name="hero_youtube_id" value="{{ $settings['hero_youtube_id'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 border-t border-slate-850 pt-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Story Title (Indonesian)</label>
                                <input type="text" name="story_title_id" value="{{ $settings['story_title_id'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Story Title (English)</label>
                                <input type="text" name="story_title_en" value="{{ $settings['story_title_en'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Story Description (Indonesian)</label>
                                <textarea name="story_desc_id" rows="4" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['story_desc_id'] }}</textarea>
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Story Description (English)</label>
                                <textarea name="story_desc_en" rows="4" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['story_desc_en'] }}</textarea>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="font-bold text-slate-400 block text-xs">Story Section Banner Image (Max 2MB. Dynamic file scaling enabled.)</label>
                            <div class="flex items-center gap-4">
                                @if($settings['story_image'])
                                    <div class="h-20 w-32 border border-slate-800 rounded-lg overflow-hidden shrink-0 bg-slate-950">
                                        <img src="{{ str_starts_with($settings['story_image'], 'http') ? $settings['story_image'] : asset('storage/' . $settings['story_image']) }}" class="h-full w-full object-cover">
                                    </div>
                                @endif
                                <input type="file" name="story_image" accept="image/*" class="text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 2: ABOUT US PAGE SETTINGS -->
                    <div class="space-y-4 border-t border-slate-800 pt-6">
                        <h4 class="text-sm font-bold text-cyan-400 border-b border-slate-800 pb-2 uppercase tracking-wider">2. About Us (Tentang) Page Settings</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">About Page Title (Indonesian)</label>
                                <input type="text" name="about_title_id" value="{{ $settings['about_title_id'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">About Page Title (English)</label>
                                <input type="text" name="about_title_en" value="{{ $settings['about_title_en'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">About Page Description (Indonesian)</label>
                                <textarea name="about_desc_id" rows="3" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['about_desc_id'] }}</textarea>
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">About Page Description (English)</label>
                                <textarea name="about_desc_en" rows="3" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['about_desc_en'] }}</textarea>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="font-bold text-slate-400 block text-xs">About Page Banner Image (Max 2MB)</label>
                            <div class="flex items-center gap-4">
                                @if($settings['about_image'])
                                    <div class="h-20 w-32 border border-slate-800 rounded-lg overflow-hidden shrink-0 bg-slate-950">
                                        <img src="{{ str_starts_with($settings['about_image'], 'http') ? $settings['about_image'] : asset('storage/' . $settings['about_image']) }}" class="h-full w-full object-cover">
                                    </div>
                                @endif
                                <input type="file" name="about_image" accept="image/*" class="text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: CONSERVATION PAGE SETTINGS -->
                    <div class="space-y-4 border-t border-slate-800 pt-6">
                        <h4 class="text-sm font-bold text-cyan-400 border-b border-slate-800 pb-2 uppercase tracking-wider">3. Conservation Page Settings</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Conservation Title (Indonesian)</label>
                                <input type="text" name="conservation_title_id" value="{{ $settings['conservation_title_id'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Conservation Title (English)</label>
                                <input type="text" name="conservation_title_en" value="{{ $settings['conservation_title_en'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Conservation Description (Indonesian)</label>
                                <textarea name="conservation_desc_id" rows="3" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['conservation_desc_id'] }}</textarea>
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Conservation Description (English)</label>
                                <textarea name="conservation_desc_en" rows="3" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['conservation_desc_en'] }}</textarea>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="font-bold text-slate-400 block text-xs">Conservation Page Banner Image (Max 2MB)</label>
                            <div class="flex items-center gap-4">
                                @if($settings['conservation_image'])
                                    <div class="h-20 w-32 border border-slate-800 rounded-lg overflow-hidden shrink-0 bg-slate-950">
                                        <img src="{{ str_starts_with($settings['conservation_image'], 'http') ? $settings['conservation_image'] : asset('storage/' . $settings['conservation_image']) }}" class="h-full w-full object-cover">
                                    </div>
                                @endif
                                <input type="file" name="conservation_image" accept="image/*" class="text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 4: ECO-COMMERCE UMKM PAGE SETTINGS -->
                    <div class="space-y-4 border-t border-slate-800 pt-6">
                        <h4 class="text-sm font-bold text-cyan-400 border-b border-slate-800 pb-2 uppercase tracking-wider">4. Eco-Commerce UMKM Page Settings</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Commerce Title (Indonesian)</label>
                                <input type="text" name="commerce_title_id" value="{{ $settings['commerce_title_id'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Commerce Title (English)</label>
                                <input type="text" name="commerce_title_en" value="{{ $settings['commerce_title_en'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Commerce Description (Indonesian)</label>
                                <textarea name="commerce_desc_id" rows="3" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['commerce_desc_id'] }}</textarea>
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Commerce Description (English)</label>
                                <textarea name="commerce_desc_en" rows="3" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['commerce_desc_en'] }}</textarea>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="font-bold text-slate-400 block text-xs">Commerce Page Banner Image (Max 2MB)</label>
                            <div class="flex items-center gap-4">
                                @if($settings['commerce_image'])
                                    <div class="h-20 w-32 border border-slate-800 rounded-lg overflow-hidden shrink-0 bg-slate-950">
                                        <img src="{{ str_starts_with($settings['commerce_image'], 'http') ? $settings['commerce_image'] : asset('storage/' . $settings['commerce_image']) }}" class="h-full w-full object-cover">
                                    </div>
                                @endif
                                <input type="file" name="commerce_image" accept="image/*" class="text-sm">
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 5: GALLERY PAGE SETTINGS -->
                    <div class="space-y-4 border-t border-slate-800 pt-6">
                        <h4 class="text-sm font-bold text-cyan-400 border-b border-slate-800 pb-2 uppercase tracking-wider">5. Photo Gallery Page Settings</h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Gallery Title (Indonesian)</label>
                                <input type="text" name="gallery_title_id" value="{{ $settings['gallery_title_id'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Gallery Title (English)</label>
                                <input type="text" name="gallery_title_en" value="{{ $settings['gallery_title_en'] }}" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Gallery Description (Indonesian)</label>
                                <textarea name="gallery_desc_id" rows="3" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['gallery_desc_id'] }}</textarea>
                            </div>
                            <div>
                                <label class="font-bold text-slate-400 block mb-1 text-xs">Gallery Description (English)</label>
                                <textarea name="gallery_desc_en" rows="3" required class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 text-slate-200 rounded-xl text-sm focus:outline-none focus:border-cyan-400">{{ $settings['gallery_desc_en'] }}</textarea>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <label class="font-bold text-slate-400 block text-xs">Gallery Page Banner Image (Max 2MB)</label>
                            <div class="flex items-center gap-4">
                                @if($settings['gallery_image'])
                                    <div class="h-20 w-32 border border-slate-800 rounded-lg overflow-hidden shrink-0 bg-slate-950">
                                        <img src="{{ str_starts_with($settings['gallery_image'], 'http') ? $settings['gallery_image'] : asset('storage/' . $settings['gallery_image']) }}" class="h-full w-full object-cover">
                                    </div>
                                @endif
                                <input type="file" name="gallery_image" accept="image/*" class="text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-800">
                        <button type="submit" class="px-6 py-3.5 bg-cyan-400 hover:bg-cyan-500 text-slate-950 font-bold uppercase tracking-wider rounded-xl text-sm shadow-lg transition-all">
                            <i class="fa-solid fa-save mr-1"></i> Save Site Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- 7. APPROVE CERTIFICATES TAB -->
        <div id="panel-tab-bookings" class="hidden space-y-6">
            <div class="border-b border-slate-800 pb-3">
                <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                    <i class="fa-solid fa-file-signature text-cyan-400"></i> Ecotourism Bookings & Certificate Approvals
                </h3>
                <p class="text-xs text-slate-400">Review guest registrations, carbon offset calculations, and issue verification certificates</p>
            </div>

            <!-- Table Indexing -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                            <th class="py-4 px-5 w-32">Booking ID</th>
                            <th class="py-4 px-5">Guest Details</th>
                            <th class="py-4 px-5">Activity / Package</th>
                            <th class="py-4 px-5 w-28 text-center">Offset</th>
                            <th class="py-4 px-5 w-36">Status</th>
                            <th class="py-4 px-5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 font-medium">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-4 px-5 font-bold text-slate-400 text-sm">#DB-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-4 px-5">
                                <div class="font-bold text-white text-base">{{ $booking->guest_name }}</div>
                                <div class="text-xs text-slate-300 mt-0.5">{{ $booking->guest_email }}</div>
                                <div class="text-xs text-slate-400">{{ $booking->guest_phone }}</div>
                            </td>
                            <td class="py-4 px-5">
                                <div class="font-semibold text-slate-200 text-sm">{{ $booking->experience->title ?? 'Activity' }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">Date: {{ date('d M Y', strtotime($booking->booking_date)) }} | {{ $booking->participants }} guests</div>
                            </td>
                            <td class="py-4 px-5 text-center text-emerald-450 font-extrabold text-sm"><i class="fa-solid fa-leaf mr-0.5"></i>{{ $booking->carbon_offset_amount }} kg</td>
                            <td class="py-4 px-5">
                                @if($booking->certificate_status === 'approved')
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold bg-emerald-955/30 border border-emerald-500/30 text-emerald-400 inline-block uppercase tracking-wider">Approved</span>
                                    <div class="text-xs text-slate-400 mt-1 font-mono font-bold">{{ $booking->certificate_code }}</div>
                                @else
                                    <span class="px-3 py-1 rounded-lg text-[10px] font-bold bg-amber-955/30 border border-amber-500/30 text-amber-400 inline-block uppercase tracking-wider">Pending</span>
                                @endif
                            </td>
                            <td class="py-4 px-5 text-right">
                                @if($booking->certificate_status !== 'approved')
                                    <form action="{{ route('admin.bookings.approve-certificate', $booking->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-2 bg-emerald-650 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-sm flex items-center gap-1">
                                            <i class="fa-solid fa-check"></i> Approve Cert
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-emerald-400 font-bold"><i class="fa-solid fa-check-double mr-0.5"></i> Issued</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-500 text-sm">No bookings registered yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>
                {{ $bookings->appends(request()->query())->links() }}
            </div>
        </div>

        <!-- 8. PHOTO GALLERY TAB -->
        <div id="panel-tab-gallery" class="hidden space-y-6">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-images text-cyan-400"></i> Photo Gallery
                    </h3>
                    <p class="text-xs text-slate-400">Configure photo gallery items rendered on the public gallery page</p>
                </div>
                <button onclick="openModal('modal-add-gallery')" class="px-3 py-1.5 bg-cyan-400 hover:bg-cyan-500 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-md flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i> Add Gallery Photo
                </button>
            </div>

            <!-- Table Indexing -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                            <th class="py-4 px-5 w-20">Photo</th>
                            <th class="py-4 px-5">Title (ID / EN)</th>
                            <th class="py-4 px-5">Description (ID / EN)</th>
                            <th class="py-4 px-5 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 font-medium">
                        @forelse($gallery as $item)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-4 px-5">
                                @if($item->image)
                                    <img src="{{ str_starts_with($item->image, 'http') ? $item->image : asset('storage/' . $item->image) }}" class="h-10 w-16 object-cover rounded border border-slate-800">
                                @else
                                    <div class="h-10 w-16 rounded bg-slate-800 flex items-center justify-center text-slate-505"><i class="fa-solid fa-image"></i></div>
                                @endif
                            </td>
                            <td class="py-4 px-5 font-bold text-white text-base">
                                <div class="text-slate-200 font-bold">{{ $item->title_id }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">{{ $item->title_en }}</div>
                            </td>
                            <td class="py-4 px-5">
                                <div class="text-slate-200 text-sm">{{ $item->description_id ?? '-' }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">{{ $item->description_en ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-5 text-right space-x-2.5">
                                <button onclick="showGalleryItem({{ json_encode($item) }})" class="p-1 text-cyan-400 hover:text-cyan-300" title="Show Details"><i class="fa-solid fa-eye text-base"></i></button>
                                <button onclick="editGalleryItem({{ json_encode($item) }})" class="p-1 text-amber-400 hover:text-amber-300" title="Edit"><i class="fa-solid fa-pen text-base"></i></button>
                                <form action="{{ route('admin.gallery.delete', $item->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this gallery photo?')">
                                    @csrf
                                    <button type="submit" class="p-1 text-rose-500 hover:text-rose-400" title="Delete"><i class="fa-solid fa-trash text-base"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-slate-500 text-sm">No gallery photos uploaded yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>
                {{ $gallery->appends(request()->query())->links() }}
            </div>
        </div>

        <!-- 9. ECO-COMMERCE UMKM PRODUCTS TAB -->
        <div id="panel-tab-products" class="hidden space-y-6">
            <div class="flex items-center justify-between border-b border-slate-800 pb-3">
                <div>
                    <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-store text-cyan-400"></i> Eco-Commerce UMKM Products
                    </h3>
                    <p class="text-xs text-slate-400">Configure local crafts and products sold in the marketplace</p>
                </div>
                <button onclick="openModal('modal-add-product')" class="px-3 py-1.5 bg-cyan-400 hover:bg-cyan-500 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-md flex items-center gap-1">
                    <i class="fa-solid fa-plus"></i> Add Product
                </button>
            </div>

            <!-- Table Indexing -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                            <th class="py-4 px-5 w-20">Photo</th>
                            <th class="py-4 px-5">Product Name</th>
                            <th class="py-4 px-5">Merchant Name</th>
                            <th class="py-4 px-5 w-32">Price</th>
                            <th class="py-4 px-5 w-24 text-center">Stock</th>
                            <th class="py-4 px-5 text-right font-bold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800 font-medium">
                        @forelse($products as $product)
                        <tr class="hover:bg-slate-800/30 transition-colors">
                            <td class="py-4 px-5">
                                @if($product->image)
                                    <img src="{{ str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image) }}" class="h-10 w-16 object-cover rounded border border-slate-800">
                                @else
                                    <div class="h-10 w-16 rounded bg-slate-800 flex items-center justify-center text-slate-505"><i class="fa-solid fa-box"></i></div>
                                @endif
                            </td>
                            <td class="py-4 px-5 font-bold text-white text-base">
                                {{ $product->name }}
                            </td>
                            <td class="py-4 px-5 text-slate-300 font-semibold text-sm">
                                <div>{{ $product->merchant_name }}</div>
                                <div class="text-xs text-slate-400 font-mono mt-0.5">{{ $product->phone_number }}</div>
                            </td>
                            <td class="py-4 px-5 font-semibold text-slate-200">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-5 text-center text-slate-300 font-bold">
                                {{ $product->stock }}
                            </td>
                            <td class="py-4 px-5 text-right space-x-2.5">
                                <button onclick="showProduct({{ json_encode($product) }})" class="p-1 text-cyan-400 hover:text-cyan-300" title="Show Details"><i class="fa-solid fa-eye text-base"></i></button>
                                <button onclick="editProduct({{ json_encode($product) }})" class="p-1 text-amber-400 hover:text-amber-300" title="Edit"><i class="fa-solid fa-pen text-base"></i></button>
                                <form action="{{ route('admin.product.delete', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    <button type="submit" class="p-1 text-rose-500 hover:text-rose-400" title="Delete"><i class="fa-solid fa-trash text-base"></i></button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-slate-500 text-sm">No products added yet.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>

    </div>
</div>

<!-- =========================================================================
     MODAL OVERLAYS (Light background modals for maximum legibility)
     ========================================================================= -->

<!-- 1. TEAM MODALS -->
<!-- Add Team Modal -->
<div id="modal-add-team" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-add-team')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-user-plus text-cyan-400"></i> Add New Team Member</h3>
        
        <form action="{{ route('admin.team.add') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-400 block mb-1">Full Name</label>
                <input type="text" name="name" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Photo Upload (Max 2MB)</label>
                <input type="file" name="image" required accept="image/*" class="w-full text-slate-300">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Role (Indonesian)</label>
                    <input type="text" name="role_id" required placeholder="Kepala Konservasi" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Role (English)</label>
                    <input type="text" name="role_en" required placeholder="Head of Conservation" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Bio Description (Indonesian)</label>
                <textarea name="bio_id" rows="2" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400"></textarea>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Bio Description (English)</label>
                <textarea name="bio_en" rows="2" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400"></textarea>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Display Sort Weight</label>
                <input type="number" name="order_weight" value="0" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-add-team')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Save Member</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Team Modal -->
<div id="modal-edit-team" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-edit-team')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-user-pen text-cyan-400"></i> Edit Team Member</h3>
        
        <form id="form-edit-team" action="" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-400 block mb-1">Full Name</label>
                <input type="text" name="name" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-team-name">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Role (Indonesian)</label>
                    <input type="text" name="role_id" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-team-role-id">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Role (English)</label>
                    <input type="text" name="role_en" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-team-role-en">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Bio Description (Indonesian)</label>
                <textarea name="bio_id" rows="2" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-team-bio-id"></textarea>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Bio Description (English)</label>
                <textarea name="bio_en" rows="2" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-team-bio-en"></textarea>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Display Sort Weight</label>
                <input type="number" name="order_weight" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-team-weight">
            </div>
            <div class="border-t border-slate-800 pt-3 flex items-center gap-4">
                <img id="preview-edit-team-img" src="" class="h-12 w-12 object-cover rounded-full border border-slate-850">
                <div class="flex-grow">
                    <label class="font-bold text-slate-400 block mb-1">Replace Photo (Max 2MB)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-slate-300">
                </div>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-edit-team')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Update Member</button>
            </div>
        </form>
    </div>
</div>

<!-- Show Team Modal -->
<div id="modal-show-team" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-5 text-slate-200 relative">
        <button onclick="closeModal('modal-show-team')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-id-card text-cyan-400"></i> Member Details</h3>
        
        <div class="flex flex-col items-center text-center space-y-4">
            <img id="show-team-img" src="" class="h-24 w-24 object-cover rounded-full border-2 border-cyan-400/30 bg-slate-950 shadow-inner">
            <div>
                <h4 id="show-team-name" class="text-base font-extrabold text-white">Name</h4>
                <div id="show-team-role-id" class="text-xs text-cyan-400 font-bold mt-0.5">Role (ID)</div>
                <div id="show-team-role-en" class="text-[10px] text-slate-400 font-bold">Role (EN)</div>
            </div>
        </div>

        <div class="space-y-3.5 text-xs border-t border-slate-800 pt-4">
            <div>
                <span class="text-slate-400 font-bold block">Bio Description (Indonesian)</span>
                <p id="show-team-bio-id" class="text-slate-300 mt-1 italic leading-relaxed"></p>
            </div>
            <div>
                <span class="text-slate-400 font-bold block">Bio Description (English)</span>
                <p id="show-team-bio-en" class="text-slate-300 mt-1 italic leading-relaxed"></p>
            </div>
            <div class="flex justify-between text-[11px] bg-slate-950 p-2.5 rounded border border-slate-800">
                <span class="font-bold text-slate-400">Sort Weight:</span>
                <span id="show-team-weight" class="font-extrabold text-cyan-400">0</span>
            </div>
        </div>
        <div class="pt-1 flex justify-end">
            <button onclick="closeModal('modal-show-team')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold text-xs uppercase">Close</button>
        </div>
    </div>
</div>


<!-- 2. CONSERVATION AREAS MODALS -->
<!-- Load Leaflet CSS locally inside the modals block -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>

<!-- Add Area Modal -->
<div id="modal-add-area" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-2xl w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-add-area')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-shield-halved text-cyan-400"></i> Add New Conservation Area</h3>
        
        <form action="{{ route('admin.area.add') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-400 block mb-1">Health Status</label>
                <select name="health_status" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
                    <option value="good">Good (Teal)</option>
                    <option value="warning">Attention (Orange)</option>
                    <option value="critical">Critical (Red)</option>
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Biodiversity Index (0-10)</label>
                <input type="number" step="0.1" name="biodiversity_index" required placeholder="8.5" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Carbon Stock (Tons CO2e)</label>
                <input type="number" step="0.1" name="carbon_stock" required placeholder="450" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Tourist Activity</label>
                <input type="text" name="tourist_activity" value="Low" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Latitude</label>
                <input type="number" step="0.000001" name="latitude" id="add-area-lat" required placeholder="-0.612000" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Longitude</label>
                <input type="number" step="0.000001" name="longitude" id="add-area-lng" required placeholder="130.565000" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>

            <!-- Drawing Interactive Map Widget -->
            <div class="md:col-span-2">
                <label class="font-bold text-slate-400 block mb-1">Interactive Area Map (Center Marker & Zone Polygon)</label>
                <div class="text-[10px] text-slate-400 mb-2 leading-relaxed">
                    <strong>Center Point:</strong> Click on the map to set the center marker location.<br>
                    <strong>Custom Zone:</strong> Toggle the "Draw Zone" button below, then click multiple points on the map to outline the colored zone.
                </div>
                <div class="flex gap-2 mb-2">
                    <button type="button" id="btn-toggle-draw-add" onclick="toggleDrawMode('add')" class="px-2.5 py-1.5 bg-slate-800 hover:bg-slate-700 text-white rounded text-[10px] font-bold uppercase transition-colors flex items-center gap-1">
                        <i class="fa-solid fa-pencil"></i> <span id="lbl-toggle-draw-add">Start Drawing Zone</span>
                    </button>
                    <button type="button" onclick="clearPolygonDraw('add')" class="px-2.5 py-1.5 bg-rose-955/40 border border-rose-800 text-rose-400 hover:bg-rose-900/50 rounded text-[10px] font-bold uppercase transition-colors flex items-center gap-1">
                        <i class="fa-solid fa-trash-can"></i> Clear Zone Points
                    </button>
                </div>
                <div id="admin-map-add" class="h-48 w-full rounded-xl border border-slate-800 bg-slate-950 relative overflow-hidden z-10"></div>
                <input type="hidden" name="polygon_coords" id="add-area-polygon-coords">
            </div>

            <div class="md:col-span-2">
                <label class="font-bold text-slate-400 block mb-1">Zone Photo (Max 2MB)</label>
                <input type="file" name="image" required accept="image/*" class="w-full text-slate-300">
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-400 block mb-1">Location Name (ID)</label>
                <input type="text" name="location_name_id" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-400 block mb-1">Location Name (EN)</label>
                <input type="text" name="location_name_en" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-400 block mb-1">Description (ID)</label>
                <textarea name="description_id" rows="2" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-400 block mb-1">Description (EN)</label>
                <textarea name="description_en" rows="2" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-400 block mb-1">Recent Activity Logs / Threats</label>
                <input type="text" name="recent_activity" placeholder="e.g. Starfish monitoring" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div class="md:col-span-2 pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-add-area')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Save Area</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Area Modal -->
<div id="modal-edit-area" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-2xl w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-edit-area')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-pen text-cyan-400"></i> Edit Conservation Area</h3>
        
        <form id="form-edit-area" action="" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-450 block mb-1">Health Status</label>
                <select name="health_status" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg" id="edit-area-health">
                    <option value="good">Good (Teal)</option>
                    <option value="warning">Attention (Orange)</option>
                    <option value="critical">Critical (Red)</option>
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-455 block mb-1">Biodiversity Index</label>
                <input type="number" step="0.1" name="biodiversity_index" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg" id="edit-area-biodiversity">
            </div>
            <div>
                <label class="font-bold text-slate-455 block mb-1">Carbon Stock (Tons)</label>
                <input type="number" step="0.1" name="carbon_stock" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg" id="edit-area-carbon">
            </div>
            <div>
                <label class="font-bold text-slate-455 block mb-1">Tourist Activity</label>
                <input type="text" name="tourist_activity" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg" id="edit-area-activity">
            </div>
            <div>
                <label class="font-bold text-slate-450 block mb-1">Latitude</label>
                <input type="number" step="0.000001" name="latitude" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg" id="edit-area-lat">
            </div>
            <div>
                <label class="font-bold text-slate-450 block mb-1">Longitude</label>
                <input type="number" step="0.000001" name="longitude" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg" id="edit-area-lng">
            </div>

            <!-- Drawing Interactive Map Widget (Edit) -->
            <div class="md:col-span-2">
                <label class="font-bold text-slate-450 block mb-1">Interactive Area Map (Center Marker & Zone Polygon)</label>
                <div class="text-[10px] text-slate-450 mb-2 leading-relaxed">
                    <strong>Center Point:</strong> Click on the map to set the center marker location.<br>
                    <strong>Custom Zone:</strong> Toggle the "Draw Zone" button below, then click multiple points on the map to outline the colored zone.
                </div>
                <div class="flex gap-2 mb-2">
                    <button type="button" id="btn-toggle-draw-edit" onclick="toggleDrawMode('edit')" class="px-2.5 py-1.5 bg-slate-800 hover:bg-slate-700 text-white rounded text-[10px] font-bold uppercase transition-colors flex items-center gap-1">
                        <i class="fa-solid fa-pencil"></i> <span id="lbl-toggle-draw-edit">Start Drawing Zone</span>
                    </button>
                    <button type="button" onclick="clearPolygonDraw('edit')" class="px-2.5 py-1.5 bg-rose-955/40 border border-rose-800 text-rose-400 hover:bg-rose-900/50 rounded text-[10px] font-bold uppercase transition-colors flex items-center gap-1">
                        <i class="fa-solid fa-trash-can"></i> Clear Zone Points
                    </button>
                </div>
                <div id="admin-map-edit" class="h-48 w-full rounded-xl border border-slate-800 bg-slate-950 relative overflow-hidden z-10"></div>
                <input type="hidden" name="polygon_coords" id="edit-area-polygon-coords">
            </div>

            <div class="md:col-span-2">
                <label class="font-bold text-slate-450 block mb-1">Location Name (ID)</label>
                <input type="text" name="location_name_id" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg" id="edit-area-name-id">
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-455 block mb-1">Location Name (EN)</label>
                <input type="text" name="location_name_en" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg" id="edit-area-name-en">
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-450 block mb-1">Description (ID)</label>
                <textarea name="description_id" rows="2" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg" id="edit-area-desc-id"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-450 block mb-1">Description (EN)</label>
                <textarea name="description_en" rows="2" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg" id="edit-area-desc-en"></textarea>
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-455 block mb-1">Recent Activity Logs / Threats</label>
                <input type="text" name="recent_activity" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg" id="edit-area-recent">
            </div>
            <div class="md:col-span-2 border-t border-slate-800 pt-3 flex items-center gap-4">
                <img id="preview-edit-area-img" src="" class="h-12 w-20 object-cover rounded border border-slate-850">
                <div class="flex-grow">
                    <label class="font-bold text-slate-450 block mb-1">Replace Zone Photo (Max 2MB)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-slate-300">
                </div>
            </div>
            <div class="md:col-span-2 pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-edit-area')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Update Area</button>
            </div>
        </form>
    </div>
</div>

<!-- Show Area Details Modal -->
<div id="modal-show-area" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-show-area')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-shield-halved text-cyan-400"></i> Conservation Area Details</h3>
        
        <div class="space-y-4">
            <img id="show-area-img" src="" class="h-40 w-full object-cover rounded-xl border border-slate-800 bg-slate-950 shadow-inner">
            
            <div>
                <div class="flex items-center justify-between">
                    <span id="show-area-coords" class="text-xs font-bold text-cyan-400">GPS center: 0, 0</span>
                    <span id="show-area-health" class="px-2 py-0.5 rounded text-[8px] font-bold text-white">GOOD</span>
                </div>
                <h4 id="show-area-name" class="text-base font-extrabold text-white mt-1">Location Name</h4>
                <div id="show-area-coords-gps" class="text-[9px] text-slate-400 font-mono mt-1">Lat: 0.0, Lng: 0.0</div>
            </div>

            <div class="space-y-3.5 text-xs border-t border-slate-800 pt-4">
                <div>
                    <span class="text-slate-400 font-bold block">Description (Indonesian)</span>
                    <p id="show-area-desc-id" class="text-slate-300 mt-1 italic"></p>
                </div>
                <div>
                    <span class="text-slate-400 font-bold block">Description (English)</span>
                    <p id="show-area-desc-en" class="text-slate-300 mt-1 italic"></p>
                </div>
                <div class="grid grid-cols-2 gap-3 bg-slate-950 p-2.5 rounded border border-slate-800">
                    <div>
                        <span class="text-[8px] text-slate-500 uppercase font-bold block">Biodiversity Index</span>
                        <div id="show-area-biodiversity" class="text-xs font-bold text-slate-300 mt-0.5">0.0 / 10</div>
                    </div>
                    <div>
                        <span class="text-[8px] text-slate-500 uppercase font-bold block">Carbon Stock</span>
                        <div id="show-area-carbon" class="text-xs font-bold text-slate-300 mt-0.5">0.0 t</div>
                    </div>
                    <div>
                        <span class="text-[8px] text-slate-500 uppercase font-bold block">Tourist Activity</span>
                        <div id="show-area-activity" class="text-xs font-bold text-slate-300 mt-0.5">Low</div>
                    </div>
                    <div>
                        <span class="text-[8px] text-slate-500 uppercase font-bold block">Recent Activity Logs</span>
                        <div id="show-area-recent" class="text-xs font-bold text-slate-300 mt-0.5">-</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-1 flex justify-end">
            <button onclick="closeModal('modal-show-area')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold text-xs uppercase">Close</button>
        </div>
    </div>
</div>


<!-- 3. TOUR PACKAGES MODALS -->
<!-- Add Package Modal -->
<div id="modal-add-package" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-add-package')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-box text-cyan-400"></i> Add New Package</h3>
        
        <form action="{{ route('admin.package.add') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-400 block mb-1">Package Title</label>
                <input type="text" name="title" required placeholder="Fun Dive Package" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Category</label>
                <input type="text" name="category" required placeholder="Diving" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Description</label>
                <textarea name="description" rows="3" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Price (IDR)</label>
                    <input type="number" name="price" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Duration</label>
                    <input type="text" name="duration" required placeholder="4 Jam" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Carbon Sequestration (kg CO2e)</label>
                <input type="number" name="carbon_offset_estimate" required placeholder="25" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Package Photo (Max 2MB)</label>
                <input type="file" name="image" required accept="image/*" class="w-full text-slate-300">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-add-package')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Save Package</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Package Modal -->
<div id="modal-edit-package" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-edit-package')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-pen text-cyan-400"></i> Edit Tour Package</h3>
        
        <form id="form-edit-package" action="" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-400 block mb-1">Package Title</label>
                <input type="text" name="title" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-pkg-title">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Category</label>
                <input type="text" name="category" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-pkg-category">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Description</label>
                <textarea name="description" rows="3" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-pkg-desc"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Price (IDR)</label>
                    <input type="number" name="price" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-pkg-price">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Duration</label>
                    <input type="text" name="duration" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-pkg-duration">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Carbon Offset Estimate (kg CO2e)</label>
                <input type="number" name="carbon_offset_estimate" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-pkg-carbon">
            </div>
            <div class="border-t border-slate-800 pt-3 flex items-center gap-4">
                <img id="preview-edit-pkg-img" src="" class="h-12 w-20 object-cover rounded border border-slate-850">
                <div class="flex-grow">
                    <label class="font-bold text-slate-400 block mb-1">Replace Package Photo (Max 2MB)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-slate-300">
                </div>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-edit-package')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Update Package</button>
            </div>
        </form>
    </div>
</div>

<!-- Show Package Modal -->
<div id="modal-show-package" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-show-package')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-compass text-cyan-400"></i> Package Details</h3>
        
        <div class="space-y-4">
            <img id="show-pkg-img" src="" class="h-44 w-full object-cover rounded-xl border border-slate-800 bg-slate-950 shadow-inner">
            
            <div>
                <span id="show-pkg-category" class="px-2 py-0.5 rounded text-[8px] font-bold text-slate-950 bg-cyan-400 uppercase tracking-wider">DIVING</span>
                <h4 id="show-pkg-title" class="text-base font-extrabold text-white mt-1.5 leading-snug">Package Title</h4>
            </div>

            <div class="space-y-3.5 text-xs border-t border-slate-800 pt-4">
                <div>
                    <span class="text-slate-400 font-bold block">Description</span>
                    <p id="show-pkg-desc" class="text-slate-300 mt-1 leading-relaxed"></p>
                </div>
                <div class="grid grid-cols-2 gap-3 bg-slate-950 p-2.5 rounded border border-slate-800 text-[11px]">
                    <div>
                        <span class="text-slate-500 font-bold block">Price:</span>
                        <div id="show-pkg-price" class="font-extrabold text-slate-200 mt-0.5">Rp 0</div>
                    </div>
                    <div>
                        <span class="text-slate-500 font-bold block">Duration:</span>
                        <div id="show-pkg-duration" class="font-extrabold text-slate-200 mt-0.5">0 Jam</div>
                    </div>
                    <div class="col-span-2">
                        <span class="text-slate-550 font-bold block"><i class="fa-solid fa-leaf text-emerald-400 mr-1"></i>Carbon Offset Benefit:</span>
                        <div id="show-pkg-carbon" class="font-extrabold text-emerald-400 mt-0.5">0 kg CO2e</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-1 flex justify-end">
            <button onclick="closeModal('modal-show-package')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold text-xs uppercase">Close</button>
        </div>
    </div>
</div>


<!-- 4. EDUCATIONAL ARTICLES MODALS -->
<!-- Add Article Modal -->
<div id="modal-add-article" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-xl w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-add-article')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-file-invoice text-cyan-400"></i> Write New Article</h3>
        
        <form action="{{ route('admin.article.add') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Article Title</label>
                    <input type="text" name="title" required placeholder="Mangrove conservation" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Category</label>
                    <input type="text" name="category" required placeholder="Mangrove" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Content Body</label>
                <textarea name="content" rows="6" required placeholder="Write article content here..." class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Author Name</label>
                    <input type="text" name="author" required placeholder="Marcelo Rumbekwan" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Read Duration (e.g. 5 min read)</label>
                    <input type="text" name="read_time" required placeholder="5 min read" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">SEO Keywords</label>
                <input type="text" name="seo_keywords" placeholder="mangrove, carbon, raja ampat" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Article Banner Image (Max 2MB)</label>
                <input type="file" name="image" required accept="image/*" class="w-full text-slate-300">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-add-article')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Publish Article</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Article Modal -->
<div id="modal-edit-article" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-xl w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-edit-article')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-file-pen text-cyan-400"></i> Edit Article</h3>
        
        <form id="form-edit-article" action="" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Article Title</label>
                    <input type="text" name="title" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-art-title">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Category</label>
                    <input type="text" name="category" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-art-category">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Content Body</label>
                <textarea name="content" rows="6" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-art-content"></textarea>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Author</label>
                    <input type="text" name="author" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-art-author">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Read Duration</label>
                    <input type="text" name="read_time" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-art-readtime">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">SEO Keywords</label>
                <input type="text" name="seo_keywords" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-art-keywords">
            </div>
            <div class="border-t border-slate-800 pt-3 flex items-center gap-4">
                <img id="preview-edit-art-img" src="" class="h-12 w-20 object-cover rounded border border-slate-850">
                <div class="flex-grow">
                    <label class="font-bold text-slate-400 block mb-1">Replace Article Photo (Max 2MB)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-slate-300">
                </div>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-edit-article')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Update Article</button>
            </div>
        </form>
    </div>
</div>

<!-- Show Article Modal -->
<div id="modal-show-article" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-show-article')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-book-open text-cyan-400"></i> Article Details</h3>
        
        <div class="space-y-4">
            <img id="show-art-img" src="" class="h-44 w-full object-cover rounded-xl border border-slate-800 bg-slate-950 shadow-inner">
            
            <div>
                <span id="show-art-category" class="px-2 py-0.5 rounded text-[8px] font-bold text-slate-950 bg-cyan-400 uppercase tracking-wider">MANGROVE</span>
                <h4 id="show-art-title" class="text-base font-extrabold text-white mt-1.5 leading-snug">Article Title</h4>
                <div class="flex items-center gap-3 text-[10px] text-slate-450 mt-1 font-bold">
                    <span id="show-art-author">By Marcelo Rumbekwan</span>
                    <span class="text-slate-700">|</span>
                    <span id="show-art-readtime">5 min read</span>
                </div>
            </div>

            <div class="space-y-3.5 text-xs border-t border-slate-800 pt-4 leading-relaxed">
                <span class="text-slate-400 font-bold block">Content body text</span>
                <p id="show-art-content" class="text-slate-300 mt-1 whitespace-pre-line leading-relaxed italic"></p>
                
                <div class="bg-slate-950 p-2.5 rounded border border-slate-800">
                    <span class="text-[8px] text-slate-500 uppercase font-bold block">SEO Keywords</span>
                    <div id="show-art-keywords" class="text-[10.5px] font-bold text-slate-350 mt-0.5">-</div>
                </div>
            </div>
        </div>
        <div class="pt-1 flex justify-end">
            <button onclick="closeModal('modal-show-article')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold text-xs uppercase">Close</button>
        </div>
    </div>
</div>


<!-- 5. MAP SPOTS MODALS -->
<!-- Add Spot Modal -->
<div id="modal-add-spot" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-add-spot')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-map-pin text-cyan-400"></i> Add New Map Spot</h3>
        
        <form action="{{ route('admin.spot.add') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-400 block mb-1">Spot Name</label>
                <input type="text" name="name" required placeholder="Dayan Jetty" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Category</label>
                <select name="category" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
                    <option value="homestay">Homestay</option>
                    <option value="dive_spot">Dive Spot</option>
                    <option value="port">Port</option>
                    <option value="mangrove">Mangrove Area</option>
                    <option value="coral">Coral Area</option>
                    <option value="umkm">UMKM / Local Shop</option>
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Latitude</label>
                <input type="number" step="0.00000001" name="latitude" required placeholder="-0.61200000" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Longitude</label>
                <input type="number" step="0.00000001" name="longitude" required placeholder="130.56500000" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-400 block mb-1">Description / Keterangan</label>
                <textarea name="description" rows="2" placeholder="Informasi detail mengenai spot..." class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg"></textarea>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Health Status (optional)</label>
                <input type="text" name="health_status" placeholder="e.g. good, warning, critical" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Biodiversity Info (optional)</label>
                <input type="text" name="biodiversity_info" placeholder="e.g. Coral nursery zone" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg">
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-400 block mb-1">Photo Upload (Max 2MB)</label>
                <input type="file" name="image" required accept="image/*" class="w-full text-slate-300">
            </div>
            <div class="md:col-span-2 pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-add-spot')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Save Spot</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Spot Modal -->
<div id="modal-edit-spot" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-edit-spot')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-pen text-cyan-400"></i> Edit Map Spot</h3>
        
        <form id="form-edit-spot" action="" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            @csrf
            <div>
                <label class="font-bold text-slate-400 block mb-1">Spot Name</label>
                <input type="text" name="name" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-spot-name">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Category</label>
                <select name="category" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-spot-category">
                    <option value="homestay">Homestay</option>
                    <option value="dive_spot">Dive Spot</option>
                    <option value="port">Port</option>
                    <option value="mangrove">Mangrove Area</option>
                    <option value="coral">Coral Area</option>
                    <option value="umkm">UMKM / Local Shop</option>
                </select>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Latitude</label>
                <input type="number" step="0.00000001" name="latitude" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-spot-lat">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Longitude</label>
                <input type="number" step="0.00000001" name="longitude" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-spot-lng">
            </div>
            <div class="md:col-span-2">
                <label class="font-bold text-slate-400 block mb-1">Description</label>
                <textarea name="description" rows="2" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-spot-desc"></textarea>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Health Status (optional)</label>
                <input type="text" name="health_status" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-spot-health">
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Biodiversity Info (optional)</label>
                <input type="text" name="biodiversity_info" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-spot-bio">
            </div>
            <div class="md:col-span-2 border-t border-slate-800 pt-3 flex items-center gap-4">
                <img id="preview-edit-spot-img" src="" class="h-12 w-16 object-cover rounded border border-slate-850">
                <div class="flex-grow">
                    <label class="font-bold text-slate-400 block mb-1">Replace Spot Photo (Max 2MB)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-slate-300">
                </div>
            </div>
            <div class="md:col-span-2 pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-edit-spot')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Update Spot</button>
            </div>
        </form>
    </div>
</div>

<!-- Show Spot Modal -->
<div id="modal-show-spot" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-show-spot')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-map-pin text-cyan-400"></i> Map Spot Details</h3>
        
        <div class="space-y-4">
            <img id="show-spot-img" src="" class="h-44 w-full object-cover rounded-xl border border-slate-800 bg-slate-950 shadow-inner">
            
            <div>
                <span id="show-spot-category" class="px-2 py-0.5 rounded text-[8px] font-bold text-slate-950 bg-cyan-400 uppercase tracking-wider">PORT</span>
                <h4 id="show-spot-title" class="text-base font-extrabold text-white mt-1.5 leading-snug">Spot Name</h4>
                <div id="show-spot-coords" class="text-[9px] text-slate-400 font-mono mt-1">Lat: 0.000, Lng: 0.000</div>
            </div>

            <div class="space-y-3.5 text-xs border-t border-slate-800 pt-4">
                <div>
                    <span class="text-slate-400 font-bold block">Description</span>
                    <p id="show-spot-desc" class="text-slate-300 mt-1 leading-relaxed italic"></p>
                </div>
                <div class="grid grid-cols-2 gap-3 bg-slate-950 p-2.5 rounded border border-slate-800 text-[11px]">
                    <div>
                        <span class="text-slate-500 font-bold block">Health Status:</span>
                        <div id="show-spot-health" class="font-extrabold text-slate-200 mt-0.5">-</div>
                    </div>
                    <div>
                        <span class="text-slate-500 font-bold block">Biodiversity Info:</span>
                        <div id="show-spot-bio" class="font-extrabold text-slate-200 mt-0.5">-</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-1 flex justify-end">
            <button onclick="closeModal('modal-show-spot')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold text-xs uppercase">Close</button>
        </div>
    </div>
</div>

<!-- 6. GALLERY MODALS -->
<!-- Add Gallery Item Modal -->
<div id="modal-add-gallery" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-add-gallery')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-images text-cyan-400"></i> Add New Gallery Photo</h3>
        
        <form action="{{ route('admin.gallery.add') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Title (Indonesian)</label>
                    <input type="text" name="title_id" required placeholder="Judul Foto" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Title (English)</label>
                    <input type="text" name="title_en" required placeholder="Photo Title" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Description (Indonesian)</label>
                    <textarea name="description_id" rows="2" placeholder="Deskripsi foto..." class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400"></textarea>
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Description (English)</label>
                    <textarea name="description_en" rows="2" placeholder="Photo description..." class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400"></textarea>
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Photo Upload (Max 2MB. Dynamic file scaling enabled.)</label>
                <input type="file" name="image" required accept="image/*" class="w-full text-slate-300">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-add-gallery')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Save Photo</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Gallery Item Modal -->
<div id="modal-edit-gallery" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-edit-gallery')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-pen text-cyan-400"></i> Edit Gallery Photo</h3>
        
        <form id="form-edit-gallery" action="" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Title (Indonesian)</label>
                    <input type="text" name="title_id" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-gallery-title-id">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Title (English)</label>
                    <input type="text" name="title_en" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-gallery-title-en">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Description (Indonesian)</label>
                    <textarea name="description_id" rows="2" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-gallery-desc-id"></textarea>
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Description (English)</label>
                    <textarea name="description_en" rows="2" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-gallery-desc-en"></textarea>
                </div>
            </div>
            <div class="border-t border-slate-800 pt-3 flex items-center gap-4">
                <img id="preview-edit-gallery-img" src="" class="h-12 w-20 object-cover rounded border border-slate-850">
                <div class="flex-grow">
                    <label class="font-bold text-slate-400 block mb-1">Replace Photo (Max 2MB)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-slate-300">
                </div>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-edit-gallery')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Update Photo</button>
            </div>
        </form>
    </div>
</div>

<!-- Show Gallery Item Modal -->
<div id="modal-show-gallery" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-show-gallery')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-images text-cyan-400"></i> Gallery Photo Details</h3>
        
        <div class="space-y-4">
            <img id="show-gallery-img" src="" class="h-44 w-full object-cover rounded-xl border border-slate-800 bg-slate-950 shadow-inner">
            
            <div>
                <h4 id="show-gallery-title-id" class="text-base font-extrabold text-white">Title (ID)</h4>
                <div id="show-gallery-title-en" class="text-xs text-slate-450 font-bold mt-1">Title (EN)</div>
            </div>

            <div class="space-y-3.5 text-xs border-t border-slate-800 pt-4">
                <div>
                    <span class="text-slate-400 font-bold block">Description (Indonesian)</span>
                    <p id="show-gallery-desc-id" class="text-slate-300 mt-1 italic leading-relaxed"></p>
                </div>
                <div>
                    <span class="text-slate-400 font-bold block">Description (English)</span>
                    <p id="show-gallery-desc-en" class="text-slate-300 mt-1 italic leading-relaxed"></p>
                </div>
            </div>
        </div>
        <div class="pt-1 flex justify-end">
            <button onclick="closeModal('modal-show-gallery')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold text-xs uppercase">Close</button>
        </div>
    </div>
</div>

<!-- 7. UMKM PRODUCT MODALS -->
<!-- Add Product Modal -->
<div id="modal-add-product" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-add-product')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-store text-cyan-400"></i> Add New Product</h3>
        
        <form action="{{ route('admin.product.add') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Product Name</label>
                    <input type="text" name="name" required placeholder="Noken Bag" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Merchant Name / Craftsperson</label>
                    <input type="text" name="merchant_name" required placeholder="Mama Maria Craft" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Description</label>
                <textarea name="description" rows="3" placeholder="Product description..." class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400"></textarea>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Price (IDR)</label>
                    <input type="number" name="price" required placeholder="150000" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Initial Stock</label>
                    <input type="number" name="stock" value="10" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">WhatsApp Number</label>
                    <input type="text" name="phone_number" required placeholder="+6281234567890" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none focus:border-cyan-400">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Product Photo (Max 2MB. Dynamic file scaling enabled.)</label>
                <input type="file" name="image" required accept="image/*" class="w-full text-slate-300">
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-add-product')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Save Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Product Modal -->
<div id="modal-edit-product" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-lg w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-edit-product')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-pen text-cyan-400"></i> Edit Product</h3>
        
        <form id="form-edit-product" action="" method="POST" enctype="multipart/form-data" class="space-y-3.5 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Product Name</label>
                    <input type="text" name="name" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-product-name">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Merchant Name / Craftsperson</label>
                    <input type="text" name="merchant_name" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-product-merchant-name">
                </div>
            </div>
            <div>
                <label class="font-bold text-slate-400 block mb-1">Description</label>
                <textarea name="description" rows="3" class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-product-description"></textarea>
            </div>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Price (IDR)</label>
                    <input type="number" name="price" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-product-price">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">Stock</label>
                    <input type="number" name="stock" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-product-stock">
                </div>
                <div>
                    <label class="font-bold text-slate-400 block mb-1">WhatsApp Number</label>
                    <input type="text" name="phone_number" required class="w-full px-3 py-2 bg-slate-950 border border-slate-800 text-slate-200 rounded-lg focus:outline-none" id="edit-product-phone-number">
                </div>
            </div>
            <div class="border-t border-slate-800 pt-3 flex items-center gap-4">
                <img id="preview-edit-product-img" src="" class="h-12 w-20 object-cover rounded border border-slate-850">
                <div class="flex-grow">
                    <label class="font-bold text-slate-400 block mb-1">Replace Photo (Max 2MB)</label>
                    <input type="file" name="image" accept="image/*" class="w-full text-slate-300">
                </div>
            </div>
            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModal('modal-edit-product')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-cyan-400 hover:bg-cyan-500 text-slate-950 rounded-lg font-bold">Update Product</button>
            </div>
        </form>
    </div>
</div>

<!-- Show Product Modal -->
<div id="modal-show-product" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-4 hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-4 text-slate-200 relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeModal('modal-show-product')" class="absolute top-4 right-4 text-slate-400 hover:text-white"><i class="fa-solid fa-times text-lg"></i></button>
        <h3 class="text-md font-bold text-white border-b border-slate-800 pb-2"><i class="fa-solid fa-store text-cyan-400"></i> Product Details</h3>
        
        <div class="space-y-4">
            <img id="show-product-img" src="" class="h-44 w-full object-cover rounded-xl border border-slate-800 bg-slate-950 shadow-inner">
            
            <div>
                <h4 id="show-product-name" class="text-base font-extrabold text-white">Product Name</h4>
                <div id="show-product-merchant" class="text-xs text-cyan-400 font-bold mt-1">Merchant: -</div>
            </div>

            <div class="space-y-3.5 text-xs border-t border-slate-800 pt-4">
                <div>
                    <span class="text-slate-400 font-bold block">Description</span>
                    <p id="show-product-description" class="text-slate-300 mt-1 italic leading-relaxed"></p>
                </div>
                <div class="grid grid-cols-3 gap-3 bg-slate-950 p-2.5 rounded border border-slate-800 text-[11px]">
                    <div>
                        <span class="text-slate-500 font-bold block">Price:</span>
                        <div id="show-product-price" class="font-extrabold text-slate-200 mt-0.5">Rp 0</div>
                    </div>
                    <div>
                        <span class="text-slate-500 font-bold block">Stock:</span>
                        <div id="show-product-stock" class="font-extrabold text-slate-200 mt-0.5">0</div>
                    </div>
                    <div>
                        <span class="text-slate-550 font-bold block">WhatsApp Contact:</span>
                        <div id="show-product-phone" class="font-extrabold text-slate-200 mt-0.5">-</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="pt-1 flex justify-end">
            <button onclick="closeModal('modal-show-product')" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white rounded-lg font-bold text-xs uppercase">Close</button>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    // General Modal Functions
    function openModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
    }
    
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }

    // Populate and open Team Member Modals
    function showTeamMember(member) {
        document.getElementById('show-team-name').innerText = member.name;
        document.getElementById('show-team-role-id').innerText = member.role_id;
        document.getElementById('show-team-role-en').innerText = member.role_en;
        document.getElementById('show-team-bio-id').innerText = member.bio_id || '-';
        document.getElementById('show-team-bio-en').innerText = member.bio_en || '-';
        document.getElementById('show-team-weight').innerText = member.order_weight;
        
        const img = document.getElementById('show-team-img');
        if (member.image) {
            img.src = member.image.startsWith('http') ? member.image : '/storage/' + member.image;
            img.classList.remove('hidden');
        } else {
            img.classList.add('hidden');
        }
        openModal('modal-show-team');
    }

    function editTeamMember(member) {
        const form = document.getElementById('form-edit-team');
        form.action = `/admin/team/update/${member.id}`;
        
        document.getElementById('edit-team-name').value = member.name;
        document.getElementById('edit-team-role-id').value = member.role_id;
        document.getElementById('edit-team-role-en').value = member.role_en;
        document.getElementById('edit-team-bio-id').value = member.bio_id || '';
        document.getElementById('edit-team-bio-en').value = member.bio_en || '';
        document.getElementById('edit-team-weight').value = member.order_weight;
        
        const preview = document.getElementById('preview-edit-team-img');
        if (member.image) {
            preview.src = member.image.startsWith('http') ? member.image : '/storage/' + member.image;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
        openModal('modal-edit-team');
    }

    // Leaflet Maps for Conservation Area Admin
    let addAreaMap = null;
    let addAreaCenterMarker = null;
    let addAreaPolygon = null;
    let addAreaPolygonPoints = [];
    let isDrawingAdd = false;

    let editAreaMap = null;
    let editAreaCenterMarker = null;
    let editAreaPolygon = null;
    let editAreaPolygonPoints = [];
    let isDrawingEdit = false;

    // Toggle Draw Mode for Add/Edit
    function toggleDrawMode(mode) {
        if (mode === 'add') {
            isDrawingAdd = !isDrawingAdd;
            const btn = document.getElementById('btn-toggle-draw-add');
            const lbl = document.getElementById('lbl-toggle-draw-add');
            if (isDrawingAdd) {
                btn.className = "px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded text-[10px] font-bold uppercase transition-colors flex items-center gap-1";
                lbl.innerText = "Drawing Mode: Enabled (Click on map to outline)";
            } else {
                btn.className = "px-2.5 py-1.5 bg-slate-800 hover:bg-slate-700 text-white rounded text-[10px] font-bold uppercase transition-colors flex items-center gap-1";
                lbl.innerText = "Start Drawing Zone";
            }
        } else {
            isDrawingEdit = !isDrawingEdit;
            const btn = document.getElementById('btn-toggle-draw-edit');
            const lbl = document.getElementById('lbl-toggle-draw-edit');
            if (isDrawingEdit) {
                btn.className = "px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-500 text-white rounded text-[10px] font-bold uppercase transition-colors flex items-center gap-1";
                lbl.innerText = "Drawing Mode: Enabled (Click on map to outline)";
            } else {
                btn.className = "px-2.5 py-1.5 bg-slate-800 hover:bg-slate-700 text-white rounded text-[10px] font-bold uppercase transition-colors flex items-center gap-1";
                lbl.innerText = "Start Drawing Zone";
            }
        }
    }

    // Clear drawn polygon points
    function clearPolygonDraw(mode) {
        if (mode === 'add') {
            addAreaPolygonPoints = [];
            if (addAreaPolygon) {
                addAreaMap.removeLayer(addAreaPolygon);
                addAreaPolygon = null;
            }
            document.getElementById('add-area-polygon-coords').value = '';
        } else {
            editAreaPolygonPoints = [];
            if (editAreaPolygon) {
                editAreaMap.removeLayer(editAreaPolygon);
                editAreaPolygon = null;
            }
            document.getElementById('edit-area-polygon-coords').value = '';
        }
    }

    // Initialize Add Area Map
    function initAddAreaMap() {
        if (addAreaMap) {
            setTimeout(() => { addAreaMap.invalidateSize(); }, 200);
            return;
        }

        setTimeout(() => {
            addAreaMap = L.map('admin-map-add', {
                center: [-0.612200, 130.565100],
                zoom: 15,
                zoomControl: false
            });
            L.control.zoom({ position: 'topright' }).addTo(addAreaMap);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(addAreaMap);

            addAreaCenterMarker = L.marker([-0.612200, 130.565100], {
                draggable: true
            }).addTo(addAreaMap);

            addAreaCenterMarker.on('dragend', function (e) {
                const latlng = e.target.getLatLng();
                document.getElementById('add-area-lat').value = latlng.lat.toFixed(6);
                document.getElementById('add-area-lng').value = latlng.lng.toFixed(6);
            });

            document.getElementById('add-area-lat').value = "-0.612200";
            document.getElementById('add-area-lng').value = "130.565100";

            addAreaMap.on('click', function (e) {
                if (isDrawingAdd) {
                    addAreaPolygonPoints.push([e.latlng.lat, e.latlng.lng]);
                    if (addAreaPolygon) {
                        addAreaPolygon.setLatLngs(addAreaPolygonPoints);
                    } else {
                        addAreaPolygon = L.polygon(addAreaPolygonPoints, {
                            color: '#10B981',
                            fillColor: 'rgba(16, 185, 129, 0.3)',
                            weight: 2
                        }).addTo(addAreaMap);
                    }
                    document.getElementById('add-area-polygon-coords').value = JSON.stringify(addAreaPolygonPoints);
                } else {
                    addAreaCenterMarker.setLatLng(e.latlng);
                    document.getElementById('add-area-lat').value = e.latlng.lat.toFixed(6);
                    document.getElementById('add-area-lng').value = e.latlng.lng.toFixed(6);
                }
            });

            addAreaMap.invalidateSize();
        }, 300);
    }

    // Initialize Edit Area Map
    function initEditAreaMap(area) {
        const lat = parseFloat(area.latitude) || -0.612200;
        const lng = parseFloat(area.longitude) || 130.565100;

        setTimeout(() => {
            if (!editAreaMap) {
                editAreaMap = L.map('admin-map-edit', {
                    center: [lat, lng],
                    zoom: 15,
                    zoomControl: false
                });
                L.control.zoom({ position: 'topright' }).addTo(editAreaMap);

                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(editAreaMap);

                editAreaCenterMarker = L.marker([lat, lng], {
                    draggable: true
                }).addTo(editAreaMap);

                editAreaCenterMarker.on('dragend', function (e) {
                    const latlng = e.target.getLatLng();
                    document.getElementById('edit-area-lat').value = latlng.lat.toFixed(6);
                    document.getElementById('edit-area-lng').value = latlng.lng.toFixed(6);
                });

                editAreaMap.on('click', function (e) {
                    if (isDrawingEdit) {
                        editAreaPolygonPoints.push([e.latlng.lat, e.latlng.lng]);
                        if (editAreaPolygon) {
                            editAreaPolygon.setLatLngs(editAreaPolygonPoints);
                        } else {
                            editAreaPolygon = L.polygon(editAreaPolygonPoints, {
                                color: '#10B981',
                                fillColor: 'rgba(16, 185, 129, 0.3)',
                                weight: 2
                            }).addTo(editAreaMap);
                        }
                        document.getElementById('edit-area-polygon-coords').value = JSON.stringify(editAreaPolygonPoints);
                    } else {
                        editAreaCenterMarker.setLatLng(e.latlng);
                        document.getElementById('edit-area-lat').value = e.latlng.lat.toFixed(6);
                        document.getElementById('edit-area-lng').value = e.latlng.lng.toFixed(6);
                    }
                });
            } else {
                editAreaMap.setView([lat, lng], 15);
                editAreaCenterMarker.setLatLng([lat, lng]);
            }

            if (editAreaPolygon) {
                editAreaMap.removeLayer(editAreaPolygon);
                editAreaPolygon = null;
            }
            editAreaPolygonPoints = [];

            if (area.polygon_coords) {
                try {
                    editAreaPolygonPoints = JSON.parse(area.polygon_coords);
                    if (editAreaPolygonPoints && editAreaPolygonPoints.length > 0) {
                        let color = '#10B981';
                        let fillColor = 'rgba(16, 185, 129, 0.3)';
                        if (area.health_status === 'warning') {
                            color = '#F59E0B';
                            fillColor = 'rgba(245, 158, 11, 0.3)';
                        } else if (area.health_status === 'critical') {
                            color = '#EF4444';
                            fillColor = 'rgba(239, 68, 68, 0.3)';
                        }

                        editAreaPolygon = L.polygon(editAreaPolygonPoints, {
                            color: color,
                            fillColor: fillColor,
                            weight: 2
                        }).addTo(editAreaMap);
                    }
                } catch (e) {
                    console.error("Failed to load polygon points for edit map", e);
                }
            }

            document.getElementById('edit-area-polygon-coords').value = area.polygon_coords || '';
            editAreaMap.invalidateSize();
        }, 300);
    }

    // Populate and open Conservation Area Details Modal
    function showConservationArea(area) {
        document.getElementById('show-area-coords').innerText = `GPS center: ${parseFloat(area.latitude).toFixed(4)}, ${parseFloat(area.longitude).toFixed(4)}`;
        document.getElementById('show-area-name').innerText = area.location_name_id;
        document.getElementById('show-area-coords-gps').innerText = `Lat: ${parseFloat(area.latitude).toFixed(6)}, Lng: ${parseFloat(area.longitude).toFixed(6)}`;
        document.getElementById('show-area-desc-id').innerText = area.description_id || '-';
        document.getElementById('show-area-desc-en').innerText = area.description_en || '-';
        document.getElementById('show-area-biodiversity').innerText = `${parseFloat(area.biodiversity_index).toFixed(1)} / 10`;
        document.getElementById('show-area-carbon').innerText = `${area.carbon_stock} Tons`;
        document.getElementById('show-area-activity').innerText = area.tourist_activity;
        document.getElementById('show-area-recent').innerText = area.recent_activity || '-';

        const badge = document.getElementById('show-area-health');
        badge.innerText = area.health_status.toUpperCase();
        if (area.health_status === 'good') {
            badge.className = 'px-2 py-0.5 rounded text-[8px] font-bold text-white bg-emerald-700';
        } else if (area.health_status === 'warning') {
            badge.className = 'px-2 py-0.5 rounded text-[8px] font-bold text-white bg-amber-700';
        } else {
            badge.className = 'px-2 py-0.5 rounded text-[8px] font-bold text-white bg-rose-700';
        }

        const img = document.getElementById('show-area-img');
        if (area.image) {
            img.src = area.image.startsWith('http') ? area.image : '/storage/' + area.image;
            img.classList.remove('hidden');
        } else {
            img.classList.add('hidden');
        }
        openModal('modal-show-area');
    }

    function editConservationArea(area) {
        const form = document.getElementById('form-edit-area');
        form.action = `/admin/area/update/${area.id}`;
        
        document.getElementById('edit-area-health').value = area.health_status;
        document.getElementById('edit-area-biodiversity').value = area.biodiversity_index;
        document.getElementById('edit-area-carbon').value = area.carbon_stock;
        document.getElementById('edit-area-activity').value = area.tourist_activity;
        document.getElementById('edit-area-lat').value = area.latitude;
        document.getElementById('edit-area-lng').value = area.longitude;
        document.getElementById('edit-area-name-id').value = area.location_name_id;
        document.getElementById('edit-area-name-en').value = area.location_name_en;
        document.getElementById('edit-area-desc-id').value = area.description_id || '';
        document.getElementById('edit-area-desc-en').value = area.description_en || '';
        document.getElementById('edit-area-recent').value = area.recent_activity || '';

        const preview = document.getElementById('preview-edit-area-img');
        if (area.image) {
            preview.src = area.image.startsWith('http') ? area.image : '/storage/' + area.image;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
        
        openModal('modal-edit-area');
        initEditAreaMap(area);
    }

    // Populate and open Package Modals
    function showPackage(pkg) {
        document.getElementById('show-pkg-title').innerText = pkg.title;
        document.getElementById('show-pkg-category').innerText = pkg.category.toUpperCase();
        document.getElementById('show-pkg-desc').innerText = pkg.description;
        document.getElementById('show-pkg-price').innerText = `Rp ${parseInt(pkg.price).toLocaleString('id-ID')}`;
        document.getElementById('show-pkg-duration').innerText = pkg.duration;
        document.getElementById('show-pkg-carbon').innerText = `${pkg.carbon_offset_estimate} kg CO2e`;

        const img = document.getElementById('show-pkg-img');
        if (pkg.image) {
            img.src = pkg.image.startsWith('http') ? pkg.image : '/storage/' + pkg.image;
            img.classList.remove('hidden');
        } else {
            img.classList.add('hidden');
        }
        openModal('modal-show-package');
    }

    function editPackage(pkg) {
        const form = document.getElementById('form-edit-package');
        form.action = `/admin/package/update/${pkg.id}`;
        
        document.getElementById('edit-pkg-title').value = pkg.title;
        document.getElementById('edit-pkg-category').value = pkg.category;
        document.getElementById('edit-pkg-desc').value = pkg.description;
        document.getElementById('edit-pkg-price').value = parseInt(pkg.price);
        document.getElementById('edit-pkg-duration').value = pkg.duration;
        document.getElementById('edit-pkg-carbon').value = parseInt(pkg.carbon_offset_estimate);

        const preview = document.getElementById('preview-edit-pkg-img');
        if (pkg.image) {
            preview.src = pkg.image.startsWith('http') ? pkg.image : '/storage/' + pkg.image;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
        openModal('modal-edit-package');
    }

    // Populate and open Article Modals
    function showArticle(art) {
        document.getElementById('show-art-title').innerText = art.title;
        document.getElementById('show-art-category').innerText = art.category.toUpperCase();
        document.getElementById('show-art-author').innerText = `By ${art.author}`;
        document.getElementById('show-art-readtime').innerText = art.read_time;
        document.getElementById('show-art-content').innerText = art.content;
        document.getElementById('show-art-keywords').innerText = art.seo_keywords || '-';

        const img = document.getElementById('show-art-img');
        if (art.image) {
            img.src = art.image.startsWith('http') ? art.image : '/storage/' + art.image;
            img.classList.remove('hidden');
        } else {
            img.classList.add('hidden');
        }
        openModal('modal-show-article');
    }

    function editArticle(art) {
        const form = document.getElementById('form-edit-article');
        form.action = `/admin/article/update/${art.id}`;
        
        document.getElementById('edit-art-title').value = art.title;
        document.getElementById('edit-art-category').value = art.category;
        document.getElementById('edit-art-content').value = art.content;
        document.getElementById('edit-art-author').value = art.author;
        document.getElementById('edit-art-readtime').value = art.read_time;
        document.getElementById('edit-art-keywords').value = art.seo_keywords || '';

        const preview = document.getElementById('preview-edit-art-img');
        if (art.image) {
            preview.src = art.image.startsWith('http') ? art.image : '/storage/' + art.image;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
        openModal('modal-edit-article');
    }

    // Populate and open Spot Modals
    function showSpot(spot) {
        document.getElementById('show-spot-title').innerText = spot.name;
        document.getElementById('show-spot-category').innerText = spot.category.toUpperCase();
        document.getElementById('show-spot-coords').innerText = `Lat: ${parseFloat(spot.latitude).toFixed(6)}, Lng: ${parseFloat(spot.longitude).toFixed(6)}`;
        document.getElementById('show-spot-desc').innerText = spot.description || '-';
        document.getElementById('show-spot-health').innerText = spot.health_status || '-';
        document.getElementById('show-spot-bio').innerText = spot.biodiversity_info || '-';

        const img = document.getElementById('show-spot-img');
        if (spot.image) {
            img.src = spot.image.startsWith('http') ? spot.image : '/storage/' + spot.image;
            img.classList.remove('hidden');
        } else {
            img.classList.add('hidden');
        }
        openModal('modal-show-spot');
    }

    function editSpot(spot) {
        const form = document.getElementById('form-edit-spot');
        form.action = `/admin/spot/update/${spot.id}`;
        
        document.getElementById('edit-spot-name').value = spot.name;
        document.getElementById('edit-spot-category').value = spot.category;
        document.getElementById('edit-spot-lat').value = spot.latitude;
        document.getElementById('edit-spot-lng').value = spot.longitude;
        document.getElementById('edit-spot-desc').value = spot.description || '';
        document.getElementById('edit-spot-health').value = spot.health_status || '';
        document.getElementById('edit-spot-bio').value = spot.biodiversity_info || '';

        const preview = document.getElementById('preview-edit-spot-img');
        if (spot.image) {
            preview.src = spot.image.startsWith('http') ? spot.image : '/storage/' + spot.image;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
        openModal('modal-edit-spot');
    }

    // Populate and open Gallery Photo Modals
    function showGalleryItem(item) {
        document.getElementById('show-gallery-title-id').innerText = item.title_id;
        document.getElementById('show-gallery-title-en').innerText = item.title_en;
        document.getElementById('show-gallery-desc-id').innerText = item.description_id || '-';
        document.getElementById('show-gallery-desc-en').innerText = item.description_en || '-';

        const img = document.getElementById('show-gallery-img');
        if (item.image) {
            img.src = item.image.startsWith('http') ? item.image : '/storage/' + item.image;
            img.classList.remove('hidden');
        } else {
            img.classList.add('hidden');
        }
        openModal('modal-show-gallery');
    }

    function editGalleryItem(item) {
        const form = document.getElementById('form-edit-gallery');
        form.action = `/admin/gallery/update/${item.id}`;
        
        document.getElementById('edit-gallery-title-id').value = item.title_id;
        document.getElementById('edit-gallery-title-en').value = item.title_en;
        document.getElementById('edit-gallery-desc-id').value = item.description_id || '';
        document.getElementById('edit-gallery-desc-en').value = item.description_en || '';

        const preview = document.getElementById('preview-edit-gallery-img');
        if (item.image) {
            preview.src = item.image.startsWith('http') ? item.image : '/storage/' + item.image;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
        openModal('modal-edit-gallery');
    }

    // Populate and open Product Modals
    function showProduct(product) {
        document.getElementById('show-product-name').innerText = product.name;
        document.getElementById('show-product-merchant').innerText = 'Merchant: ' + product.merchant_name;
        document.getElementById('show-product-description').innerText = product.description || '-';
        document.getElementById('show-product-price').innerText = `Rp ${parseInt(product.price).toLocaleString('id-ID')}`;
        document.getElementById('show-product-stock').innerText = product.stock;
        document.getElementById('show-product-phone').innerText = product.phone_number;

        const img = document.getElementById('show-product-img');
        if (product.image) {
            img.src = product.image.startsWith('http') ? product.image : '/storage/' + product.image;
            img.classList.remove('hidden');
        } else {
            img.classList.add('hidden');
        }
        openModal('modal-show-product');
    }

    function editProduct(product) {
        const form = document.getElementById('form-edit-product');
        form.action = `/admin/product/update/${product.id}`;
        
        document.getElementById('edit-product-name').value = product.name;
        document.getElementById('edit-product-merchant-name').value = product.merchant_name;
        document.getElementById('edit-product-description').value = product.description || '';
        document.getElementById('edit-product-price').value = parseInt(product.price);
        document.getElementById('edit-product-stock').value = product.stock;
        document.getElementById('edit-product-phone-number').value = product.phone_number;

        const preview = document.getElementById('preview-edit-product-img');
        if (product.image) {
            preview.src = product.image.startsWith('http') ? product.image : '/storage/' + product.image;
            preview.classList.remove('hidden');
        } else {
            preview.classList.add('hidden');
        }
        openModal('modal-edit-product');
    }

    // Central Tab Controller
    document.addEventListener("DOMContentLoaded", function() {
        const urlParams = new URLSearchParams(window.location.search);
        let tab = urlParams.get('tab');
        if (!tab) {
            tab = 'tab-team';
        }
        switchAdminTab(tab);
    });

    function switchAdminTab(tabId) {
        // List of all active tabs
        const tabList = ['tab-team', 'tab-conservation', 'tab-packages', 'tab-articles', 'tab-spots', 'tab-homepage', 'tab-bookings', 'tab-gallery', 'tab-products'];
        
        tabList.forEach(tId => {
            const panel = document.getElementById('panel-' + tId);
            const btn = document.getElementById('btn-' + tId);
            
            if (panel) {
                if (tId === tabId) {
                    panel.classList.remove('hidden');
                } else {
                    panel.classList.add('hidden');
                }
            }
            
            if (btn) {
                if (tId === tabId) {
                    btn.className = "w-full text-left px-4 py-3 rounded-xl font-bold transition-all bg-cyan-400 text-slate-950 shadow flex items-center gap-2.5 text-sm";
                } else {
                    btn.className = "w-full text-left px-4 py-3 rounded-xl font-bold transition-all text-slate-400 hover:text-white hover:bg-slate-800/50 flex items-center gap-2.5 text-sm";
                }
            }
        });

        // Update URL query parameters dynamically without reloading the page
        const url = new URL(window.location);
        url.searchParams.set('tab', tabId);
        window.history.pushState({}, '', url);
    }
</script>
@endsection
