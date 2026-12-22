<!-- DYNAMIC RESORTS & COTTAGES TAB -->
<div id="panel-tab-resorts" class="hidden space-y-6">
    <div class="flex items-center justify-between border-b border-slate-800 pb-3">
        <div>
            <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                <i class="fa-solid fa-bed text-cyan-400"></i> Manage Resorts &amp; Overwater Cottages
            </h3>
            <p class="text-xs text-slate-400">100% dynamic accommodations displayed on /resorts &amp; satellite map</p>
        </div>
        <button onclick="openModal('modal-add-resort')" class="px-3 py-1.5 bg-cyan-400 hover:bg-cyan-500 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-md flex items-center gap-1">
            <i class="fa-solid fa-plus"></i> Add Resort
        </button>
    </div>

    @include('admin.partials.feature_guide', [
        'title' => 'Katalog Resorts & Pondok Penginapan',
        'summary' => 'Mengatur daftar pondok atas air & saung pantai yang tampil di halaman /resorts beserta titik lokasinya di peta satelit.',
        'publicUrl' => route('resorts'),
        'steps' => [
            'Klik <strong>Add Resort</strong> untuk menambah tipe pondok baru, atau ikon <strong>Pensil (Edit)</strong> untuk memperbarui tarif, fasilitas, atau foto.',
            'Isi kolom <strong>Amenities</strong> dipisahkan dengan koma (contoh: <code>Direct Reef Stairs, 24/7 Solar Power, 3x Meals</code>) agar otomatis tampil sebagai label rapi.',
            'Masukkan <strong>Latitude &amp; Longitude</strong> agar pondok otomatis muncul sebagai pin interaktif di peta satelit halaman Resorts.',
            'Deskripsi mendukung <strong>Rich Text Editor</strong> — Anda bisa menyisipkan banyak foto tambahan langsung di dalam deskripsi pondok.',
        ],
        'tips' => 'Isi tarif dalam angka murni tanpa titik/Rp (contoh: <code>1450000</code>), sistem akan otomatis memformat menjadi <code>Rp 1.450.000</code>.'
    ])

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
        <table class="w-full text-left text-sm border-collapse">
            <thead>
                <tr class="bg-slate-950 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                    <th class="py-4 px-5">Photo &amp; Name</th>
                    <th class="py-4 px-5">Rate / Night</th>
                    <th class="py-4 px-5">Capacity &amp; Size</th>
                    <th class="py-4 px-5">GPS Coordinates</th>
                    <th class="py-4 px-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800 font-medium">
                @forelse($resorts as $resort)
                <tr class="hover:bg-slate-800/30 transition-colors">
                    <td class="py-4 px-5 flex items-center gap-3">
                        @if($resort->image)
                            <img src="{{ str_starts_with($resort->image, 'http') ? $resort->image : asset('storage/' . $resort->image) }}" class="h-12 w-16 object-cover rounded-lg border border-slate-800">
                        @endif
                        <div>
                            <div class="font-bold text-white">{{ $resort->name_id }}</div>
                            <div class="text-xs text-slate-400">{{ $resort->view_type }}</div>
                        </div>
                    </td>
                    <td class="py-4 px-5 font-bold text-emerald-400">Rp {{ number_format($resort->price_per_night, 0, ',', '.') }}</td>
                    <td class="py-4 px-5 text-xs text-slate-300">{{ $resort->capacity }} &bull; {{ $resort->size_sqm }}</td>
                    <td class="py-4 px-5 font-mono text-xs text-cyan-400">{{ number_format($resort->latitude, 4) }}, {{ number_format($resort->longitude, 4) }}</td>
                    <td class="py-4 px-5 text-right space-x-2">
                        <button onclick="editResort({{ json_encode($resort) }})" class="p-1 text-amber-400 hover:text-amber-300" title="Edit"><i class="fa-solid fa-pen"></i></button>
                        <form action="{{ route('admin.resort.delete', $resort->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this resort?')">
                            @csrf
                            <button type="submit" class="p-1 text-rose-500 hover:text-rose-400" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-8 text-slate-500">No resorts registered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $resorts->appends(request()->query())->links() }}</div>
</div>

