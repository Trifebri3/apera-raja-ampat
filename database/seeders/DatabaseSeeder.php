<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Spot;
use App\Models\ConservationArea;
use App\Models\Experience;
use App\Models\Product;
use App\Models\Article;
use App\Models\GalleryItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Admin & Traveler Accounts (Idempotent)
        User::updateOrCreate(
            ['email' => 'admin@dayandive.com'],
            [
                'name' => 'Admin Dayan',
                'password' => bcrypt('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@apera.id'],
            [
                'name' => 'Admin APERA Foundation',
                'password' => bcrypt('apera2026'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'traveler@example.com'],
            [
                'name' => 'John Doe',
                'password' => bcrypt('password123'),
                'role' => 'user',
            ]
        );

        // 2. Seed spots for Eco Map
        Spot::create([
            'name' => 'Dayan Dive Homestay & Eco Lodge',
            'category' => 'homestay',
            'latitude' => -0.612200,
            'longitude' => 130.565100,
            'description' => 'Homestay tradisional ramah lingkungan dengan pemandangan langsung ke perairan Raja Ampat yang jernih. Dibangun menggunakan bahan bambu dan atap rumbia lokal.',
            'image' => 'homestay_lodge.webp',
        ]);

        Spot::create([
            'name' => 'Dayan House Reef (Dive Spot)',
            'category' => 'dive_spot',
            'latitude' => -0.613500,
            'longitude' => 130.568200,
            'description' => 'Terumbu karang rumah yang spektakuler, rumah bagi ratusan spesies ikan karang, penyu, dan terkadang hiu karang blacktip. Sangat ideal untuk night dive.',
            'health_status' => 'good',
            'biodiversity_info' => 'H95 (Indeks Keanekaragaman Tinggi)',
            'image' => 'house_reef.webp',
        ]);

        Spot::create([
            'name' => 'Dayan South Wall (Dive Spot)',
            'category' => 'dive_spot',
            'latitude' => -0.616200,
            'longitude' => 130.566100,
            'description' => 'Dinding karang vertikal sedalam 30 meter dengan terumbu karang kipas (gorgonian) yang besar dan arus sedang yang membawa banyak pelagis.',
            'health_status' => 'good',
            'biodiversity_info' => 'H88 (Indeks Keanekaragaman Tinggi)',
            'image' => 'south_wall.webp',
        ]);

        Spot::create([
            'name' => 'Manta Sandy Dayan (Dive & Snorkel Spot)',
            'category' => 'dive_spot',
            'latitude' => -0.608000,
            'longitude' => 130.575000,
            'description' => 'Cleaning station untuk Manta Ray raksasa. Wisatawan diwajibkan mengikuti protokol menjaga jarak agar tidak mengganggu Manta.',
            'health_status' => 'warning',
            'biodiversity_info' => 'Spesies Dilindungi: Manta Ray (Manta alfredi)',
            'image' => 'manta_sandy.webp',
        ]);

        Spot::create([
            'name' => 'Dermaga Utama Dayan',
            'category' => 'port',
            'latitude' => -0.611500,
            'longitude' => 130.564500,
            'description' => 'Dermaga kayu tradisional tempat kapal wisata bersandar. Titik kedatangan utama di Pulau Dayan.',
            'image' => 'jetty.webp',
        ]);

        Spot::create([
            'name' => 'Dayan Mangrove Conservation Sanctuary',
            'category' => 'mangrove',
            'latitude' => -0.610500,
            'longitude' => 130.561000,
            'description' => 'Kawasan hutan mangrove yang dilindungi dan direstorasi oleh komunitas lokal sejak 2017. Berfungsi penting sebagai pemijahan ikan.',
            'health_status' => 'warning',
            'biodiversity_info' => 'Restorasi Aktif: 2,500 Bibit Mangrove Baru',
            'image' => 'mangrove_sanctuary.webp',
        ]);

        Spot::create([
            'name' => 'Coral Nursery Zone B (Rehabilitation)',
            'category' => 'coral',
            'latitude' => -0.615000,
            'longitude' => 130.567000,
            'description' => 'Zona rehabilitasi terumbu karang aktif menggunakan metode struktur laba-laba baja (spider frame) untuk mempercepat pertumbuhan karang meja.',
            'health_status' => 'critical',
            'biodiversity_info' => 'Kerusakan Akibat Badai & Kenaikan Suhu Air Laut',
            'image' => 'coral_nursery.webp',
        ]);

        Spot::create([
            'name' => 'Kios Kerajinan Mama Maria (UMKM)',
            'category' => 'umkm',
            'latitude' => -0.612500,
            'longitude' => 130.564000,
            'description' => 'Kios kerajinan tangan lokal yang memproduksi tas noken, anyaman rumbia, dan ukiran kayu bertema biota laut khas Raja Ampat.',
            'image' => 'mama_maria_kios.webp',
        ]);

        // 3. Seed conservation areas with GPS center points and polygon coordinates
        $areas = [
            [
                'health_status' => 'good',
                'biodiversity_index' => 9.8,
                'carbon_stock' => 780.50,
                'tourist_activity' => 'High',
                'recent_activity' => 'Reef health survey conducted',
                'location_name_id' => 'Terumbu Karang Rumah Dayan (House Reef)',
                'location_name_en' => 'Dayan House Reef',
                'description_id' => 'Terumbu karang utama tepat di depan homestay. Memiliki keanekaragaman biota laut yang sangat padat dan menjadi lokasi utama penyelaman malam.',
                'description_en' => 'The primary coral reef directly in front of the homestay. Hosts a dense concentration of marine biodiversity and serves as a premier night diving location.',
                'latitude' => -0.613500,
                'longitude' => 130.568200,
                'polygon_coords' => json_encode([
                    [-0.6139, 130.5678],
                    [-0.6131, 130.5678],
                    [-0.6131, 130.5686],
                    [-0.6139, 130.5686]
                ]),
                'image' => 'https://images.unsplash.com/photo-1546026423-cc4642628d2b',
            ],
            [
                'health_status' => 'warning',
                'biodiversity_index' => 6.4,
                'carbon_stock' => 480.00,
                'tourist_activity' => 'Medium',
                'recent_activity' => 'Monitored for crown-of-thorns starfish',
                'location_name_id' => 'Zona Pembibitan Karang B',
                'location_name_en' => 'Coral Nursery Zone B',
                'description_id' => 'Kawasan transplantasi terumbu karang menggunakan metode spider frame. Saat ini dipantau secara rutin oleh ranger lokal dari bintang laut mahkota duri.',
                'description_en' => 'Coral reef transplantation site using the spider frame method. Currently under routine monitoring by local rangers for crown-of-thorns starfish.',
                'latitude' => -0.615000,
                'longitude' => 130.567000,
                'polygon_coords' => json_encode([
                    [-0.6154, 130.5666],
                    [-0.6146, 130.5666],
                    [-0.6146, 130.5674],
                    [-0.6154, 130.5674]
                ]),
                'image' => 'https://images.unsplash.com/photo-1582967788606-a171c1080cb0',
            ],
            [
                'health_status' => 'critical',
                'biodiversity_index' => 3.2,
                'carbon_stock' => 180.20,
                'tourist_activity' => 'None',
                'recent_activity' => 'Algal bloom warning',
                'location_name_id' => 'Manta Sandy Dayan',
                'location_name_en' => 'Manta Sandy Dayan',
                'description_id' => 'Situs berpasir dangkal tempat berkumpulnya pari manta karang untuk dibersihkan oleh ikan pembersih (wrasse). Akses wisatawan dibatasi ketat.',
                'description_en' => 'A shallow sandy site where reef manta rays congregate to be cleaned by cleaner wrasse. Tourist access is strictly restricted.',
                'latitude' => -0.608000,
                'longitude' => 130.575000,
                'polygon_coords' => json_encode([
                    [-0.6084, 130.5746],
                    [-0.6076, 130.5746],
                    [-0.6076, 130.5754],
                    [-0.6084, 130.5754]
                ]),
                'image' => 'https://images.unsplash.com/photo-1682687220063-4742bd7fd53c',
            ],
            [
                'health_status' => 'warning',
                'biodiversity_index' => 5.9,
                'carbon_stock' => 510.40,
                'tourist_activity' => 'High',
                'recent_activity' => 'Mangrove planting event',
                'location_name_id' => 'Suaka Hutan Mangrove Dayan',
                'location_name_en' => 'Dayan Mangrove Conservation Sanctuary',
                'description_id' => 'Hutan bakau pesisir yang rimbun sebagai pembibitan alami untuk ikan karang kecil dan kepiting kelapa. Lokasi penanaman mangrove aktif oleh sukarelawan.',
                'description_en' => 'Lush coastal mangrove forest serving as a natural nursery for juvenile reef fish and coconut crabs. Active mangrove planting site by volunteers.',
                'latitude' => -0.610500,
                'longitude' => 130.561000,
                'polygon_coords' => json_encode([
                    [-0.6109, 130.5606],
                    [-0.6101, 130.5606],
                    [-0.6101, 130.5614],
                    [-0.6109, 130.5614]
                ]),
                'image' => 'https://images.unsplash.com/photo-1506929562872-bb421503ef21',
            ],
            [
                'health_status' => 'critical',
                'biodiversity_index' => 2.8,
                'carbon_stock' => 120.00,
                'tourist_activity' => 'None',
                'recent_activity' => 'Coral bleaching observed',
                'location_name_id' => 'Dinding Karang Selatan Dayan',
                'location_name_en' => 'Dayan South Wall',
                'description_id' => 'Dinding terumbu karang vertikal sedalam 30 meter. Kaya akan terumbu karang kipas raksasa (gorgonian) dan dipantau karena pemutihan karang ringan akibat kenaikan suhu air laut.',
                'description_en' => 'A vertical 30-meter reef wall. Rich in giant sea fans (gorgonians) and monitored for minor coral bleaching due to elevated seawater temperatures.',
                'latitude' => -0.616200,
                'longitude' => 130.566100,
                'polygon_coords' => json_encode([
                    [-0.6166, 130.5657],
                    [-0.6158, 130.5657],
                    [-0.6158, 130.5665],
                    [-0.6166, 130.5665]
                ]),
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
            ],
            [
                'health_status' => 'good',
                'biodiversity_index' => 8.2,
                'carbon_stock' => 320.00,
                'tourist_activity' => 'Medium',
                'recent_activity' => 'Seagrass health audit',
                'location_name_id' => 'Padang Lamun Timur Dayan',
                'location_name_en' => 'Dayan East Seagrass Meadow',
                'description_id' => 'Kawasan padang lamun dangkal di timur pulau Dayan yang menjadi habitat dugong dan penyu hijau makan. Sangat penting bagi keseimbangan karbon.',
                'description_en' => 'Shallow seagrass bed on the east of Dayan Island that serves as a feeding habitat for dugongs and green sea turtles. Highly crucial for carbon balance.',
                'latitude' => -0.611500,
                'longitude' => 130.569500,
                'polygon_coords' => json_encode([
                    [-0.6119, 130.5691],
                    [-0.6111, 130.5691],
                    [-0.6111, 130.5699],
                    [-0.6119, 130.5699]
                ]),
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e',
            ]
        ];

        foreach ($areas as $area) {
            ConservationArea::create($area);
        }

        // 4. Seed experiences (Adventures / Packages)
        Experience::create([
            'title' => 'Raja Ampat Fun Dive Package (2 Dives)',
            'category' => 'Diving',
            'description' => 'Rasakan pengalaman menyelam di perairan terbaik di dunia bersama PADI Dive Guide lokal bersertifikat. Paket sudah termasuk tangki, pemberat, boat, snack, dan kontribusi konservasi.',
            'price' => 1300000.00,
            'duration' => 'Half Day (4 Jam)',
            'carbon_offset_estimate' => 25.00,
            'image' => 'experience_fun_dive.webp',
        ]);

        Experience::create([
            'title' => 'Adopsi & Transplantasi Terumbu Karang',
            'category' => 'Coral Planting',
            'description' => 'Ikut serta secara langsung menanam bibit karang pada struktur transplantasi. Anda akan menerima sertifikat adopsi dengan koordinat pasti letak terumbu karang Anda.',
            'price' => 450000.00,
            'duration' => '2 Jam',
            'carbon_offset_estimate' => 150.00, // High environmental credit
            'image' => 'experience_coral_planting.webp',
        ]);

        Experience::create([
            'title' => 'Penanaman & Edukasi Hutan Mangrove',
            'category' => 'Mangrove Tour',
            'description' => 'Susuri lorong mangrove Dayan menggunakan perahu dayung tradisional, pelajari fungsi karbon biru, dan tanam sendiri bibit mangrove berlabelkan nama Anda.',
            'price' => 300000.00,
            'duration' => '3 Jam',
            'carbon_offset_estimate' => 95.00,
            'image' => 'experience_mangrove_tour.webp',
        ]);

        Experience::create([
            'title' => 'Island Hopping & Snorkeling (Piaynemo - Pianemo)',
            'category' => 'Island Hopping',
            'description' => 'Kunjungi ikon Raja Ampat, panjat tebing bukit Pianemo yang ikonik, dan nikmati snorkeling bersama biota karang dangkal yang berwarna-warni di Teluk Melissa.',
            'price' => 2500000.00,
            'duration' => 'Full Day (8 Jam)',
            'carbon_offset_estimate' => 15.00,
            'image' => 'experience_island_hopping.webp',
        ]);

        // 5. Seed products for local UMKM Commerce
        Product::create([
            'name' => 'Tas Noken Asli Papua Anyaman Serat Kayu',
            'merchant_name' => 'Mama Maria Craft',
            'description' => 'Tas tradisional Papua rajutan tangan asli menggunakan pewarna alam dari daun dan kulit kayu lokal Pulau Dayan.',
            'price' => 180000.00,
            'stock' => 15,
            'phone_number' => '+6281234567890',
            'image' => 'product_noken.webp',
        ]);

        Product::create([
            'name' => 'Minyak Kelapa Dara (Virgin Coconut Oil) Organik',
            'merchant_name' => 'Kelompok Tani Kelapa Dayan',
            'description' => 'Minyak kelapa murni yang diekstrak dingin dari buah kelapa segar hasil kebun Pulau Dayan. Sangat bagus untuk kesehatan dan kelembapan kulit.',
            'price' => 60000.00,
            'stock' => 40,
            'phone_number' => '+6281234567891',
            'image' => 'product_vco.webp',
        ]);

        Product::create([
            'name' => 'Ukiran Kayu Gantungan Kunci Penyu Dayan',
            'merchant_name' => 'Sanggar Seni Silas',
            'description' => 'Gantungan kunci kayu berbentuk penyu dan ikan pari manta yang diukir manual dari limbah dahan pohon jatuh di hutan sekitar homestay.',
            'price' => 25000.00,
            'stock' => 50,
            'phone_number' => '+6281234567892',
            'image' => 'product_carving.webp',
        ]);

        // 6. Seed educational articles
        Article::create([
            'title' => 'Pentingnya Hutan Mangrove untuk Ekosistem Pesisir Raja Ampat',
            'slug' => 'pentingnya-mangrove-raja-ampat',
            'category' => 'Mangrove',
            'content' => 'Hutan mangrove adalah pilar kehidupan di pesisir Raja Ampat. Hutan mangrove tidak hanya melindungi pulau dari abrasi gelombang laut besar, tetapi juga merupakan habitat pemijahan krusial bagi bayi hiu blacktip dan ribuan spesies ikan terumbu. Melalui program konservasi di Dayan Dive Homestay, wisatawan diajak berpartisipasi langsung dalam merehabilitasi area pesisir yang terancam. Penanaman mangrove membantu menimbun karbon biru hingga 10 kali lebih efektif dibanding hutan hujan tropis daratan.',
            'image' => 'article_mangrove.webp',
            'author' => 'Silvia Yembise (Conservationist)',
            'read_time' => '4 min read',
            'seo_keywords' => 'mangrove, raja ampat, karbon biru, konservasi laut, eko-wisata papua',
        ]);

        Article::create([
            'title' => 'Memahami Struktur Coral Spider Frame untuk Rehabilitasi Karang',
            'slug' => 'struktur-coral-spider-frame',
            'category' => 'Konservasi Laut',
            'content' => 'Kerusakan terumbu karang akibat badai ekstrim atau kenaikan suhu laut global memerlukan intervensi manusia. Di Dayan Homestay, kami menggunakan metode transplantasi berbasis laba-laba besi (spider frame). Struktur baja bulat ini dicoating dengan pasir laut kasar agar fragmen karang meja cepat merekat. Sejak dipasang di zona rehabilitasi karang Dayan, kecepatan penutupan area karang naik hingga 40% per tahun. Wisatawan dapat mengadopsi satu unit spider frame dan melacak kesehatannya secara langsung.',
            'image' => 'article_coral.webp',
            'author' => 'Marcelo Rumbekwan (Marine Biologist)',
            'read_time' => '6 min read',
            'seo_keywords' => 'coral rehabilitation, spider frame, transplantasi karang, raja ampat dive, homestay konservasi',
        ]);

        Article::create([
            'title' => 'Menjaga Budaya Adiluhung Suku Maya di Kepulauan Raja Ampat',
            'slug' => 'budaya-suku-maya-raja-ampat',
            'category' => 'Budaya Papua',
            'content' => 'Keindahan Raja Ampat tidak lepas dari kearifan lokal suku Maya, penduduk asli kepulauan ini. Sistem pelarangan adat laut tradisional yang dinamakan "Sasi" melarang penangkapan ikan pada area dan musim tertentu untuk memberi kesempatan bagi laut beregenerasi. Kepatuhan terhadap sasi telah menyelamatkan populasi lobster, kima raksasa, dan teripang dari kepunahan lokal. Dayan Dive Homestay berupaya memadukan kearifan adat Sasi dengan teknologi pemantauan modern berbasis grid heksagonal.',
            'image' => 'article_culture.webp',
            'author' => 'Yohanis Dayan (Local Elder)',
            'read_time' => '5 min read',
            'seo_keywords' => 'suku maya, adat sasi papua, budaya raja ampat, ekowisata budaya, kearifan lokal',
        ]);

        // 7. Seed test bookings for traveler login dashboard verification
        \App\Models\Booking::create([
            'id' => 1,
            'experience_id' => 2, // Adopsi & Transplantasi Terumbu Karang (Coral Planting)
            'guest_name' => 'John Doe',
            'guest_email' => 'traveler@example.com',
            'guest_phone' => '+6281234567890',
            'booking_date' => date('Y-m-d', strtotime('+3 days')),
            'participants' => 2,
            'total_price' => 900000.00,
            'carbon_offset_amount' => 300.00,
            'status' => 'confirmed',
            'certificate_status' => 'approved',
            'certificate_code' => 'CERT-OS-A1B2C3D4',
        ]);

        \App\Models\Booking::create([
            'id' => 2,
            'experience_id' => 3, // Penanaman & Edukasi Hutan Mangrove (Mangrove Tour)
            'guest_name' => 'John Doe',
            'guest_email' => 'traveler@example.com',
            'guest_phone' => '+6281234567890',
            'booking_date' => date('Y-m-d', strtotime('+4 days')),
            'participants' => 3,
            'total_price' => 900000.00,
            'carbon_offset_amount' => 285.00,
            'status' => 'confirmed',
            'certificate_status' => 'pending',
        ]);

        // 7.5. Seed Default Homepage Settings (Bilingual)
        \App\Models\Setting::create(['key' => 'hero_title_id', 'value' => 'Rasakan Keindahan Raja Ampat, Tinggalkan Dampak Positif untuk Laut']);
        \App\Models\Setting::create(['key' => 'hero_title_en', 'value' => 'Experience Raja Ampat Beauty, Leave a Positive Legacy for the Ocean']);
        \App\Models\Setting::create(['key' => 'hero_desc_id', 'value' => 'Menginap, menyelam, belajar, dan berkontribusi langsung dalam perlindungan terumbu karang serta restorasi mangrove bersama masyarakat lokal Pulau Dayan.']);
        \App\Models\Setting::create(['key' => 'hero_desc_en', 'value' => 'Stay, dive, learn, and contribute directly to coral reef rehabilitation and mangrove restoration together with the local community of Dayan Island.']);
        \App\Models\Setting::create(['key' => 'hero_youtube_id', 'value' => 'A6rSeLzvClg']);
        \App\Models\Setting::create(['key' => 'story_title_id', 'value' => 'Dari Perairan Terancam Menjadi Surga Laut yang Dijaga Bersama']);
        \App\Models\Setting::create(['key' => 'story_title_en', 'value' => 'From Threatened Waters to a Shared Ocean Sanctuary']);
        \App\Models\Setting::create(['key' => 'story_desc_id', 'value' => 'Sebelum tahun 2016, perairan sekitar Pulau Dayan sempat terancam oleh eksploitasi merusak. Namun, masyarakat lokal menyadari bahwa kekayaan sejati laut Raja Ampat berada pada kelestarian hayatinya, bukan kehancurannya. Masyarakat memutuskan mengambil langkah perubahan radikal: dari nelayan penangkap menjadi penjaga terumbu karang. Homestay Dayan dibangun untuk menghadirkan alternatif ekonomi berkelanjutan yang memberdayakan komunitas, mendanai rehabilitasi terumbu karang, dan menjaga hutan bakau.']);
        \App\Models\Setting::create(['key' => 'story_desc_en', 'value' => 'Prior to 2016, the waters surrounding Dayan Island suffered from destructive commercial fishing. Realizing that the true treasure of Raja Ampat lies in its biodiversity, local fishers chose a new path. The village transitioned from fish exploitation to reef guardian. Dayan Homestay was established to present an independent, sustainable tourism economy that directly funds reef transplants and mangrove rehabilitation.']);
        \App\Models\Setting::create(['key' => 'story_image', 'value' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80']);

        // 8. Seed team members for About Us page
        \App\Models\TeamMember::create([
            'name' => 'Yohanis Dayan',
            'role_id' => 'Kepala Adat & Pendiri',
            'role_en' => 'Tribe Elder & Founder',
            'bio_id' => 'Tetua adat Pulau Dayan yang merintis gerakan perlindungan terumbu karang dari penangkapan ikan komersial ilegal sejak 2016.',
            'bio_en' => 'Dayan Island custom tribal elder who pioneered the coral reef protection movement against illegal commercial fishing since 2016.',
            'image' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb',
            'order_weight' => 1,
        ]);

        \App\Models\TeamMember::create([
            'name' => 'Marcelo Rumbekwan',
            'role_id' => 'Kepala Konservasi & Biolog Kelautan',
            'role_en' => 'Head of Conservation & Marine Biologist',
            'bio_id' => 'Ahli biologi kelautan yang merancang struktur spider frame dan memimpin pencatatan keanekaragaman hayati laut bulanan.',
            'bio_en' => 'Marine biologist who designs spider frame structures and coordinates monthly biodiversity mapping indices.',
            'image' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d',
            'order_weight' => 2,
        ]);

        \App\Models\TeamMember::create([
            'name' => 'Silvia Yembise',
            'role_id' => 'Koordinator Komunitas & Weaving',
            'role_en' => 'Community & Weaving Coordinator',
            'bio_id' => 'Mengawasi program kerajinan UMKM Mama-mama Dayan dan mengoordinasikan jadwal penanaman mangrove bagi sukarelawan.',
            'bio_en' => 'Manages Dayan women craft cooperatives and coordinates mangrove sowing schedules for ecotourist volunteers.',
            'image' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2',
            'order_weight' => 3,
        ]);

        // 8. Seed Photo Gallery items
        $galleryItems = [
            [
                'title_id' => 'Taman Terumbu Karang Dayan',
                'title_en' => 'Pristine Coral Gardens',
                'description_id' => 'Kawasan Lindung Terumbu Karang',
                'description_en' => 'House Reef Sanctuary',
                'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title_id' => 'Aksi Penanaman Mangrove',
                'title_en' => 'Mangrove Planting Program',
                'description_id' => 'Penyimpanan Karbon Biru',
                'description_en' => 'Blue Carbon Sequestration',
                'image' => 'https://images.unsplash.com/photo-1682687220063-4742bd7fd53c?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title_id' => 'Pemantauan Manta Ray',
                'title_en' => 'Manta Ray Conservation',
                'description_id' => 'Titik Stasiun Pembersihan Manta',
                'description_en' => 'Manta Sandy Cleaning Station',
                'image' => 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title_id' => 'Pondok Wisata Eko Dayan',
                'title_en' => 'Dayan Eco Cottages',
                'description_id' => 'Arsitektur Kayu Berkelanjutan',
                'description_en' => 'Sustainable Architecture',
                'image' => 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title_id' => 'Anyaman Noken Tradisional',
                'title_en' => 'Traditional Noken Weaving',
                'description_id' => 'Kios Kerajinan Tangan Mama Maria',
                'description_en' => 'Mama Maria Local Craft Shop',
                'image' => 'https://images.unsplash.com/photo-1607344645866-009c320b63e0?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title_id' => 'Matahari Terbenam Pesisir Dayan',
                'title_en' => 'Pristine Beachfront Sunset',
                'description_id' => 'Keindahan Pesisir Alami',
                'description_en' => 'Unspoiled Island Beauty',
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title_id' => 'Perahu Kayu Katir Tradisional',
                'title_en' => 'Traditional Outrigger Canoes',
                'description_id' => 'Transportasi Bebas Emisi Karbon',
                'description_en' => 'Zero-Emission Marine Transport',
                'image' => 'https://images.unsplash.com/photo-1506956111580-2a9bc4b7f52f?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'title_id' => 'Pembibitan Terumbu Karang',
                'title_en' => 'Coral Nursery Beds',
                'description_id' => 'Rehabilitasi Karang Zona B',
                'description_en' => 'Reef Rehabilitation Zone B',
                'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80',
            ]
        ];

        foreach ($galleryItems as $item) {
            GalleryItem::create($item);
        }

        // 9. Seed Dynamic Resorts, Dive Sites, Activities, Rich-Text Articles, Bookings & 14-Day Analytics
        $this->call(DynamicContentSeeder::class);
    }
}
