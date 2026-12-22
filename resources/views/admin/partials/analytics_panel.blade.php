<!-- 0. LIVE ANALYTICS & INTELLIGENCE DASHBOARD -->
<div id="panel-tab-analytics" class="space-y-8">
    <!-- Header & Live Refresh -->
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-800 pb-4">
        <div>
            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-chart-line text-cyan-400"></i> Live Analytics &amp; Operations Intelligence
            </h3>
            <p class="text-xs text-slate-400 mt-0.5">
                Real-time visitor telemetry, booking revenue, ecological impact &amp; dynamic content metrics.
                <span class="text-cyan-400 font-semibold ml-1" id="analytics-updated-at">Updated: {{ $analytics['generated_at'] }}</span>
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.section', 'guide') }}" class="px-3.5 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-[#153D46] font-bold text-xs uppercase tracking-wider rounded-xl transition-all flex items-center gap-1.5">
                <i class="fa-solid fa-book-bookmark"></i> Panduan Lengkap
            </a>
            <button type="button" onclick="refreshLiveAnalytics()" id="btn-refresh-analytics" class="btn-ocean-solid px-4 py-2 bg-[#153D46] hover:bg-[#0F2C33] text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all shadow-sm flex items-center gap-2 cursor-pointer">
                <i class="fa-solid fa-arrows-rotate" id="icon-refresh-analytics"></i> Refresh Live Data
            </button>
        </div>
    </div>

    @include('admin.partials.feature_guide', [
        'title' => 'Dashboard Analisis Real-Time',
        'summary' => 'Memantau jumlah pengunjung harian, halaman terpopuler, kesehatan terumbu karang, dan pendapatan booking secara otomatis.',
        'publicUrl' => route('home'),
        'steps' => [
            'Setiap pengunjung yang membuka halaman website publik otomatis tercatat ke database (tidak perlu input manual).',
            'Klik tombol <strong>Refresh Live Data</strong> di kanan atas untuk memperbarui grafik dan angka KPI secara langsung tanpa reload halaman.',
            'Klik salah satu kartu di kotak <strong>Dynamic Database Modules</strong> (kanan bawah) untuk langsung melompat ke menu pengelolaan konten terkait.',
        ],
        'tips' => 'Perhatikan angka <strong>Pending Cert</strong> pada kartu Booking Revenue — jika lebih dari 0, buka menu <strong>Booking &amp; Sertifikat</strong> untuk menyetujui sertifikat tamu.'
    ])

    <!-- KPI Row (4 Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <!-- KPI 1: Traffic -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2 shadow">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Page Views (14 Days)</span>
                <span class="h-9 w-9 rounded-xl bg-cyan-500/10 text-cyan-400 flex items-center justify-center"><i class="fa-solid fa-eye"></i></span>
            </div>
            <div class="text-3xl font-extrabold text-white" id="kpi-views-14d">{{ number_format($analytics['traffic']['total_views_14d']) }}</div>
            <div class="flex items-center justify-between text-xs text-slate-400 pt-1 border-t border-slate-800/80">
                <span>Unique: <strong class="text-cyan-400" id="kpi-uniques-14d">{{ number_format($analytics['traffic']['unique_visitors_14d']) }}</strong></span>
                <span>Today: <strong class="text-emerald-400" id="kpi-views-today">{{ number_format($analytics['traffic']['today_views']) }}</strong></span>
            </div>
        </div>

        <!-- KPI 2: Bookings & Revenue -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2 shadow">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Booking Revenue</span>
                <span class="h-9 w-9 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center"><i class="fa-solid fa-sack-dollar"></i></span>
            </div>
            <div class="text-2xl font-extrabold text-white" id="kpi-revenue">Rp {{ number_format($analytics['bookings']['revenue'], 0, ',', '.') }}</div>
            <div class="flex items-center justify-between text-xs text-slate-400 pt-1 border-t border-slate-800/80">
                <span>Bookings: <strong class="text-white" id="kpi-bookings-total">{{ $analytics['bookings']['total'] }}</strong></span>
                <span>Pending Cert: <strong class="text-amber-400" id="kpi-pending-certs">{{ $analytics['bookings']['pending_certificates'] }}</strong></span>
            </div>
        </div>

        <!-- KPI 3: Conservation Impact -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2 shadow">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Blue Carbon &amp; Bio Index</span>
                <span class="h-9 w-9 rounded-xl bg-teal-500/10 text-teal-400 flex items-center justify-center"><i class="fa-solid fa-seedling"></i></span>
            </div>
            <div class="text-3xl font-extrabold text-white" id="kpi-carbon">{{ number_format($analytics['conservation']['carbon_stock'], 1) }} <span class="text-sm font-semibold text-teal-400">tons</span></div>
            <div class="flex items-center justify-between text-xs text-slate-400 pt-1 border-t border-slate-800/80">
                <span>Avg Bio: <strong class="text-emerald-400" id="kpi-bio">{{ $analytics['conservation']['avg_biodiversity'] }}/10</strong></span>
                <span>Trip Offset: <strong class="text-cyan-400" id="kpi-offset">{{ number_format($analytics['conservation']['booking_offset'], 1) }} kg</strong></span>
            </div>
        </div>

        <!-- KPI 4: Dynamic CMS Inventory -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2 shadow">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dynamic Content Items</span>
                <span class="h-9 w-9 rounded-xl bg-violet-500/10 text-violet-400 flex items-center justify-center"><i class="fa-solid fa-layer-group"></i></span>
            </div>
            <div class="text-3xl font-extrabold text-white" id="kpi-inventory-total">
                {{ array_sum($analytics['inventory']) }}
            </div>
            <div class="flex items-center justify-between text-xs text-slate-400 pt-1 border-t border-slate-800/80">
                <span>Resorts: <strong class="text-white">{{ $analytics['inventory']['resorts'] }}</strong></span>
                <span>Dives: <strong class="text-white">{{ $analytics['inventory']['dive_sites'] }}</strong></span>
                <span>Acts: <strong class="text-white">{{ $analytics['inventory']['activities'] }}</strong></span>
            </div>
        </div>
    </div>

    <!-- Primary Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- 14-Day Traffic Trend -->
        <div class="lg:col-span-8 bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider">Visitor Traffic Trend (Last 14 Days)</h4>
                    <p class="text-xs text-slate-400">Total page views vs unique daily visitors</p>
                </div>
                <span class="px-2.5 py-1 rounded-lg bg-cyan-500/10 text-cyan-400 text-[10px] font-bold uppercase tracking-wider">Live Middleware</span>
            </div>
            <div class="h-72">
                <canvas id="chart-traffic-trend"></canvas>
            </div>
        </div>

        <!-- Top Pages -->
        <div class="lg:col-span-4 bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow space-y-4">
            <div>
                <h4 class="text-sm font-bold text-white uppercase tracking-wider">Most Visited Pages</h4>
                <p class="text-xs text-slate-400">Top routes in the last 14 days</p>
            </div>
            <div class="h-72">
                <canvas id="chart-top-pages"></canvas>
            </div>
        </div>
    </div>

    <!-- Secondary Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Conservation Zone Health -->
        <div class="lg:col-span-4 bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow space-y-4">
            <div>
                <h4 class="text-sm font-bold text-white uppercase tracking-wider">Conservation Zone Health</h4>
                <p class="text-xs text-slate-400">Reef &amp; mangrove ecosystem status</p>
            </div>
            <div class="h-60 flex items-center justify-center">
                <canvas id="chart-zone-health"></canvas>
            </div>
        </div>

        <!-- Device & Language Breakdown -->
        <div class="lg:col-span-4 bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider">Device &amp; Language</h4>
                    <p class="text-xs text-slate-400">Audience platform distribution</p>
                </div>
                <div class="flex gap-1.5 text-[10px] font-bold">
                    <span class="px-2 py-0.5 rounded bg-slate-800 text-cyan-400" id="locale-id-badge">ID: {{ $analytics['traffic']['locales']['id'] }}</span>
                    <span class="px-2 py-0.5 rounded bg-slate-800 text-emerald-400" id="locale-en-badge">EN: {{ $analytics['traffic']['locales']['en'] }}</span>
                </div>
            </div>
            <div class="h-60 flex items-center justify-center">
                <canvas id="chart-devices"></canvas>
            </div>
        </div>

        <!-- Revenue by Experience -->
        <div class="lg:col-span-4 bg-slate-900 border border-slate-800 rounded-2xl p-6 shadow space-y-4">
            <div>
                <h4 class="text-sm font-bold text-white uppercase tracking-wider">Revenue by Package</h4>
                <p class="text-xs text-slate-400">Top earning eco-tour experiences</p>
            </div>
            <div class="h-60">
                <canvas id="chart-revenue-exp"></canvas>
            </div>
        </div>
    </div>

    <!-- Bottom Row: Recent Bookings + Content Inventory Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow">
            <div class="px-6 py-4 border-b border-slate-800 flex items-center justify-between">
                <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Recent Guest Bookings</h4>
                <a href="{{ route('admin.section', 'bookings') }}" class="text-xs text-[#153D46] hover:underline font-bold">Manage All &rarr;</a>
            </div>
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-950 text-slate-400 uppercase font-bold">
                        <th class="py-3 px-4">Guest</th>
                        <th class="py-3 px-4">Experience</th>
                        <th class="py-3 px-4">Total</th>
                        <th class="py-3 px-4">Certificate</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($analytics['bookings']['recent'] as $b)
                    <tr class="hover:bg-slate-800/30">
                        <td class="py-3 px-4 font-bold text-white">{{ $b->guest_name }}<div class="text-[10px] text-slate-400 font-normal">{{ $b->booking_date }}</div></td>
                        <td class="py-3 px-4 text-slate-300">{{ $b->experience->title ?? '-' }}</td>
                        <td class="py-3 px-4 font-semibold text-emerald-400">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                        <td class="py-3 px-4">
                            @if($b->certificate_status === 'approved')
                                <span class="px-2 py-0.5 rounded bg-emerald-500/15 text-emerald-400 font-bold text-[10px] uppercase">Approved</span>
                            @else
                                <span class="px-2 py-0.5 rounded bg-amber-500/15 text-amber-400 font-bold text-[10px] uppercase">Pending</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="py-6 text-center text-slate-500">No bookings recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="lg:col-span-5 bg-white border border-slate-200 rounded-2xl p-6 shadow-xs space-y-4">
            <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider">Akses Cepat Modul Konten</h4>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <a href="{{ route('admin.section', 'resorts') }}" class="p-3.5 bg-slate-50 hover:bg-sky-50 border border-slate-200 hover:border-[#153D46] rounded-xl text-left transition-colors block">
                    <div class="text-slate-500 font-semibold">Resorts &amp; Cottages</div>
                    <div class="text-xl font-extrabold text-[#153D46] mt-0.5">{{ $analytics['inventory']['resorts'] }}</div>
                </a>
                <a href="{{ route('admin.section', 'divesites') }}" class="p-3.5 bg-slate-50 hover:bg-sky-50 border border-slate-200 hover:border-[#153D46] rounded-xl text-left transition-colors block">
                    <div class="text-slate-500 font-semibold">Dive Sites (A–F)</div>
                    <div class="text-xl font-extrabold text-[#153D46] mt-0.5">{{ $analytics['inventory']['dive_sites'] }}</div>
                </a>
                <a href="{{ route('admin.section', 'activities') }}" class="p-3.5 bg-slate-50 hover:bg-sky-50 border border-slate-200 hover:border-[#153D46] rounded-xl text-left transition-colors block">
                    <div class="text-slate-500 font-semibold">Aktivitas &amp; Budaya</div>
                    <div class="text-xl font-extrabold text-[#153D46] mt-0.5">{{ $analytics['inventory']['activities'] }}</div>
                </a>
                <a href="{{ route('admin.section', 'products') }}" class="p-3.5 bg-slate-50 hover:bg-emerald-50 border border-slate-200 hover:border-emerald-500 rounded-xl text-left transition-colors block">
                    <div class="text-slate-500 font-semibold">Pasar Lokal UMKM</div>
                    <div class="text-xl font-extrabold text-emerald-600 mt-0.5">{{ $analytics['inventory']['products'] }}</div>
                </a>
                <a href="{{ route('admin.section', 'conservation') }}" class="p-3.5 bg-slate-50 hover:bg-teal-50 border border-slate-200 hover:border-teal-500 rounded-xl text-left transition-colors block">
                    <div class="text-slate-500 font-semibold">Zona Konservasi</div>
                    <div class="text-xl font-extrabold text-teal-600 mt-0.5">{{ $analytics['inventory']['conservation_areas'] }}</div>
                </a>
                <a href="{{ route('admin.section', 'articles') }}" class="p-3.5 bg-slate-50 hover:bg-violet-50 border border-slate-200 hover:border-violet-500 rounded-xl text-left transition-colors block">
                    <div class="text-slate-500 font-semibold">Artikel &amp; Berita</div>
                    <div class="text-xl font-extrabold text-violet-600 mt-0.5">{{ $analytics['inventory']['articles'] }}</div>
                </a>
            </div>
        </div>
    </div>
</div>