<!-- DYNAMIC DIVE SITES TAB -->
<div id="panel-tab-divesites" class="hidden space-y-6">
    <div class="flex items-center justify-between border-b border-slate-800 pb-3">
        <div>
            <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                <i class="fa-solid fa-water text-cyan-400"></i> Manage Dive Sites &amp; SOPs
            </h3>
            <p class="text-xs text-slate-400">100% dynamic dive sites, depth profiles, SOP notes &amp; GPS markers on /diving</p>
        </div>
        <button onclick="openModal('modal-add-divesite')" class="px-3 py-1.5 bg-cyan-400 hover:bg-cyan-500 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-md flex items-center gap-1">
            <i class="fa-solid fa-plus"></i> Add Dive Site
        </button>
    </div>

    @include('admin.partials.feature_guide', [
        'title' => 'Direktori Titik Selam (Dive Sites & SOP)',
        'summary' => 'Mengelola seluruh titik penyelaman (Site A–F dan seterusnya), profil kedalaman, arus, biota unggulan, SOP keselamatan, serta peta nautikal di /diving.',
        'publicUrl' => route('diving'),
        'steps' => [
            'Gunakan kode terurut seperti <code>SITE A</code>, <code>SITE B</code>, dst. agar mudah dibaca penyelam.',
            'Isi informasi teknis (<strong>Depth, Current, Visibility, Difficulty</strong>) serta <strong>SOP Notes</strong> khusus tiap titik selam.',
            'Koordinat <strong>Latitude &amp; Longitude</strong> otomatis menampilkan marker interaktif di Peta Titik Selam Selat Dampier.',
        ],
        'tips' => 'Anda dapat menambahkan banyak foto bawah laut di kolom Deskripsi menggunakan ikon gambar pada Rich Text Editor.'
    ])

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
        <table class="w-full text-left text-sm border-collapse">
            <thead>
                <tr class="bg-slate-950 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                    <th class="py-4 px-5">Code &amp; Site Name</th>
                    <th class="py-4 px-5">Depth / Current</th>
                    <th class="py-4 px-5">Difficulty</th>
                    <th class="py-4 px-5">GPS</th>
                    <th class="py-4 px-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800 font-medium">
                @forelse($diveSites as $site)
                <tr class="hover:bg-slate-800/30 transition-colors">
                    <td class="py-4 px-5">
                        <span class="px-2 py-0.5 rounded bg-cyan-500/15 text-cyan-400 text-[10px] font-bold uppercase mr-2">{{ $site->code }}</span>
                        <span class="font-bold text-white">{{ $site->name_id }}</span>
                    </td>
                    <td class="py-4 px-5 text-xs text-slate-300">{{ $site->depth_range }} &bull; {{ $site->current_level }}</td>
                    <td class="py-4 px-5 text-xs text-emerald-400 font-semibold">{{ $site->difficulty }}</td>
                    <td class="py-4 px-5 font-mono text-xs text-cyan-400">{{ number_format($site->latitude, 4) }}, {{ number_format($site->longitude, 4) }}</td>
                    <td class="py-4 px-5 text-right space-x-2">
                        <button onclick="editDiveSite({{ json_encode($site) }})" class="p-1 text-amber-400 hover:text-amber-300" title="Edit"><i class="fa-solid fa-pen"></i></button>
                        <form action="{{ route('admin.divesite.delete', $site->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this dive site?')">
                            @csrf
                            <button type="submit" class="p-1 text-rose-500 hover:text-rose-400" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-8 text-slate-500">No dive sites registered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $diveSites->appends(request()->query())->links() }}</div>
</div>

