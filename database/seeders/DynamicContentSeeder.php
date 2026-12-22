<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Booking;
use App\Models\DiveSite;
use App\Models\Experience;
use App\Models\PageView;
use App\Models\Resort;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DynamicContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Resorts (Overwater Cottages & Island Saungs)
        if (Resort::count() === 0) {
            $resorts = [
                [
                    'name_id' => 'Dayan Deluxe Overwater Bungalow',
                    'name_en' => 'Dayan Deluxe Overwater Bungalow',
                    'badge_id' => 'Paling Populer • Atas Air',
                    'badge_en' => 'Most Popular • Overwater',
                    'description_id' => 'Pondok kayu ulin tradisional berdiri langsung di atas laguna jernih Selat Dampier. Dilengkapi beranda pribadi dengan tangga turun langsung ke terumbu karang rumah dan tempat tidur kelambu nyaman.',
                    'description_en' => 'Handcrafted ironwood bungalow perched directly over the turquoise Dampier Strait lagoon. Features a private veranda with stairs directly into the house reef and mosquito-netted bedding.',
                    'price_per_night' => 1450000,
                    'capacity' => '2 - 3 Guests',
                    'size_sqm' => '48 m²',
                    'view_type' => 'Overwater Sunrise',
                    'amenities' => 'Direct Reef Stairs, 24/7 Solar Power, Private Veranda, Hammock, 3x Fresh Meals Daily, Mosquito Net, Ocean Breeze',
                    'latitude' => -0.612200,
                    'longitude' => 130.565100,
                    'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80',
                    'is_featured' => true,
                    'order_weight' => 1,
                ],
                [
                    'name_id' => 'Beachfront Sunset Saung',
                    'name_en' => 'Beachfront Sunset Saung',
                    'badge_id' => 'Tepi Pantai Pasir Putih',
                    'badge_en' => 'White-Sand Beachfront',
                    'description_id' => 'Saung beratap rumbia alami hanya beberapa langkah dari pantai pasir putih Pulau Dayan. Ideal untuk menikmati panorama senja Raja Ampat yang tenang dengan privasi penuh.',
                    'description_en' => 'Traditional thatched-roof saung just steps from Dayan Island’s pristine white sand beach. Ideal for golden-hour sunsets, peaceful island mornings, and direct beach access.',
                    'price_per_night' => 1150000,
                    'capacity' => '2 Guests',
                    'size_sqm' => '38 m²',
                    'view_type' => 'West Sunset Beach',
                    'amenities' => 'Private Beachfront, 24/7 Solar Power, Outdoor Seating, 3x Fresh Meals Daily, Natural Ventilation, Free Coffee & Tea',
                    'latitude' => -0.612600,
                    'longitude' => 130.564600,
                    'image' => 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1200&q=80',
                    'is_featured' => true,
                    'order_weight' => 2,
                ],
                [
                    'name_id' => 'Lagoon Coral Eco-Villa',
                    'name_en' => 'Lagoon Coral Eco-Villa',
                    'badge_id' => 'Privasi & Fotografer Bawah Air',
                    'badge_en' => 'Private & UW Photographers',
                    'description_id' => 'Vila luas di ujung dermaga timur dengan meja kamera khusus, colokan pengisian daya surya ganda, dan akses cepat ke taman karang serta titik penyelaman makro.',
                    'description_en' => 'Spacious eco-villa at the eastern jetty tip with a dedicated camera prep desk, dual solar charging stations, and effortless access to the coral garden and twilight macro reef.',
                    'price_per_night' => 1850000,
                    'capacity' => '2 - 4 Guests',
                    'size_sqm' => '60 m²',
                    'view_type' => '360° Lagoon & Reef',
                    'amenities' => 'Camera Work Desk, Dual Solar Outlets, Private Deck, Direct Reef Access, 3x Fresh Meals Daily, Ensuite Bathroom',
                    'latitude' => -0.611900,
                    'longitude' => 130.566000,
                    'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=1200&q=80',
                    'is_featured' => true,
                    'order_weight' => 3,
                ],
                [
                    'name_id' => 'Family Island Saung',
                    'name_en' => 'Family Island Saung',
                    'badge_id' => 'Keluarga & Grup Penyelam',
                    'badge_en' => 'Family & Dive Groups',
                    'description_id' => 'Pondok keluarga berkapasitas besar di naungan pohon kelapa pesisir. Cocok untuk rombongan penyelam, peneliti konservasi, atau keluarga yang ingin merasakan kehidupan pulau.',
                    'description_en' => 'Generously sized family cottage shaded by coastal palms. Perfect for dive buddies, conservation researchers, or families seeking authentic island togetherness.',
                    'price_per_night' => 2250000,
                    'capacity' => '4 - 6 Guests',
                    'size_sqm' => '72 m²',
                    'view_type' => 'Garden & Ocean Horizon',
                    'amenities' => '2 Sleeping Zones, Wide Shared Veranda, 24/7 Solar Power, 3x Fresh Meals Daily, Dive Gear Drying Rack',
                    'latitude' => -0.612900,
                    'longitude' => 130.565400,
                    'image' => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?auto=format&fit=crop&w=1200&q=80',
                    'is_featured' => true,
                    'order_weight' => 4,
                ],
            ];
            foreach ($resorts as $r) {
                Resort::create($r);
            }
        }

        // 2. Seed Dive Sites (Site A - Site F)
        if (DiveSite::count() === 0) {
            $sites = [
                [
                    'code' => 'SITE A',
                    'name_id' => 'Cape Dayan & House Reef',
                    'name_en' => 'Cape Dayan & House Reef',
                    'description_id' => 'Terumbu karang rumah tepat di depan dermaga Dayan Dive. Dipenuhi karang meja raksasa, penyu sisik, hiu karang blacktip, dan ratusan spesies ikan karang.',
                    'description_en' => 'Signature house reef directly off the Dayan Dive jetty. Packed with massive table corals, hawksbill turtles, blacktip reef sharks, and dense schools of anthias.',
                    'depth_range' => '3 - 24m',
                    'current_level' => 'Mild - Moderate',
                    'visibility' => '20 - 30m',
                    'difficulty' => 'All Levels',
                    'highlights_id' => 'Penyu Sisik, Hiu Blacktip, Karang Meja, Pygmy Seahorse',
                    'highlights_en' => 'Hawksbill Turtles, Blacktip Sharks, Table Corals, Pygmy Seahorse',
                    'sop_notes_id' => 'Check dive wajib. Buoyancy ketat di atas 3m, dilarang menyentuh karang.',
                    'sop_notes_en' => 'Ideal check dive. Maintain strict buoyancy above 3m; zero coral contact.',
                    'latitude' => -0.613500,
                    'longitude' => 130.568200,
                    'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1000&q=80',
                    'order_weight' => 1,
                ],
                [
                    'code' => 'SITE B',
                    'name_id' => 'Manta Sandy Cleaning Station',
                    'name_en' => 'Manta Sandy Cleaning Station',
                    'description_id' => 'Stasiun pembersihan pari manta karang (Mobula alfredi) yang legendaris di Selat Dampier. Penyelam berlutut rapi di garis pasir batas untuk menyaksikan manta melayang dekat.',
                    'description_en' => 'Legendary reef manta ray (Mobula alfredi) cleaning station in the Dampier Strait. Divers hover calmly behind the coral rubble line as mantas glide overhead.',
                    'depth_range' => '12 - 22m',
                    'current_level' => 'Moderate - Strong',
                    'visibility' => '15 - 25m',
                    'difficulty' => 'Intermediate',
                    'highlights_id' => 'Pari Manta Karang, Ikan Pembersih, Barakuda, Ikan Pari Bintik Biru',
                    'highlights_en' => 'Reef Manta Rays, Cleaner Wrasses, Barracuda, Blue-Spotted Stingrays',
                    'sop_notes_id' => 'Wajib menjaga jarak minimal 3 meter dari manta. Dilarang mengejar atau menggunakan flash berlebih.',
                    'sop_notes_en' => 'Strict 3-meter minimum distance from mantas. Never chase or block cleaning paths.',
                    'latitude' => -0.608000,
                    'longitude' => 130.575000,
                    'image' => 'https://images.unsplash.com/photo-1583212292454-1fe6229603b7?auto=format&fit=crop&w=1000&q=80',
                    'order_weight' => 2,
                ],
                [
                    'code' => 'SITE C',
                    'name_id' => 'Dayan South Wall Drop-Off',
                    'name_en' => 'Dayan South Wall Drop-Off',
                    'description_id' => 'Dinding karang vertikal dramatis sedalam 30+ meter yang diselimuti kipas laut gorgonia raksasa dan arus nutrisi yang menarik kawanan trevally dan tuna.',
                    'description_en' => 'Dramatic vertical reef wall dropping past 30m, draped in giant gorgonian sea fans and swept by nutrient-rich currents attracting trevally and dogtooth tuna.',
                    'depth_range' => '8 - 32m',
                    'current_level' => 'Moderate - Strong',
                    'visibility' => '25 - 35m',
                    'difficulty' => 'Intermediate - Advanced',
                    'highlights_id' => 'Kipas Laut Gorgonia, Tuna Gigi Anjing, Giant Trevally, Hiu Karang Abu-abu',
                    'highlights_en' => 'Giant Gorgonian Fans, Dogtooth Tuna, Giant Trevally, Grey Reef Sharks',
                    'sop_notes_id' => 'Wajib membawa SMB (Surface Marker Buoy) dan reef hook sesuai arahan divemaster.',
                    'sop_notes_en' => 'SMB (Surface Marker Buoy) required. Follow divemaster drift briefing closely.',
                    'latitude' => -0.616200,
                    'longitude' => 130.566100,
                    'image' => 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=1000&q=80',
                    'order_weight' => 3,
                ],
                [
                    'code' => 'SITE D',
                    'name_id' => 'Batu Lima Pinnacle',
                    'name_en' => 'Batu Lima Pinnacle',
                    'description_id' => 'Lima gugusan batu karang bawah laut dengan warna karang lunak spektakuler, lorong-lorong cahaya alami, dan tempat berkumpulnya kawanan ikan fusilier dan sweetlips.',
                    'description_en' => 'Five submerged reef pinnacles bursting with soft corals, sunlit swim-throughs, and shimmering curtains of fusiliers and diagonal-banded sweetlips.',
                    'depth_range' => '6 - 28m',
                    'current_level' => 'Mild - Moderate',
                    'visibility' => '20 - 30m',
                    'difficulty' => 'All Levels',
                    'highlights_id' => 'Karang Lunak Warna-Warni, Sweetlips, Wobbegong Shark, Napoleon Wrasse',
                    'highlights_en' => 'Vibrant Soft Corals, Sweetlips, Wobbegong Shark, Napoleon Wrasse',
                    'sop_notes_id' => 'Perhatikan kompas dan posisi pinnacle saat arus berubah. Rasio maksimal 1:4.',
                    'sop_notes_en' => 'Monitor pinnacle orientation during tide shifts. Strict 1:4 max guide ratio.',
                    'latitude' => -0.605500,
                    'longitude' => 130.562000,
                    'image' => 'https://images.unsplash.com/photo-1682687220063-4742bd7fd538?auto=format&fit=crop&w=1000&q=80',
                    'order_weight' => 4,
                ],
                [
                    'code' => 'SITE E',
                    'name_id' => 'Melissa’s Garden Coral Plateau',
                    'name_en' => 'Melissa’s Garden Coral Plateau',
                    'description_id' => 'Salah satu taman karang keras paling utuh di dunia. Hamparan staghorn dan karang meja tak berujung di kedalaman dangkal dengan pencahayaan alami luar biasa.',
                    'description_en' => 'One of the most pristine hard coral gardens on Earth. Endless expanses of staghorn and table corals in crystal-clear shallows bathed in tropical sunlight.',
                    'depth_range' => '4 - 22m',
                    'current_level' => 'Mild',
                    'visibility' => '25 - 35m',
                    'difficulty' => 'All Levels',
                    'highlights_id' => 'Hamparan Karang Keras 100%, Wobbegong, Ribuan Damselfish, Penyu Hijau',
                    'highlights_en' => '100% Hard Coral Coverage, Wobbegong, Clouds of Damselfish, Green Turtles',
                    'sop_notes_id' => 'Dilarang keras menyentuh atau menginjak karang dangkal. Finning teknik frog-kick direkomendasikan.',
                    'sop_notes_en' => 'Zero bottom contact. Frog-kick finning technique strongly recommended over shallow plateau.',
                    'latitude' => -0.598000,
                    'longitude' => 130.552000,
                    'image' => 'https://images.unsplash.com/photo-1518837695005-2083093ee35b?auto=format&fit=crop&w=1000&q=80',
                    'order_weight' => 5,
                ],
                [
                    'code' => 'SITE F',
                    'name_id' => 'Batanta Twilight Macro & Muck',
                    'name_en' => 'Batanta Twilight Macro & Muck',
                    'description_id' => 'Surga fotografer makro di pesisir teluk tenang Batanta. Rumah bagi Walking Shark (Epaulette Shark), mandarin fish, gurita cincin biru, dan nudibranch langka.',
                    'description_en' => 'Macro photographer’s paradise along Batanta’s calm bay. Home to the endemic Raja Ampat Walking Shark, mandarin fish, blue-ringed octopus, and rare nudibranchs.',
                    'depth_range' => '3 - 16m',
                    'current_level' => 'Calm',
                    'visibility' => '12 - 20m',
                    'difficulty' => 'All Levels / Night Dive',
                    'highlights_id' => 'Walking Shark (Hiu Berjalan), Mandarin Fish, Nudibranch, Gurita Cincin Biru',
                    'highlights_en' => 'Endemic Walking Shark, Mandarin Fish, Nudibranchs, Blue-Ringed Octopus',
                    'sop_notes_id' => 'Gunakan lampu senter fokus merah saat mengamati Mandarin Fish. Hindari mengaduk pasir.',
                    'sop_notes_en' => 'Use red focus light for Mandarin Fish mating. Avoid kicking up fine silt.',
                    'latitude' => -0.620500,
                    'longitude' => 130.558500,
                    'image' => 'https://images.unsplash.com/photo-1551244072-5d12893278ab?auto=format&fit=crop&w=1000&q=80',
                    'order_weight' => 6,
                ],
            ];
            foreach ($sites as $s) {
                DiveSite::create($s);
            }
        }

        // 3. Seed Activities across 4 Pillars
        if (Activity::count() === 0) {
            $activities = [
                [
                    'pillar' => 'conservation',
                    'title_id' => 'Adopsi & Tanam Karang (Spider Frame)',
                    'title_en' => 'Coral Spider-Frame Restoration',
                    'subtitle_id' => 'Restorasi Terumbu Karang',
                    'subtitle_en' => 'Hands-On Reef Nursery',
                    'description_id' => 'Rakit langsung rangka besi ramah lingkungan (spider frame), ikat fragmen karang sehat bersama penjaga laut APERA, dan tanam di zona pemulihan Pulau Dayan.',
                    'description_en' => 'Assemble eco-coated reef spider frames, attach rescued coral fragments with APERA sea rangers, and deploy them onto Dayan Island’s active restoration reef.',
                    'duration' => '2 - 3 Hours',
                    'best_time' => '09:00 WIT',
                    'price' => 350000,
                    'impact_note_id' => '1 Frame = 12 Fragmen Karang + Sertifikat GPS',
                    'impact_note_en' => '1 Frame = 12 Coral Frags + GPS Certificate',
                    'image' => 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=800&q=80',
                    'order_weight' => 1,
                ],
                [
                    'pillar' => 'conservation',
                    'title_id' => 'Penanaman Mangrove & Patroli Sasi Laut',
                    'title_en' => 'Mangrove Planting & Customary Patrol',
                    'subtitle_id' => 'Karbon Biru Pesisir',
                    'subtitle_en' => 'Blue Carbon Sanctuary',
                    'description_id' => 'Ikut menanam bibit bakau di suaka mangrove Pulau Dayan dan pelajari bagaimana hukum adat Sasi Laut menjaga stok ikan dan penyu secara turun-temurun.',
                    'description_en' => 'Plant mangrove propagules in Dayan’s coastal nursery and learn how customary Sasi Laut marine tenure protects fish stocks and nesting turtles.',
                    'duration' => '2 Hours',
                    'best_time' => '15:30 WIT',
                    'price' => 250000,
                    'impact_note_id' => '5 Bibit Mangrove ditanam atas nama tamu',
                    'impact_note_en' => '5 Mangroves planted in your name',
                    'image' => 'https://images.unsplash.com/photo-1518837695005-2083093ee35b?auto=format&fit=crop&w=800&q=80',
                    'order_weight' => 2,
                ],
                [
                    'pillar' => 'birdwatching',
                    'title_id' => 'Ekspedisi Cendrawasih Merah Batanta',
                    'title_en' => 'Red Bird of Paradise Canopy Trek',
                    'subtitle_id' => 'Hutan Hujan Tropis Fajar',
                    'subtitle_en' => 'Dawn Rainforest Expedition',
                    'description_id' => 'Berangkat sebelum fajar menyusuri jalur hutan hujan alami Pulau Batanta bersama pemandu adat untuk menyaksikan tarian kawin burung Cendrawasih Merah di kanopi pohon.',
                    'description_en' => 'Depart before sunrise into Batanta’s primary rainforest with indigenous trackers to witness the Red Bird of Paradise courtship dance high in the canopy.',
                    'duration' => '4 Hours',
                    'best_time' => '05:00 WIT',
                    'price' => 650000,
                    'impact_note_id' => '100% Jasa Pemandu Hutan Adat Lokal',
                    'impact_note_en' => '100% Direct Indigenous Forest Guide Income',
                    'image' => 'https://images.unsplash.com/photo-1452570053594-1b985d6ea890?auto=format&fit=crop&w=800&q=80',
                    'order_weight' => 3,
                ],
                [
                    'pillar' => 'birdwatching',
                    'title_id' => 'Pengamatan Burung Rangkong & Kakatua',
                    'title_en' => 'Hornbill & Palm Cockatoo Watching',
                    'subtitle_id' => 'Fauna Endemik Papua',
                    'subtitle_en' => 'Endemic Papuan Avifauna',
                    'description_id' => 'Susuri pesisir berhutan lebat pada pagi atau sore hari untuk mengamati Rangkong Papua, Kakatua Raja, dan elang laut yang bersarang di pulau-pulau karst.',
                    'description_en' => 'Explore dense coastal forest ridges at dawn or dusk to spot Blyth’s Hornbills, Palm Cockatoos, and white-bellied sea eagles nesting in karst cliffs.',
                    'duration' => '2.5 Hours',
                    'best_time' => '06:30 / 16:00 WIT',
                    'price' => 400000,
                    'impact_note_id' => 'Mendukung Perlindungan Habitat Hutan Adat',
                    'impact_note_en' => 'Supports Customary Forest Protection',
                    'image' => 'https://images.unsplash.com/photo-1444464666168-49d633b86797?auto=format&fit=crop&w=800&q=80',
                    'order_weight' => 4,
                ],
                [
                    'pillar' => 'culture',
                    'title_id' => 'Belajar Menganyam Noken bersama Mama Papua',
                    'title_en' => 'Traditional Noken Weaving Workshop',
                    'subtitle_id' => 'Warisan Budaya UNESCO',
                    'subtitle_en' => 'UNESCO Cultural Heritage',
                    'description_id' => 'Duduk bersama para mama perajin kampung pesisir untuk belajar proses menganyam tas Noken dari serat kulit kayu alami dan pewarna organik tradisional.',
                    'description_en' => 'Sit alongside village artisans to learn traditional Papuan Noken weaving from natural bark fibers and organic forest dyes, bringing home your handmade craft.',
                    'duration' => '2 Hours',
                    'best_time' => '14:00 WIT',
                    'price' => 300000,
                    'impact_note_id' => '100% Pendapatan Langsung untuk Mama Perajin',
                    'impact_note_en' => '100% Direct Income to Village Artisans',
                    'image' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=800&q=80',
                    'order_weight' => 5,
                ],
                [
                    'pillar' => 'culture',
                    'title_id' => 'Memancing Tradisional & Cerita Api Unggun',
                    'title_en' => 'Sunset Handline Fishing & Fireside Stories',
                    'subtitle_id' => 'Kearifan Nelayan Pulau',
                    'subtitle_en' => 'Island Fisherfolk Heritage',
                    'description_id' => 'Rasakan cara memancing berkelanjutan tanpa jaring merusak bersama nelayan Dayan saat matahari terbenam, dilanjutkan santap ikan bakar segar dan dongeng laut Papua.',
                    'description_en' => 'Experience sustainable handline fishing with Dayan boatmen at golden hour, followed by a beachside fresh fish grill and ancestral Papuan ocean folklore.',
                    'duration' => '3 Hours',
                    'best_time' => '16:30 WIT',
                    'price' => 350000,
                    'impact_note_id' => 'Ramah Lingkungan • Tanpa Alat Tangkap Merusak',
                    'impact_note_en' => 'Zero Bycatch • Traditional Sustainable Gear',
                    'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
                    'order_weight' => 6,
                ],
                [
                    'pillar' => 'safari',
                    'title_id' => 'Jelajah Karst Pianemo & Telaga Bintang',
                    'title_en' => 'Pianemo Karst & Star Lagoon Boat Safari',
                    'subtitle_id' => 'Ikon Raja Ampat',
                    'subtitle_en' => 'Iconic Island Hopping',
                    'description_id' => 'Ekspedisi perahu cepat menuju gugusan pulau karst ikonik Pianemo, Telaga Bintang, dan pemberhentian snorkeling di terumbu karang dangkal sejernih kristal.',
                    'description_en' => 'Full-day boat expedition to the iconic karst viewpoints of Pianemo and Star Lagoon, paired with crystal-clear reef snorkeling stops along the way.',
                    'duration' => 'Full Day (7 Hours)',
                    'best_time' => '07:30 WIT',
                    'price' => 1650000,
                    'impact_note_id' => 'Termasuk Makan Siang Lokal & Air Minum Isi Ulang',
                    'impact_note_en' => 'Includes Local Lunch & Refillable Water',
                    'image' => 'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=800&q=80',
                    'order_weight' => 7,
                ],
                [
                    'pillar' => 'safari',
                    'title_id' => 'Kayak Laguna Pagi & Snorkeling Penyu',
                    'title_en' => 'Sunrise Lagoon Kayaking & Turtle Snorkel',
                    'subtitle_id' => 'Eksplorasi Tanpa Mesin',
                    'subtitle_en' => 'Zero-Emission Exploration',
                    'description_id' => 'Dayung kayak melintasi perairan tenang laguna Pulau Dayan dan koridor mangrove tanpa suara mesin, sempurna untuk mengamati penyu dan pari bintik biru dari permukaan.',
                    'description_en' => 'Glide silently by kayak across Dayan’s glassy morning lagoon and mangrove channels—zero engine noise, ideal for spotting turtles and eagle rays from the surface.',
                    'duration' => '2 Hours',
                    'best_time' => '07:00 WIT',
                    'price' => 200000,
                    'impact_note_id' => '0 Emisi Karbon • Ramah Ekosistem',
                    'impact_note_en' => 'Zero Carbon Emission • Wildlife Friendly',
                    'image' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80',
                    'order_weight' => 8,
                ],
            ];
            foreach ($activities as $act) {
                Activity::create($act);
            }
        }

        // 4. Seed realistic 14-day visitor analytics baseline if empty
        if (PageView::count() === 0) {
            $pages = [
                ['/', 'Home', 34],
                ['/resorts', 'Resorts', 20],
                ['/diving', 'Diving', 18],
                ['/activities', 'Activities', 14],
                ['/conservation', 'Conservation', 10],
                ['/commerce', 'Local Market', 8],
                ['/about', 'About Us', 9],
                ['/map', 'Eco Map', 7],
                ['/education', 'Stories & Hub', 6],
            ];
            $devices = ['desktop', 'desktop', 'mobile', 'mobile', 'mobile', 'tablet'];
            $locales = ['id', 'id', 'id', 'en', 'en'];

            for ($day = 13; $day >= 0; $day--) {
                $date = Carbon::now()->subDays($day);
                $dailyCount = rand(18, 42);
                for ($i = 0; $i < $dailyCount; $i++) {
                    $pick = $pages[array_rand($pages)];
                    PageView::create([
                        'path' => $pick[0],
                        'page_name' => $pick[1],
                        'locale' => $locales[array_rand($locales)],
                        'device_type' => $devices[array_rand($devices)],
                        'ip_hash' => hash('sha256', 'visitor_' . rand(1, 22) . '_' . $date->format('Y-m-d')),
                        'referrer' => rand(0, 2) === 0 ? 'https://google.com' : (rand(0, 1) ? 'https://instagram.com' : null),
                        'visited_at' => $date->copy()->setHour(rand(6, 22))->setMinute(rand(0, 59)),
                    ]);
                }
            }
        }

        // 5. Seed sample bookings for revenue/impact analytics if empty
        if (Booking::count() === 0 && Experience::count() > 0) {
            $exps = Experience::all();
            $sampleGuests = [
                ['Rina Kusuma', 'rina@example.com', '+6281211112222', 2, 'confirmed', 'approved', 10],
                ['Marco Rossi', 'marco.dive@example.com', '+393401112233', 4, 'confirmed', 'approved', 7],
                ['Budi Santoso', 'budi.rajaampat@example.com', '+6281344445555', 3, 'confirmed', 'pending', 5],
                ['Elena Vance', 'elena.v@example.com', '+447700900123', 2, 'pending', 'pending', 2],
                ['Hendrik Wijaya', 'hendrik@example.com', '+628119998877', 5, 'confirmed', 'approved', 1],
            ];
            foreach ($sampleGuests as $idx => $g) {
                $exp = $exps[$idx % $exps->count()];
                Booking::create([
                    'experience_id' => $exp->id,
                    'guest_name' => $g[0],
                    'guest_email' => $g[1],
                    'guest_phone' => $g[2],
                    'booking_date' => Carbon::now()->addDays(rand(3, 25))->format('Y-m-d'),
                    'participants' => $g[3],
                    'total_price' => $exp->price * $g[3],
                    'carbon_offset_amount' => $exp->carbon_offset_estimate * $g[3],
                    'status' => $g[4],
                    'certificate_status' => $g[5],
                    'certificate_code' => $g[5] === 'approved' ? 'CERT-DD-' . strtoupper(substr(md5($g[1]), 0, 8)) : null,
                    'created_at' => Carbon::now()->subDays($g[6]),
                    'updated_at' => Carbon::now()->subDays($g[6]),
                ]);
            }
        }
        // 6. Seed Rich-Text Multi-Photo Demo Articles
        $richArticles = [
            [
                'slug' => 'restorasi-terumbu-karang-spider-frame-pulau-dayan',
                'title' => 'Restorasi Terumbu Karang Spider Frame di Pulau Dayan: Laporan Lapangan 2026',
                'category' => 'Konservasi Laut',
                'author' => 'Tim Konservasi APERA',
                'read_time' => '6 min read',
                'seo_keywords' => 'spider frame, restorasi karang, raja ampat, pulau dayan, apera',
                'image' => 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?auto=format&fit=crop&w=1200&q=80',
                'content' => '<h2>Mengapa Terumbu Karang Selat Dampier Perlu Dijaga Bersama?</h2>
<p>Pulau Dayan terletak di jantung Segitiga Terumbu Karang Dunia. Melalui program <strong>Adopsi &amp; Transplantasi Spider Frame</strong>, para penjaga laut lokal APERA bersama wisatawan telah menanam ratusan fragmen karang keras yang tumbuh aktif setiap bulan.</p>
<blockquote>"Setiap rangka spider frame yang kita turunkan ke dasar laut bukan sekadar besi, melainkan rumah baru bagi ribuan anak ikan karang dan penyu sisik." — Penjaga Laut Pulau Dayan</blockquote>
<img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=1200&q=80" alt="Terumbu Karang Pulau Dayan">
<h3>Tahapan Penanaman Karang Bersama Tamu</h3>
<ul>
<li><strong>Pemilihan Fragmen Alami:</strong> Mengumpulkan patahan karang sehat yang terbawa arus tanpa merusak koloni induk.</li>
<li><strong>Pengikatan pada Rangka Ramah Lingkungan:</strong> Fragmen diikat kuat pada rangka heksagonal berlapis pasir laut.</li>
<li><strong>Pemantauan Berkala &amp; Koordinat GPS:</strong> Setiap titik tanam dipantau pertumbuhannya setiap 30 hari oleh tim penyelam lokal.</li>
</ul>
<img src="https://images.unsplash.com/photo-1583212292454-1fe6229603b7?auto=format&fit=crop&w=1200&q=80" alt="Monitoring Biota Laut Raja Ampat">
<p>Dengan dukungan setiap tamu yang menginap di Dayan Dive Homestay, 100% dana konservasi langsung digunakan untuk patroli adat <em>Sasi Laut</em> dan sekolah alam anak pesisir.</p>',
            ],
            [
                'slug' => 'mengenal-kearifan-sasi-laut-dan-anyaman-noken-papua',
                'title' => 'Kearifan Sasi Laut & Anyaman Noken: Harmoni Masyarakat Adat Pesisir Raja Ampat',
                'category' => 'Budaya Papua',
                'author' => 'Mama Maria & Tim Edukasi APERA',
                'read_time' => '5 min read',
                'seo_keywords' => 'sasi laut, noken papua, budaya raja ampat, umkm lokal',
                'image' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=1200&q=80',
                'content' => '<h2>Sasi Laut: Hukum Adat Konservasi Tertua di Nusantara</h2>
<p>Jauh sebelum istilah kawasan konservasi modern diperkenalkan, masyarakat adat pesisir Raja Ampat telah mempraktikkan <strong>Sasi Laut</strong>—kesepakatan adat untuk menutup sementara wilayah perairan tertentu agar biota laut seperti teripang, lobster, dan ikan karang dapat berkembang biak dengan aman.</p>
<img src="https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=1200&q=80" alt="Pesisir Pulau Dayan Raja Ampat">
<h3>Pemberdayaan Mama Perajin Noken</h3>
<p>Selain menjaga laut, para mama di kampung pesisir menjaga warisan budaya UNESCO berupa <strong>tas Noken</strong> yang dianyam dari serat kulit kayu alami. Seluruh hasil penjualan di menu <em>Pasar Lokal</em> disalurkan langsung 100% kepada kelompok perajin kampung.</p>
<ol>
<li>Menggunakan serat kayu hutan dan pewarna alami tanpa bahan kimia.</li>
<li>Setiap motif melambangkan ikatan keluarga, laut, dan hutan Papua.</li>
<li>Wisatawan dapat mengikuti workshop menganyam langsung di Pulau Dayan.</li>
</ol>',
            ],
        ];

        foreach ($richArticles as $art) {
            \App\Models\Article::updateOrCreate(
                ['slug' => $art['slug']],
                $art
            );
        }

        // 7. Seed default Site Settings if not yet set
        $defaultSettings = [
            'hero_title_id' => 'Rasakan Keindahan Alami Raja Ampat, Dekat dengan Alam',
            'hero_title_en' => 'Discover Raja Ampat, Stay Close to Nature',
            'hero_desc_id' => 'Rasakan keramahan pulau yang autentik, jelajahi lanskap bawah laut Selat Dampier yang luar biasa, dan jadilah bagian dari komunitas yang menjaga keindahan Raja Ampat.',
            'hero_desc_en' => 'Experience island hospitality, explore extraordinary marine landscapes, and become part of a community protecting the beauty of Raja Ampat.',
            'hero_youtube_id' => 'A6rSeLzvClg',
            'story_title_id' => 'Inti dari Apa yang Kami Lakukan',
            'story_title_en' => 'At The Heart Of What We Do',
            'story_desc_id' => 'Dengan menginap di Dayan Dive Homestay, Anda menjadi bagian dari upaya pelestarian lingkungan yang indah namun rapuh ini bersama Apera Foundation.',
            'story_desc_en' => 'By staying at Dayan Dive Homestay, you become part of the effort to protect this beautiful yet fragile environment alongside Apera Foundation.',
            'about_title_id' => 'Kisah Pulau Dayan',
            'about_title_en' => 'The Story of Dayan Island',
            'about_desc_id' => 'Perjalanan transformasi komunitas nelayan lokal menjaga kelestarian hayati dan membangun ekowisata mandiri di jantung Raja Ampat.',
            'about_desc_en' => 'The transformation of a local fishing village into a marine sanctuary and community-run ecotourism hub.',
            'conservation_title_id' => 'Suaka Konservasi Terumbu Karang',
            'conservation_title_en' => 'Coral Reef Conservation Sanctuary',
            'conservation_desc_id' => 'Dibiayai secara mandiri melalui ekowisata pondok dan penjagaan adat Sasi Laut di Selat Dampier.',
            'conservation_desc_en' => 'Self-funded through authentic island hospitality and customary Sasi Laut stewardship in the Dampier Strait.',
            'commerce_title_id' => 'Pasar Lokal & Kerajinan Adat',
            'commerce_title_en' => 'Local Market & Indigenous Craft',
            'commerce_desc_id' => '100% hasil penjualan langsung mendukung mama perajin Noken, minyak kelapa murni, dan koperasi hutan Batanta.',
            'commerce_desc_en' => '100% of proceeds directly support Papuan Noken weavers, virgin coconut oil artisans, and Batanta forest cooperatives.',
            'gallery_title_id' => 'Galeri Foto Pulau Dayan',
            'gallery_title_en' => 'Dayan Island Gallery',
            'gallery_desc_id' => 'Melihat sekilas keindahan bawah laut, aksi konservasi komunitas, dan kehidupan sehari-hari di homestay Dayan.',
            'gallery_desc_en' => 'A glimpse into the underwater beauty, community conservation actions, and daily life at Dayan homestay.',
            'site_whatsapp' => '+62 812-4012-4494',
            'site_email' => 'hello@dayandive.com',
            'site_tagline' => 'Rooted in the Islands. Connected to the Ocean.',
        ];
        foreach ($defaultSettings as $k => $v) {
            if (!\App\Models\Setting::where('key', $k)->exists()) {
                \App\Models\Setting::set($k, $v);
            }
        }
    }
}
