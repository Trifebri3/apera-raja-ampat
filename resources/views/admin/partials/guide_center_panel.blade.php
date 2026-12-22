<!-- PANDUAN LENGKAP PENGELOLA WEB (GUIDE CENTER) -->
<div id="panel-tab-guide" class="hidden space-y-8">
    <div class="border-b border-slate-800 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h3 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-book-bookmark text-cyan-400"></i> Pusat Panduan Pengelola Website
            </h3>
            <p class="text-xs text-slate-400 mt-1">
                Panduan lengkap step-by-step agar tim pengelola dapat memperbarui seluruh konten, foto, peta, artikel, dan memantau analisis secara mandiri.
            </p>
        </div>
        <a href="{{ route('admin.section', 'analytics') }}" class="px-4 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-[#153D46] text-xs font-bold rounded-xl shadow-xs">
            <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Dashboard Analisis
        </a>
    </div>

    <!-- Peta 4 Menu Utama -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3">
            <div class="flex items-center gap-2.5 text-cyan-400 font-extrabold uppercase text-xs tracking-wider">
                <span class="h-7 w-7 rounded-lg bg-cyan-400/15 flex items-center justify-center">1</span>
                Kelompok Menu: ANALISIS
            </div>
            <ul class="text-xs text-slate-300 space-y-2 leading-relaxed list-disc pl-5">
                <li><strong>Dashboard Analisis:</strong> Menampilkan statistik pengunjung 14 hari terakhir, halaman paling populer, perangkat (HP/Laptop), bahasa (ID/EN), kesehatan terumbu karang, dan grafik pendapatan paket. Klik <em>Refresh Live Data</em> untuk melihat data terbaru detik ini juga.</li>
                <li><strong>Booking &amp; Sertifikat:</strong> Memeriksa pesanan paket wisata dari tamu. Klik tombol <em>Approve Certificate</em> setelah tamu menyelesaikan kegiatan konservasi agar sertifikat digital otomatis aktif.</li>
            </ul>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3">
            <div class="flex items-center gap-2.5 text-emerald-400 font-extrabold uppercase text-xs tracking-wider">
                <span class="h-7 w-7 rounded-lg bg-emerald-400/15 flex items-center justify-center">2</span>
                Kelompok Menu: KONTEN &amp; KATALOG
            </div>
            <ul class="text-xs text-slate-300 space-y-2 leading-relaxed list-disc pl-5">
                <li><strong>Katalog Resorts:</strong> Mengatur daftar pondok atas air/saung di halaman <code>/resorts</code> beserta harga, kapasitas, fasilitas, foto, dan titik peta.</li>
                <li><strong>Titik Selam (Diving):</strong> Mengatur daftar dive site (Site A–F), kedalaman, arus, biota unggulan, SOP keselamatan, dan koordinat peta di <code>/diving</code>.</li>
                <li><strong>Aktivitas &amp; Budaya:</strong> Mengatur kegiatan di 4 pilar (Konservasi, Cendrawasih, Budaya/Noken, Kayak &amp; Safari) pada halaman <code>/activities</code>.</li>
                <li><strong>Katalog Pasar Lokal (UMKM):</strong> Mengatur produk kerajinan mama Papua (Noken, VCO, Madu) beserta nomor WhatsApp dan stok di <code>/commerce</code>.</li>
                <li><strong>Zona Konservasi, Titik Peta GIS, Galeri Foto, Paket Wisata, &amp; Tim:</strong> Semua perubahan langsung tampil real-time di website publik.</li>
            </ul>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3">
            <div class="flex items-center gap-2.5 text-violet-400 font-extrabold uppercase text-xs tracking-wider">
                <span class="h-7 w-7 rounded-lg bg-violet-400/15 flex items-center justify-center">3</span>
                Kelompok Menu: ARTIKEL / BERITA
            </div>
            <ul class="text-xs text-slate-300 space-y-2 leading-relaxed list-disc pl-5">
                <li>Dilengkapi <strong>Rich Text Editor</strong> (seperti Microsoft Word / WordPress).</li>
                <li>Bisa menulis artikel panjang tanpa batas, membuat judul/subjudul (H1–H3), daftar poin, kutipan, link, dan <strong>menyisipkan banyak foto langsung di tengah-tengah tulisan</strong>.</li>
                <li>Artikel otomatis tampil di halaman <code>/education</code> dan Beranda.</li>
            </ul>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-3">
            <div class="flex items-center gap-2.5 text-amber-400 font-extrabold uppercase text-xs tracking-wider">
                <span class="h-7 w-7 rounded-lg bg-amber-400/15 flex items-center justify-center">4</span>
                Kelompok Menu: KONFIGURASI WEB
            </div>
            <ul class="text-xs text-slate-300 space-y-2 leading-relaxed list-disc pl-5">
                <li>Mengubah judul utama, deskripsi (Bahasa Indonesia &amp; Inggris), dan foto banner untuk seluruh halaman website.</li>
                <li>Mengubah video latar belakang YouTube di Beranda cukup dengan mengganti <strong>YouTube Video ID</strong>.</li>
                <li>Mengatur kontak resmi website (Nomor WhatsApp, Email, dan Tagline Brand).</li>
            </ul>
        </div>
    </div>

    <!-- Panduan Teknis Praktis -->
    <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-5">
        <h4 class="text-sm font-bold text-white uppercase tracking-wider border-b border-slate-800 pb-3">
            <i class="fa-solid fa-wand-magic-sparkles text-cyan-400 mr-1.5"></i> Panduan Teknis Praktis (Sering Ditanyakan)
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 text-xs text-slate-300">
            <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 space-y-2">
                <div class="font-bold text-cyan-400"><i class="fa-solid fa-images mr-1"></i> 1. Cara Upload Banyak Foto di Artikel</div>
                <ol class="list-decimal pl-4 space-y-1 leading-relaxed">
                    <li>Buka menu <strong>Artikel &amp; Berita</strong> lalu klik <strong>Write Article</strong> atau ikon Edit.</li>
                    <li>Letakkan kursor di posisi teks tempat foto ingin disisipkan.</li>
                    <li>Klik ikon <strong>Gambar (Photo)</strong> di toolbar editor.</li>
                    <li>Anda bisa memilih <strong>beberapa foto sekaligus</strong> (tahan Ctrl saat memilih file). Foto akan otomatis terunggah dan tampil di artikel!</li>
                </ol>
            </div>

            <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 space-y-2">
                <div class="font-bold text-emerald-400"><i class="fa-solid fa-location-dot mr-1"></i> 2. Cara Ambil Koordinat GPS (Lat/Lng)</div>
                <ol class="list-decimal pl-4 space-y-1 leading-relaxed">
                    <li>Buka <strong>Google Maps</strong> di browser.</li>
                    <li>Klik kanan tepat di titik lokasi Pulau Dayan / Dive Site yang diinginkan.</li>
                    <li>Klik angka koordinat paling atas (contoh: <code>-0.612200, 130.565100</code>) untuk menyalin.</li>
                    <li>Angka pertama masukkan ke <strong>Latitude</strong>, angka kedua masukkan ke <strong>Longitude</strong>.</li>
                </ol>
            </div>

            <div class="p-4 rounded-xl bg-slate-950 border border-slate-800 space-y-2">
                <div class="font-bold text-amber-400"><i class="fa-brands fa-youtube mr-1"></i> 3. Cara Ambil YouTube Video ID</div>
                <ol class="list-decimal pl-4 space-y-1 leading-relaxed">
                    <li>Buka video YouTube yang ingin dijadikan latar Beranda.</li>
                    <li>Lihat alamat URL-nya, misal:<br><code>youtube.com/watch?v=<strong>A6rSeLzvClg</strong></code></li>
                    <li>Salin hanya kode 11 karakter setelah <code>v=</code> (yaitu <code>A6rSeLzvClg</code>).</li>
                    <li>Tempelkan di menu <strong>Konfigurasi Web &rarr; Hero Background YouTube Video ID</strong>.</li>
                </ol>
            </div>
        </div>
    </div>

    <!-- Aturan Foto & Bahasa -->
    <div class="bg-emerald-950/20 border border-emerald-500/25 rounded-2xl p-5 text-xs text-slate-300 flex flex-col sm:flex-row items-start gap-4">
        <div class="h-10 w-10 rounded-xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center shrink-0 text-lg">
            <i class="fa-solid fa-shield-check"></i>
        </div>
        <div class="space-y-1 leading-relaxed">
            <div class="font-bold text-emerald-300 uppercase tracking-wider">Standar Foto &amp; Dual Bahasa (ID / EN)</div>
            <p>
                &bull; <strong>Ukuran Foto:</strong> Foto sampul maksimal <strong>2MB</strong>, sedangkan foto di dalam editor artikel maksimal <strong>5MB per foto</strong> (format JPG, PNG, atau WEBP). Sistem otomatis mengompres ukuran foto agar website tetap cepat diakses.<br>
                &bull; <strong>Dual Bahasa:</strong> Selalu isi kolom <strong>(ID)</strong> untuk pengunjung Indonesia dan <strong>(EN)</strong> untuk wisatawan mancanegara agar tombol ganti bahasa di website tampil sempurna.
            </p>
        </div>
    </div>
</div>