<!-- DYNAMIC ACTIVITIES & CULTURE TAB -->
<div id="panel-tab-activities" class="hidden space-y-6">
    <div class="flex items-center justify-between border-b border-slate-800 pb-3">
        <div>
            <h3 class="text-lg font-bold text-white flex items-center gap-1.5">
                <i class="fa-solid fa-person-hiking text-cyan-400"></i> Manage Island Activities &amp; Culture
            </h3>
            <p class="text-xs text-slate-400">100% dynamic programs across Conservation, Birdwatching, Culture &amp; Safari on /activities</p>
        </div>
        <button onclick="openModal('modal-add-activity')" class="px-3 py-1.5 bg-cyan-400 hover:bg-cyan-500 text-slate-950 font-bold text-xs uppercase tracking-wider rounded-lg transition-all shadow-md flex items-center gap-1">
            <i class="fa-solid fa-plus"></i> Add Activity
        </button>
    </div>

    @include('admin.partials.feature_guide', [
        'title' => 'Aktivitas Pulau, Konservasi & Budaya Tradisional',
        'summary' => 'Mengelola seluruh kegiatan wisata edukasi, konservasi karang, pengamatan Cendrawasih, budaya Noken, dan safari laut pada halaman /activities.',
        'publicUrl' => route('activities'),
        'steps' => [
            'Pilih <strong>Pillar</strong> yang sesuai (<em>Conservation</em>, <em>Birdwatching</em>, <em>Culture</em>, atau <em>Safari</em>) agar aktivitas otomatis masuk ke bagian yang tepat.',
            'Isi <strong>Best Time</strong> (misal <code>05:00 WIT</code> untuk Cendrawasih) dan <strong>Impact Note</strong> untuk menunjukkan dampak sosial/lingkungan aktivitas tersebut.',
            'Jika aktivitas gratis/inklusif bagi tamu homestay, isi <strong>Price</strong> dengan <code>0</code>.',
        ],
        'tips' => 'Setiap tombol booking aktivitas otomatis mengarahkan tamu ke WhatsApp resmi dengan nama aktivitas yang sudah terisi.'
    ])

    <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
        <table class="w-full text-left text-sm border-collapse">
            <thead>
                <tr class="bg-slate-950 border-b border-slate-800 text-slate-400 font-bold uppercase text-xs tracking-wider">
                    <th class="py-4 px-5">Pillar &amp; Title</th>
                    <th class="py-4 px-5">Duration / Best Time</th>
                    <th class="py-4 px-5">Price</th>
                    <th class="py-4 px-5 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800 font-medium">
                @forelse($activities as $act)
                <tr class="hover:bg-slate-800/30 transition-colors">
                    <td class="py-4 px-5">
                        <span class="px-2 py-0.5 rounded bg-violet-500/15 text-violet-300 text-[10px] font-bold uppercase mr-2">{{ $act->pillar }}</span>
                        <span class="font-bold text-white">{{ $act->title_id }}</span>
                    </td>
                    <td class="py-4 px-5 text-xs text-slate-300">{{ $act->duration }} @if($act->best_time)&bull; {{ $act->best_time }}@endif</td>
                    <td class="py-4 px-5 font-bold text-emerald-400">Rp {{ number_format($act->price, 0, ',', '.') }}</td>
                    <td class="py-4 px-5 text-right space-x-2">
                        <button onclick="editActivity({{ json_encode($act) }})" class="p-1 text-amber-400 hover:text-amber-300" title="Edit"><i class="fa-solid fa-pen"></i></button>
                        <form action="{{ route('admin.activity.delete', $act->id) }}" method="POST" class="inline" onsubmit="return confirm('Delete this activity?')">
                            @csrf
                            <button type="submit" class="p-1 text-rose-500 hover:text-rose-400" title="Delete"><i class="fa-solid fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center py-8 text-slate-500">No activities registered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $activities->appends(request()->query())->links() }}</div>
</div>

