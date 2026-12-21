<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\SiteProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Site Profile (1 baris)
        SiteProfile::create([
            'site_name'  => 'SetupSpace',
            'tagline'    => 'Ruang Inspirasi Desk Setup, Custom Keyboard & PC Build',
            'about_text' => 'SetupSpace adalah platform komunitas bagi para enthusiast produktivitas, kreator, gamer, dan perakit PC di Indonesia. Di sini kamu bisa memamerkan setup meja kerjamu, berbagi spesifikasi lengkap, serta membaca ulasan dan panduan seputar periferal.',
            'email'      => 'hello@setupspace.local',
            'phone'      => '0812-0000-1111-2222',
            'address'    => 'Jl. Teknologi Raya No. 42, Bandung',
            'logo'       => null,
        ]);

        // 2. Users (1 Admin + 3 Member)
        $admin = User::create([
            'name'     => 'Admin SetupSpace',
            'npm'      => 'ADM-0001',
            'email'    => 'admin@setupspace.test',
            'password' => Hash::make('admin123'),
            'address'  => 'Kantor Pusat SetupSpace, Bandung',
            'phone'    => '0812-1000-2000-3000',
            'photo'    => null,
            'role'     => 'admin',
        ]);

        $users = collect([
            [
                'name'    => 'Raka Pratama',
                'npm'     => 'DEV-2026-001',
                'email'   => 'raka@setupspace.test',
                'address' => 'Jl. Dago Asri No. 12, Bandung',
                'phone'   => '0812-3456-7890-0001',
            ],
            [
                'name'    => 'Nadia Putri',
                'npm'     => 'DEV-2026-002',
                'email'   => 'nadia@setupspace.test',
                'address' => 'Jl. Kaliurang KM 5, Yogyakarta',
                'phone'   => '0813-2222-3333-0002',
            ],
            [
                'name'    => 'Dimas Saputra',
                'npm'     => 'DEV-2026-003',
                'email'   => 'dimas@setupspace.test',
                'address' => 'Jl. Kemang Selatan No. 8, Jakarta',
                'phone'   => '0857-4444-5555-0003',
            ],
        ])->map(function ($item, $index) {
            return User::create([
                ...$item,
                'password'   => Hash::make('password123'),
                'photo'      => null,
                'role'       => 'user',
                'created_at' => now()->subMonths(4 - $index),
                'updated_at' => now()->subMonths(4 - $index),
            ]);
        });

        // 3. Categories
        $categories = [
            'desk-setup'      => Category::create(['name' => 'Desk Setup', 'slug' => 'desk-setup', 'type' => 'all']),
            'custom-keyboard' => Category::create(['name' => 'Custom Keyboard', 'slug' => 'custom-keyboard', 'type' => 'all']),
            'pc-build'        => Category::create(['name' => 'PC Build', 'slug' => 'pc-build', 'type' => 'all']),
            'peripherals'     => Category::create(['name' => 'Peripherals', 'slug' => 'peripherals', 'type' => 'gallery']),
            'tips-tutorial'   => Category::create(['name' => 'Tips & Tutorial', 'slug' => 'tips-tutorial', 'type' => 'article']),
        ];

        // 4. Galleries (simpan file foto asli di storage/app/public/galleries/ sesuai nama di bawah)
        $galleries = [
            [
                'user_id'     => $users[0]->id,
                'category_id' => $categories['desk-setup']->id,
                'title'       => 'Minimalist Walnut Coding Desk',
                'image'       => 'galleries/setup-1.jpg',
                'specs'       => "Monitor: LG 27\" 4K IPS\nMeja: Solid Walnut 160x70cm\nKursi: Ergonomic Mesh Chair\nLamp: Xiaomi ScreenBar",
                'description' => 'Setup minimalis bernuansa kayu hangat untuk fokus coding dan WFH seharian tanpa kabel berantakan.',
                'months_ago'  => 5,
            ],
            [
                'user_id'     => $users[1]->id,
                'category_id' => $categories['desk-setup']->id,
                'title'       => 'Monochrome Dual Monitor Setup',
                'image'       => 'galleries/setup-2.jpg',
                'specs'       => "Monitor 1: Dell U2723QE\nMonitor 2: Dell 24\" Vertical\nStand: North Bayou Dual Arm\nAudio: Edifier MR4 White",
                'description' => 'Menggunakan monitor kedua secara vertikal agar sangat nyaman saat membaca dokumentasi dan log terminal.',
                'months_ago'  => 4,
            ],
            [
                'user_id'     => $users[2]->id,
                'category_id' => $categories['pc-build']->id,
                'title'       => 'All-Black Stealth ITX Build',
                'image'       => 'galleries/pc-1.jpg',
                'specs'       => "CPU: Ryzen 7 7800X3D\nGPU: RTX 4070 Super\nRAM: 32GB DDR5 6000MHz\nCase: Cooler Master NR200P",
                'description' => 'Rakit PC ukuran mungil tanpa lampu RGB berlebihan, tetapi tetap bertenaga untuk gaming dan rendering.',
                'months_ago'  => 3,
            ],
            [
                'user_id'     => $users[0]->id,
                'category_id' => $categories['custom-keyboard']->id,
                'title'       => 'Keychron Q1 Pro Retro Beige',
                'image'       => 'galleries/keyboard-1.jpg',
                'specs'       => "Barebone: Keychron Q1 Pro\nSwitch: Gateron Oil King (Lubed)\nKeycaps: GMK Classic Retro Clone\nMod: Tape Mod + PE Foam",
                'description' => 'Fokus menghasilkan suara ketikan thocky yang lembut untuk sesi mengetik jangka panjang.',
                'months_ago'  => 3,
            ],
            [
                'user_id'     => $users[1]->id,
                'category_id' => $categories['custom-keyboard']->id,
                'title'       => 'Split Ergo Mechanical 65%',
                'image'       => 'galleries/keyboard-2.jpg',
                'specs'       => "Layout: Split 65%\nSwitch: Gazzew Boba U4T\nKeycaps: PBT Botanical\nCable: Custom Coiled Aviator",
                'description' => 'Solusi mengurangi pegal di pergelangan tangan dengan posisi bahu yang lebih rileks saat bekerja.',
                'months_ago'  => 2,
            ],
            [
                'user_id'     => $users[2]->id,
                'category_id' => $categories['pc-build']->id,
                'title'       => 'White Airflow Mid-Tower 2026',
                'image'       => 'galleries/pc-2.jpg',
                'specs'       => "CPU: Intel Core Ultra 5\nGPU: RX 7800 XT White\nCooler: AIO 360mm White\nCase: Lian Li Lancool 216",
                'description' => 'Kombinasi airflow maksimal dan estetika serba putih yang tetap dingin saat beban penuh.',
                'months_ago'  => 1,
            ],
            [
                'user_id'     => $users[0]->id,
                'category_id' => $categories['peripherals']->id,
                'title'       => 'Compact Audio & Desk Essentials',
                'image'       => 'galleries/peripheral-1.jpg',
                'specs'       => "DAC/Amp: FiiO K5 Pro\nHeadphone: Sennheiser HD560S\nMouse: Logitech MX Master 3S",
                'description' => 'Periferal wajib untuk meningkatkan kenyamanan kerja harian sekaligus kualitas audio saat santai.',
                'months_ago'  => 1,
            ],
            [
                'user_id'     => $users[1]->id,
                'category_id' => $categories['desk-setup']->id,
                'title'       => 'Cozy Night Coding Corner',
                'image'       => 'galleries/setup-3.jpg',
                'specs'       => "Ambient Light: LED Strip Warm 2700K\nDesk Mat: Wool Felt Dark Grey\nKeyboard: 75% Gasket Mount",
                'description' => 'Pencahayaan warm ambient di belakang meja membuat mata jauh lebih nyaman ketika ngoding malam hari.',
                'months_ago'  => 0,
            ],
        ];

        foreach ($galleries as $item) {
            $date = now()->subMonths($item['months_ago'])->subDays(rand(1, 15));
            Gallery::create([
                'user_id'     => $item['user_id'],
                'category_id' => $item['category_id'],
                'title'       => $item['title'],
                'slug'        => Str::slug($item['title']),
                'image'       => $item['image'],
                'specs'       => $item['specs'],
                'description' => $item['description'],
                'created_at'  => $date,
                'updated_at'  => $date,
            ]);
        }

        // 5. Articles
        $articles = [
            [
                'user_id'     => $users[0]->id,
                'category_id' => $categories['tips-tutorial']->id,
                'title'       => 'Panduan Cable Management Meja Kerja di Bawah 200 Ribu',
                'thumbnail'   => 'articles/article-1.jpg',
                'content'     => "Meja yang rapi berdampak besar pada fokus kerja. Kamu tidak perlu membeli aksesoris mahal untuk menyembunyikan kabel.\n\n1. Gunakan under-desk cable tray berbahan jaring besi.\n2. Kelompokkan kabel dengan velcro strap agar mudah dibongkar pasang.\n3. Tempelkan stop kontak di bawah meja dengan double tape heavy duty.\n4. Pisahkan jalur kabel listrik dengan kabel display/data untuk kerapian maksimal.",
                'views'       => 342,
                'months_ago'  => 4,
            ],
            [
                'user_id'     => $users[1]->id,
                'category_id' => $categories['custom-keyboard']->id,
                'title'       => 'Memilih Switch Keyboard Mechanical: Linear, Tactile, atau Clicky?',
                'thumbnail'   => 'articles/article-2.jpg',
                'content'     => "Banyak pemula bingung saat memilih switch pertama mereka.\n\n- Linear: terasa halus dari atas ke bawah tanpa benjolan. Populer untuk gaming dan ruang kerja bersama.\n- Tactile: memiliki umpan balik (bump) halus saat tombol tertekan. Favorit untuk mengetik dan coding.\n- Clicky: menghasilkan bunyi klik nyaring. Seru di rumah sendiri, tetapi kurang ramah untuk kantor atau perpustakaan.",
                'views'       => 518,
                'months_ago'  => 3,
            ],
            [
                'user_id'     => $users[2]->id,
                'category_id' => $categories['pc-build']->id,
                'title'       => 'Kesalahan Umum Saat Merakit PC Pertama Kali',
                'thumbnail'   => 'articles/article-3.jpg',
                'content'     => "Merakit PC sendiri itu menyenangkan, namun hindari beberapa kesalahan klasik ini:\n\n1. Lupa melepas plastik pelindung di bawah heatsink CPU cooler.\n2. Memasang kabel HDMI di motherboard padahal memakai GPU dedicated.\n3. Salah mengaktifkan profil XMP/EXPO sehingga RAM berjalan di kecepatan default.\n4. Mengabaikan arah airflow kipas casing (intake vs exhaust).",
                'views'       => 612,
                'months_ago'  => 2,
            ],
            [
                'user_id'     => $users[0]->id,
                'category_id' => $categories['desk-setup']->id,
                'title'       => 'Apakah Monitor Arm Layak Dibeli untuk Setup Mahasiswa?',
                'thumbnail'   => 'articles/article-4.jpg',
                'content'     => "Kaki monitor bawaan biasanya memakan banyak ruang di meja kost yang sempit. Dengan monitor arm seharga mulai 200 ribuan, ruang di bawah monitor menjadi lega untuk menyimpan notebook, keyboard, atau dock laptop.\n\nSelain itu, tinggi layar dapat disejajarkan tepat dengan posisi mata sehingga leher tidak cepat pegal.",
                'views'       => 289,
                'months_ago'  => 1,
            ],
            [
                'user_id'     => $users[1]->id,
                'category_id' => $categories['tips-tutorial']->id,
                'title'       => 'Cara Memilih Pencahayaan Meja Kerja agar Mata Tidak Cepat Lelah',
                'thumbnail'   => 'articles/article-5.jpg',
                'content'     => "Bekerja di depan monitor terang dalam ruangan gelap memaksa pupil mata terus beradaptasi.\n\nKombinasikan monitor light bar dengan lampu ambient hangat (2700K–3000K) di belakang monitor. Hasilnya, kontras layar lebih seimbang dan suasana setup terasa jauh lebih nyaman.",
                'views'       => 194,
                'months_ago'  => 0,
            ],
            [
                'user_id'     => $users[2]->id,
                'category_id' => $categories['pc-build']->id,
                'title'       => 'Draft: Rekomendasi Rakit PC 10 Jutaan Terbaik',
                'thumbnail'   => 'articles/article-6.jpg',
                'content'     => "Artikel ini masih dalam proses penyusunan harga komponen terbaru.",
                'status'      => 'draft',
                'views'       => 12,
                'months_ago'  => 0,
            ],
        ];

        foreach ($articles as $item) {
            $date = now()->subMonths($item['months_ago'])->subDays(rand(1, 12));
            Article::create([
                'user_id'     => $item['user_id'],
                'category_id' => $item['category_id'],
                'title'       => $item['title'],
                'slug'        => Str::slug($item['title']),
                'thumbnail'   => $item['thumbnail'],
                'content'     => $item['content'],
                'status'      => $item['status'] ?? 'published',
                'views'       => $item['views'],
                'created_at'  => $date,
                'updated_at'  => $date,
            ]);
        }

        // 6. Contact Messages
        Contact::insert([
            [
                'name'       => 'Budi Santoso',
                'email'      => 'budi@gmail.com',
                'subject'    => 'Kolaborasi Event Komunitas Keyboard',
                'message'    => 'Halo tim SetupSpace, apakah komunitas kami boleh mengadakan meetup showcase keyboard dan dipublikasikan di sini?',
                'is_read'    => false,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name'       => 'Siti Rahma',
                'email'      => 'siti.rahma@yahoo.com',
                'subject'    => 'Kendala Upload Foto',
                'message'    => 'Saya gagal mengunggah foto setup dengan ukuran 4MB. Berapa batas ukuran maksimal file gambar?',
                'is_read'    => false,
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'name'       => 'Andi Wijaya',
                'email'      => 'andi.w@example.com',
                'subject'    => 'Saran Kategori Baru',
                'message'    => 'Boleh ditambahkan kategori khusus Setup Tablet / iPad Productivity?',
                'is_read'    => true,
                'created_at' => now()->subDays(12),
                'updated_at' => now()->subDays(10),
            ],
            [
                'name'       => 'Fajar Nugroho',
                'email'      => 'fajar@example.com',
                'subject'    => 'Apresiasi Website',
                'message'    => 'Website-nya keren banget dan jadi referensi utama waktu saya menata meja kerja baru!',
                'is_read'    => true,
                'created_at' => now()->subDays(20),
                'updated_at' => now()->subDays(18),
            ],
        ]);
    }
}