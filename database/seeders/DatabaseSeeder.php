<?php

namespace Database\Seeders;

use App\Models\Cafe;
use App\Models\Review;
use App\Models\User;
use App\Models\Facility;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        $admin = User::create([
            'name' => 'Admin CafeFinder',
            'email' => 'admin@cafefinder.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create sample members
        $member1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        $member2 = User::create([
            'name' => 'Dera Amelia',
            'email' => 'dera@example.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        // Create facilities to match filters and tags
        $facilities = [
            ['name' => 'WiFi Cepat', 'icon' => 'wifi'],
            ['name' => 'Power Outlet', 'icon' => 'plug'],
            ['name' => 'Outdoor Seating', 'icon' => 'sun'],
            ['name' => 'Smoking Area', 'icon' => 'smoking'],
            ['name' => 'Parkir Luas', 'icon' => 'car'],
            ['name' => 'AC', 'icon' => 'snowflake'],
            ['name' => 'Live Music', 'icon' => 'music'],
            ['name' => 'Meeting Room', 'icon' => 'briefcase'],
            ['name' => 'Pet Friendly', 'icon' => 'paw'],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }

        // List of 52 cafe names to generate rich unique dataset
        $cafeNames = [
            'Sekala Cafe and Shisha',
            'Warkop Sumringah',
            'Choco Klik Cafe',
            'Hangout Cafe & Resto',
            'Table Nine Kitchen & Co.',
            'Loja Cafe Purwokerto',
            'Kopi Sadis Purbalingga',
            'Banyu Mili Cafe & Resto',
            'Kopi Karang Purbalingga',
            'Piknik Kopi Purbalingga',
            'Kopi Senja Purwokerto',
            'Sore Hari Coffee',
            'Ruang Nugas Space',
            'Garis Batas Kopi',
            'Titik Temu Space Purwokerto',
            'Kopi & Teman',
            'Kancah Kopi',
            'Seduhan Jiwa Coffee',
            'Kopi Sila Purbalingga',
            'Cangkir Hangat Cafe',
            'Warung Kopi Rakyat',
            'Kopi Halaman',
            'Taman Kopi Resto',
            'Kopi Sejuk Baturraden',
            'Lentera Cafe',
            'Coffee Corner',
            'Brew & Bite',
            'Kopi Kampus Unsoed',
            'Kopi Pagi Purwokerto',
            'Kopi Sepeda Purbalingga',
            'Kedai Seduh Sore',
            'Gula & Kopi',
            'Kopi Tradisi Purwokerto',
            'Gubuk Kopi',
            'Kopi Puncak Purbalingga',
            'Kopi & Cokelat',
            'Coffee Lab Room',
            'Kopi Kebun Purwokerto',
            'Selasar Kopi',
            'Kopi Kita',
            'Kopi Rasa Purbalingga',
            'Kopi Sahabat',
            'Aroma Kopi Coffee',
            'Dapur Kopi & Eatery',
            'Kopi Damai Space',
            'Kopi Rindu Purwokerto',
            'Kopi Hangat Senja',
            'Kopi Sore Hari',
            'Kopi Malam Purbalingga',
            'Kopi Subuh Purwokerto',
            'Kopi Nusantara Purbalingga',
            'Kopi Oey Purwokerto'
        ];

        $priceRanges = ['<Rp25.000', 'Rp25.000-Rp50.000', 'Rp50.000-Rp100.000', '>Rp100.000'];
        $vibesList = ['Work-friendly', 'Aesthetic', 'Cozy', 'Minimalist'];

        $descriptions = [
            'Tempat nugas dan kerja yang sangat tenang dengan jaringan internet yang super kencang.',
            'Kafe estetik dengan arsitektur semi-industrial modern, sangat cocok untuk berswafoto instagramable.',
            'Suasana rumahan yang sangat cozy untuk bersantai menghabiskan sore hari bersama secangkir kopi pilihan.',
            'Spesialis es kopi susu dengan racikan biji kopi arabika lokal terbaik dari lereng gunung Slamet.',
            'Menawarkan area outdoor yang luas dikelilingi taman hijau yang menyejukkan hati dan pikiran.',
            'Tempat asyik berkumpul keluarga dengan live music akustik hangat setiap akhir pekan.'
        ];

        $googlePhotoUrls = [
            'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb', // Society Coffee House
            'https://images.unsplash.com/photo-1493857671505-72967e2e2760', // Orak Arik Cafe
            'https://images.unsplash.com/photo-1554118811-1e0d58224f24', // Choco Klik
            'https://images.unsplash.com/photo-1511920170033-f8396924c348', // Hangout Cafe
            'https://images.unsplash.com/photo-1559925393-8be0ec4767c8', // Table Nine
            'https://images.unsplash.com/photo-1461023058943-07fcbe16d735', // Loja Cafe
            'https://images.unsplash.com/photo-1498804103079-a6351b050096', // Kopi Sadis
            'https://images.unsplash.com/photo-1544025162-d76694265947', // Banyu Mili
            'https://images.unsplash.com/photo-1453614512568-c4024d13c247', // Kopi Karang
            'https://images.unsplash.com/photo-1507133750040-4a8f57021571'  // Piknik Kopi
        ];

        // Loop to generate 52 unique cafes
        for ($i = 0; $i < 52; $i++) {
            $city = ($i % 3 === 0) ? 'Purbalingga' : 'Purwokerto';
            $name = $cafeNames[$i] ?? ("Kafe " . ($i + 1));

            $price = $priceRanges[array_rand($priceRanges)];

            // Random vibes selection (1 or 2 vibes)
            $vibeCount = rand(1, 2);
            $randVibesKeys = (array) array_rand($vibesList, $vibeCount);
            $selectedVibes = [];
            foreach ($randVibesKeys as $key) {
                $selectedVibes[] = $vibesList[$key];
            }
            $vibe = implode(', ', $selectedVibes);

            // Latitude and longitude
            if ($city === 'Purwokerto') {
                $lat = -7.4150 - (rand(-150, 150) / 10000);
                $lng = 109.2450 + (rand(-200, 200) / 10000);
                $address = 'Jl. ' . ['HR. Boenyamin', 'Overste Isdiman', 'Prof. Dr. Suharso', 'Jend. Sudirman', 'Gatot Subroto', 'Raya Baturraden'][rand(0, 5)] . ' No. ' . rand(1, 150);
            } else {
                $lat = -7.3875 - (rand(-100, 100) / 10000);
                $lng = 109.3625 + (rand(-150, 150) / 10000);
                $address = 'Jl. ' . ['Ahmad Yani', 'Jend. Sudirman', 'Letkol Isdiman', 'Jend. Soedirman', 'MT. Haryono'][rand(0, 4)] . ' No. ' . rand(1, 120);
            }

            $description = $descriptions[$i % count($descriptions)];
            $photoUrl = $googlePhotoUrls[$i % count($googlePhotoUrls)];

            $cafe = Cafe::create([
                'name' => $name,
                'address' => $address,
                'city' => $city,
                'latitude' => $lat,
                'longitude' => $lng,
                'phone' => '08' . rand(1000, 9999) . '-' . rand(1000, 9999) . '-' . rand(10, 99),
                'description' => $description,
                'price_range' => $price,
                'vibe' => $vibe,
                'opening_hours' => sprintf('%02d:00 - %02d:00', rand(7, 12), rand(21, 24)),
                'image' => $photoUrl . '?w=800',
                'status' => 'active'
            ]);

            // Attach 2 to 5 random facilities
            $facilityCount = rand(2, 5);
            $randomFacs = Facility::inRandomOrder()->take($facilityCount)->get();
            foreach ($randomFacs as $fac) {
                $cafe->facilities()->attach($fac->id);
            }

            // Create 3 to 7 reviews per cafe (unique user per cafe)
            $reviewCount = rand(3, 7);
            $existingReviews = [];
            $reviewUsers = [1, 2, 3]; // admin + 2 members
            for ($r = 0; $r < $reviewCount && $r < count($reviewUsers); $r++) {
                $rating = rand(4, 5);
                Review::create([
                    'cafe_id' => $cafe->id,
                    'user_id' => $reviewUsers[$r],
                    'rating' => $rating,
                    'comment' => $this->getRandomComment($rating),
                    'status' => 'approved',
                ]);
            }

            $cafe->calculateRating();
        }
    }

    private function getRandomComment(int $rating): string
    {
        $comments = [
            5 => [
                'Tempatnya sangat bersih! Suasana nyaman sekali dan kopinya mantap.',
                'Pelayanan ramah sekali, porsi makanannya pas, kopinya mantap.',
                'Cocok sekali untuk nugas atau sekadar cari inspirasi. Top bgt!',
                'Suasananya asri, baristanya sangat berpengalaman.',
            ],
            4 => [
                'Tempatnya bagus, kopinya lumayan enak. Cocok buat nongkrong.',
                'WiFi lumayan kencang untuk kirim tugas. Rekomendasi buat mahasiswa.',
                'Harga cukup bersahabat untuk kantong mahasiswa di sini.',
                'Tempat parkirnya luas, nongkrong jadi makin santai.',
            ],
        ];

        $list = $comments[$rating] ?? $comments[4];
        return $list[array_rand($list)];
    }
}