<!-- MODALS FOR RESORT (ADD / EDIT) -->
<div id="modal-add-resort" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-start justify-center p-4 overflow-y-auto">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-2xl p-6 space-y-4 my-8">
        <div class="flex justify-between items-center border-b border-slate-800 pb-3">
            <h3 class="font-bold text-white">Add New Resort / Cottage</h3>
            <button onclick="closeModal('modal-add-resort')" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form action="{{ route('admin.resort.add') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div><label class="text-slate-300 block mb-1">Name (ID)</label><input type="text" name="name_id" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Name (EN)</label><input type="text" name="name_en" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Badge (ID)</label><input type="text" name="badge_id" class="w-full bg-slate-950 border border-slate-800 text-white" placeholder="Atas Air • Populer"></div>
                <div><label class="text-slate-300 block mb-1">Badge (EN)</label><input type="text" name="badge_en" class="w-full bg-slate-950 border border-slate-800 text-white" placeholder="Overwater • Popular"></div>
                <div><label class="text-slate-300 block mb-1">Price / Night (IDR)</label><input type="number" name="price_per_night" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Capacity</label><input type="text" name="capacity" required value="2 Guests" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Size</label><input type="text" name="size_sqm" required value="45 m²" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">View Type</label><input type="text" name="view_type" required value="Ocean Sunrise" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Latitude</label><input type="number" step="0.000001" name="latitude" required value="-0.612200" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Longitude</label><input type="number" step="0.000001" name="longitude" required value="130.565100" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
            </div>
            <div><label class="text-slate-300 block mb-1">Amenities (comma-separated)</label><input type="text" name="amenities" class="w-full bg-slate-950 border border-slate-800 text-white" placeholder="Direct Reef Stairs, 24/7 Solar, 3x Meals"></div>
            <div class="grid grid-cols-1 gap-3">
                <div><label class="text-slate-300 block mb-1">Description (ID) — Rich Text &amp; Multi-Foto</label><textarea id="add-resort-desc-id" name="description_id" rows="3" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
                <div><label class="text-slate-300 block mb-1">Description (EN) — Rich Text &amp; Multi-Foto</label><textarea id="add-resort-desc-en" name="description_en" rows="3" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
            </div>
            <div><label class="text-slate-300 block mb-1">Photo (Optional, max 2MB)</label><input type="file" name="image" accept="image/*" class="w-full bg-slate-950 border border-slate-800 text-slate-300"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-add-resort')" class="bg-slate-800 text-slate-300">Cancel</button>
                <button type="submit" class="bg-cyan-400 text-slate-950 font-bold">Save Resort</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-edit-resort" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-start justify-center p-4 overflow-y-auto">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-2xl p-6 space-y-4 my-8">
        <div class="flex justify-between items-center border-b border-slate-800 pb-3">
            <h3 class="font-bold text-white">Edit Resort / Cottage</h3>
            <button onclick="closeModal('modal-edit-resort')" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="form-edit-resort" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div><label class="text-slate-300 block mb-1">Name (ID)</label><input type="text" id="edit-resort-name-id" name="name_id" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Name (EN)</label><input type="text" id="edit-resort-name-en" name="name_en" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Badge (ID)</label><input type="text" id="edit-resort-badge-id" name="badge_id" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Badge (EN)</label><input type="text" id="edit-resort-badge-en" name="badge_en" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Price / Night (IDR)</label><input type="number" id="edit-resort-price" name="price_per_night" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Capacity</label><input type="text" id="edit-resort-capacity" name="capacity" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Size</label><input type="text" id="edit-resort-size" name="size_sqm" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">View Type</label><input type="text" id="edit-resort-view" name="view_type" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Latitude</label><input type="number" step="0.000001" id="edit-resort-lat" name="latitude" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Longitude</label><input type="number" step="0.000001" id="edit-resort-lng" name="longitude" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
            </div>
            <div><label class="text-slate-300 block mb-1">Amenities (comma-separated)</label><input type="text" id="edit-resort-amenities" name="amenities" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
            <div class="grid grid-cols-1 gap-3">
                <div><label class="text-slate-300 block mb-1">Description (ID) — Rich Text &amp; Multi-Foto</label><textarea id="edit-resort-desc-id" name="description_id" rows="3" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
                <div><label class="text-slate-300 block mb-1">Description (EN) — Rich Text &amp; Multi-Foto</label><textarea id="edit-resort-desc-en" name="description_en" rows="3" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
            </div>
            <div><label class="text-slate-300 block mb-1">Replace Photo (Optional)</label><input type="file" name="image" accept="image/*" class="w-full bg-slate-950 border border-slate-800 text-slate-300"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-edit-resort')" class="bg-slate-800 text-slate-300">Cancel</button>
                <button type="submit" class="bg-amber-400 text-slate-950 font-bold">Update Resort</button>
            </div>
        </form>
    </div>
</div>

