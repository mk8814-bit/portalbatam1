<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Destination;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@portalbatam.com',
            'password' => 'password123',
            'role' => 'super_admin',
            'phone' => '081234567890',
        ]);

        // Create Admin
        User::create([
            'name' => 'Admin Portal',
            'email' => 'admin@portalbatam.com',
            'password' => 'password123',
            'role' => 'admin',
            'phone' => '081234567891',
        ]);

        // Create Vendor
        User::create([
            'name' => 'Vendor Batam',
            'email' => 'vendor@portalbatam.com',
            'password' => 'password123',
            'role' => 'vendor',
            'phone' => '081234567892',
        ]);

        // Create Tour Guide
        User::create([
            'name' => 'Budi Tour Guide',
            'email' => 'tourguide@portalbatam.com',
            'password' => 'password123',
            'role' => 'tour_guide',
            'phone' => '081234567893',
        ]);

        // Create Wisatawan
        User::create([
            'name' => 'Andi Wisatawan',
            'email' => 'wisatawan@portalbatam.com',
            'password' => 'password123',
            'role' => 'wisatawan',
            'phone' => '081234567894',
        ]);

        // Create Sample Destinations
        $destinations = [
            [
                'name' => 'Barelang Bridge',
                'description' => 'Jembatan ikonik yang menghubungkan 6 pulau di Batam. Pemandangan laut yang spektakuler dan spot foto yang instagramable. Barelang merupakan singkatan dari Batam, Rempang, dan Galang.',
                'location' => 'Barelang, Batam',
                'category' => 'Alam',
                'price' => 25000,
                'quota' => 200,
                'tour_guide_fee' => 150000,
                'operating_hours' => '06:00 - 18:00',
            ],
            [
                'name' => 'Pantai Nongsa',
                'description' => 'Pantai berpasir putih di pesisir timur Batam dengan air laut yang jernih dan tenang. Cocok untuk berenang, snorkeling, dan menikmati sunset yang indah.',
                'location' => 'Nongsa, Batam',
                'category' => 'Pantai',
                'price' => 35000,
                'quota' => 150,
                'tour_guide_fee' => 200000,
                'operating_hours' => '07:00 - 18:00',
            ],
            [
                'name' => 'Nagoya Hill Mall',
                'description' => 'Pusat perbelanjaan terbesar di Batam dengan berbagai toko branded, restoran, dan hiburan. Tempat favorit untuk belanja oleh-oleh dan barang elektronik.',
                'location' => 'Nagoya, Batam',
                'category' => 'Belanja',
                'price' => 0,
                'quota' => 500,
                'tour_guide_fee' => 100000,
                'operating_hours' => '10:00 - 22:00',
            ],
            [
                'name' => 'Masjid Raya Batam',
                'description' => 'Masjid megah dengan arsitektur yang menakjubkan. Menjadi landmark religi kota Batam dan sering dikunjungi wisatawan untuk melihat keindahan arsitekturnya.',
                'location' => 'Batam Center',
                'category' => 'Religi',
                'price' => 0,
                'quota' => 300,
                'tour_guide_fee' => 100000,
                'operating_hours' => '05:00 - 21:00',
            ],
            [
                'name' => 'Kampung Vietnam',
                'description' => 'Situs bersejarah peninggalan pengungsi Vietnam era 1970-an. Terdapat museum kecil dan berbagai artefak yang menceritakan kisah para pengungsi.',
                'location' => 'Galang, Batam',
                'category' => 'Budaya',
                'price' => 20000,
                'quota' => 100,
                'tour_guide_fee' => 175000,
                'operating_hours' => '08:00 - 17:00',
            ],
            [
                'name' => 'Pantai Melur',
                'description' => 'Pantai tersembunyi yang masih alami dengan pasir putih dan air biru jernih. Tempat sempurna untuk piknik dan bersantai jauh dari keramaian kota.',
                'location' => 'Galang Baru, Batam',
                'category' => 'Pantai',
                'price' => 15000,
                'quota' => 80,
                'tour_guide_fee' => 150000,
                'operating_hours' => '07:00 - 17:00',
            ],
            [
                'name' => 'Ocarina Park',
                'description' => 'Taman rekreasi tepi laut dengan wahana permainan, area bermain anak, go-kart, dan berbagai atraksi menarik. Cocok untuk liburan keluarga.',
                'location' => 'Batam Center',
                'category' => 'Hiburan',
                'price' => 50000,
                'quota' => 250,
                'tour_guide_fee' => 125000,
                'operating_hours' => '09:00 - 21:00',
            ],
            [
                'name' => 'Seafood Center Barelang',
                'description' => 'Pusat kuliner seafood terbaik di Batam. Nikmati berbagai hidangan laut segar langsung dari nelayan lokal dengan harga terjangkau.',
                'location' => 'Barelang, Batam',
                'category' => 'Kuliner',
                'price' => 0,
                'quota' => 200,
                'tour_guide_fee' => 100000,
                'operating_hours' => '10:00 - 22:00',
            ],
            [
                'name' => 'Taman Dendang Melayu',
                'description' => 'Taman budaya yang menyuguhkan kesenian Melayu tradisional. Pengunjung dapat menyaksikan pertunjukan tari, musik, dan mengenal adat istiadat Melayu Batam.',
                'location' => 'Batam Center',
                'category' => 'Budaya',
                'price' => 30000,
                'quota' => 120,
                'tour_guide_fee' => 150000,
                'operating_hours' => '09:00 - 17:00',
            ],
            [
                'name' => 'Pulau Abang',
                'description' => 'Pulau eksotis dengan terumbu karang yang menakjubkan. Destinasi terbaik untuk diving dan snorkeling di kepulauan Batam. Air jernih dan kehidupan laut yang kaya.',
                'location' => 'Galang, Batam',
                'category' => 'Alam',
                'price' => 75000,
                'quota' => 50,
                'tour_guide_fee' => 300000,
                'operating_hours' => '06:00 - 16:00',
            ],
        ];

        foreach ($destinations as $dest) {
            Destination::create($dest);
        }
    }
}