<!-- MODALS FOR DIVE SITE (ADD / EDIT) -->
<div id="modal-add-divesite" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-start justify-center p-4 overflow-y-auto">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-2xl p-6 space-y-4 my-8">
        <div class="flex justify-between items-center border-b border-slate-800 pb-3">
            <h3 class="font-bold text-white">Add Dive Site</h3>
            <button onclick="closeModal('modal-add-divesite')" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form action="{{ route('admin.divesite.add') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div class="grid grid-cols-3 gap-3">
                <div><label class="text-slate-300 block mb-1">Code</label><input type="text" name="code" required value="SITE G" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Name (ID)</label><input type="text" name="name_id" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Name (EN)</label><input type="text" name="name_en" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
            </div>
            <div class="grid grid-cols-4 gap-3">
                <div><label class="text-slate-300 block mb-1">Depth</label><input type="text" name="depth_range" required value="5 - 28m" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Current</label><input type="text" name="current_level" required value="Moderate" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Visibility</label><input type="text" name="visibility" required value="20 - 30m" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Difficulty</label><input type="text" name="difficulty" required value="All Levels" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="text-slate-300 block mb-1">Latitude</label><input type="number" step="0.000001" name="latitude" required value="-0.613500" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Longitude</label><input type="number" step="0.000001" name="longitude" required value="130.568200" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Highlights (ID)</label><input type="text" name="highlights_id" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Highlights (EN)</label><input type="text" name="highlights_en" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">SOP Notes (ID)</label><input type="text" name="sop_notes_id" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">SOP Notes (EN)</label><input type="text" name="sop_notes_en" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div class="col-span-2"><label class="text-slate-300 block mb-1">Description (ID) — Rich Text &amp; Multi-Foto</label><textarea id="add-ds-desc-id" name="description_id" rows="2" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
                <div class="col-span-2"><label class="text-slate-300 block mb-1">Description (EN) — Rich Text &amp; Multi-Foto</label><textarea id="add-ds-desc-en" name="description_en" rows="2" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
            </div>
            <div><label class="text-slate-300 block mb-1">Photo (Optional)</label><input type="file" name="image" accept="image/*" class="w-full bg-slate-950 border border-slate-800 text-slate-300"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-add-divesite')" class="bg-slate-800 text-slate-300">Cancel</button>
                <button type="submit" class="bg-cyan-400 text-slate-950 font-bold">Save Dive Site</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-edit-divesite" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-start justify-center p-4 overflow-y-auto">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-2xl p-6 space-y-4 my-8">
        <div class="flex justify-between items-center border-b border-slate-800 pb-3">
            <h3 class="font-bold text-white">Edit Dive Site</h3>
            <button onclick="closeModal('modal-edit-divesite')" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="form-edit-divesite" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div class="grid grid-cols-3 gap-3">
                <div><label class="text-slate-300 block mb-1">Code</label><input type="text" id="edit-ds-code" name="code" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Name (ID)</label><input type="text" id="edit-ds-name-id" name="name_id" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Name (EN)</label><input type="text" id="edit-ds-name-en" name="name_en" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
            </div>
            <div class="grid grid-cols-4 gap-3">
                <div><label class="text-slate-300 block mb-1">Depth</label><input type="text" id="edit-ds-depth" name="depth_range" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Current</label><input type="text" id="edit-ds-current" name="current_level" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Visibility</label><input type="text" id="edit-ds-vis" name="visibility" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Difficulty</label><input type="text" id="edit-ds-diff" name="difficulty" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="text-slate-300 block mb-1">Latitude</label><input type="number" step="0.000001" id="edit-ds-lat" name="latitude" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Longitude</label><input type="number" step="0.000001" id="edit-ds-lng" name="longitude" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Highlights (ID)</label><input type="text" id="edit-ds-hl-id" name="highlights_id" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Highlights (EN)</label><input type="text" id="edit-ds-hl-en" name="highlights_en" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">SOP Notes (ID)</label><input type="text" id="edit-ds-sop-id" name="sop_notes_id" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">SOP Notes (EN)</label><input type="text" id="edit-ds-sop-en" name="sop_notes_en" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div class="col-span-2"><label class="text-slate-300 block mb-1">Description (ID) — Rich Text &amp; Multi-Foto</label><textarea id="edit-ds-desc-id" name="description_id" rows="2" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
                <div class="col-span-2"><label class="text-slate-300 block mb-1">Description (EN) — Rich Text &amp; Multi-Foto</label><textarea id="edit-ds-desc-en" name="description_en" rows="2" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
            </div>
            <div><label class="text-slate-300 block mb-1">Replace Photo (Optional)</label><input type="file" name="image" accept="image/*" class="w-full bg-slate-950 border border-slate-800 text-slate-300"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-edit-divesite')" class="bg-slate-800 text-slate-300">Cancel</button>
                <button type="submit" class="bg-amber-400 text-slate-950 font-bold">Update Dive Site</button>
            </div>
        </form>
    </div>
</div>

<!-- MODALS FOR ACTIVITY (ADD / EDIT) -->
<div id="modal-add-activity" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-start justify-center p-4 overflow-y-auto">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-2xl p-6 space-y-4 my-8">
        <div class="flex justify-between items-center border-b border-slate-800 pb-3">
            <h3 class="font-bold text-white">Add Island Activity</h3>
            <button onclick="closeModal('modal-add-activity')" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form action="{{ route('admin.activity.add') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="text-slate-300 block mb-1">Pillar</label>
                    <select name="pillar" required class="w-full bg-slate-950 border border-slate-800 text-white">
                        <option value="conservation">Conservation</option>
                        <option value="birdwatching">Birdwatching</option>
                        <option value="culture">Culture &amp; Tradition</option>
                        <option value="safari">Kayak &amp; Safari</option>
                    </select>
                </div>
                <div><label class="text-slate-300 block mb-1">Title (ID)</label><input type="text" name="title_id" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Title (EN)</label><input type="text" name="title_en" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div><label class="text-slate-300 block mb-1">Duration</label><input type="text" name="duration" required value="2 - 3 Hours" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Best Time</label><input type="text" name="best_time" value="08:00 WIT" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Price (IDR)</label><input type="number" name="price" required value="300000" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="text-slate-300 block mb-1">Impact Note (ID)</label><input type="text" name="impact_note_id" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Impact Note (EN)</label><input type="text" name="impact_note_en" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div class="col-span-2"><label class="text-slate-300 block mb-1">Description (ID) — Rich Text &amp; Multi-Foto</label><textarea id="add-ds-desc-id" name="description_id" rows="2" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
                <div class="col-span-2"><label class="text-slate-300 block mb-1">Description (EN) — Rich Text &amp; Multi-Foto</label><textarea id="add-ds-desc-en" name="description_en" rows="2" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
            </div>
            <div><label class="text-slate-300 block mb-1">Photo (Optional)</label><input type="file" name="image" accept="image/*" class="w-full bg-slate-950 border border-slate-800 text-slate-300"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-add-activity')" class="bg-slate-800 text-slate-300">Cancel</button>
                <button type="submit" class="bg-cyan-400 text-slate-950 font-bold">Save Activity</button>
            </div>
        </form>
    </div>
</div>

<div id="modal-edit-activity" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-start justify-center p-4 overflow-y-auto">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-2xl p-6 space-y-4 my-8">
        <div class="flex justify-between items-center border-b border-slate-800 pb-3">
            <h3 class="font-bold text-white">Edit Island Activity</h3>
            <button onclick="closeModal('modal-edit-activity')" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <form id="form-edit-activity" method="POST" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="text-slate-300 block mb-1">Pillar</label>
                    <select id="edit-act-pillar" name="pillar" required class="w-full bg-slate-950 border border-slate-800 text-white">
                        <option value="conservation">Conservation</option>
                        <option value="birdwatching">Birdwatching</option>
                        <option value="culture">Culture &amp; Tradition</option>
                        <option value="safari">Kayak &amp; Safari</option>
                    </select>
                </div>
                <div><label class="text-slate-300 block mb-1">Title (ID)</label><input type="text" id="edit-act-title-id" name="title_id" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Title (EN)</label><input type="text" id="edit-act-title-en" name="title_en" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div><label class="text-slate-300 block mb-1">Duration</label><input type="text" id="edit-act-duration" name="duration" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Best Time</label><input type="text" id="edit-act-time" name="best_time" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Price (IDR)</label><input type="number" id="edit-act-price" name="price" required class="w-full bg-slate-950 border border-slate-800 text-white"></div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div><label class="text-slate-300 block mb-1">Impact Note (ID)</label><input type="text" id="edit-act-impact-id" name="impact_note_id" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div><label class="text-slate-300 block mb-1">Impact Note (EN)</label><input type="text" id="edit-act-impact-en" name="impact_note_en" class="w-full bg-slate-950 border border-slate-800 text-white"></div>
                <div class="col-span-2"><label class="text-slate-300 block mb-1">Description (ID) — Rich Text &amp; Multi-Foto</label><textarea id="edit-act-desc-id" name="description_id" rows="2" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
                <div class="col-span-2"><label class="text-slate-300 block mb-1">Description (EN) — Rich Text &amp; Multi-Foto</label><textarea id="edit-act-desc-en" name="description_en" rows="2" class="rich-editor rich-editor-sm w-full bg-slate-950 border border-slate-800 text-white"></textarea></div>
            </div>
            <div><label class="text-slate-300 block mb-1">Replace Photo (Optional)</label><input type="file" name="image" accept="image/*" class="w-full bg-slate-950 border border-slate-800 text-slate-300"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-edit-activity')" class="bg-slate-800 text-slate-300">Cancel</button>
                <button type="submit" class="bg-amber-400 text-slate-950 font-bold">Update Activity</button>
            </div>
        </form>
    </div>
</div>
