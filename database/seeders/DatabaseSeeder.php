<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Topic;
use App\Models\TopicLocationRoute;
use App\Models\User;
use App\Models\VisitSession;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Humas Wikrama',
            'email' => 'admin@smkwikrama.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Resepsionis',
            'email' => 'petugas@smkwikrama.sch.id',
            'password' => Hash::make('petugas123'),
            'role' => 'petugas',
        ]);

        $lobby = Location::create([
            'name' => 'Lobby Utama & Ruang Humas',
            'area_or_building' => 'Gedung Utama Lantai 1',
            'description' => 'Area penyambutan tamu, registrasi ulang, dan paparan profil sekolah.',
        ]);

        $labPplg = Location::create([
            'name' => 'Lab PPLG',
            'area_or_building' => 'Gedung Kompetensi Lantai 2',
            'description' => 'Laboratorium Pengembangan Perangkat Lunak dan Gim serta Teaching Factory.',
        ]);

        $ruangCbt = Location::create([
            'name' => 'Ruang CBT',
            'area_or_building' => 'Gedung Akademik Lantai 2',
            'description' => 'Ruang Computer-Based Test dan implementasi sistem pembelajaran digital.',
        ]);

        $ecoArea = Location::create([
            'name' => 'Taman & Eco-Area',
            'area_or_building' => 'Area Terbuka Kampus',
            'description' => 'Kawasan Green School, pengelolaan bank sampah, dan lingkungan hijau.',
        ]);

        $topicCbt = Topic::create([
            'name' => 'Sistem Pembelajaran & CBT',
            'category' => 'Akademik & Digitalisasi',
            'description' => 'Studi banding tata kelola pembelajaran digital dan ujian berbasis komputer (CBT).',
            'estimated_minutes' => 90,
            'is_active' => true,
        ]);

        $topicPplg = Topic::create([
            'name' => 'Kurikulum PPLG & Teaching Factory',
            'category' => 'Kompetensi Keahlian',
            'description' => 'Pendalaman kurikulum PPLG, kelas industri, dan operasional Teaching Factory.',
            'estimated_minutes' => 120,
            'is_active' => true,
        ]);

        $topicGreen = Topic::create([
            'name' => 'Green School & Tata Kelola',
            'category' => 'Manajemen & Lingkungan',
            'description' => 'Observasi program sekolah berwawasan lingkungan dan tata kelola sekolah.',
            'estimated_minutes' => 90,
            'is_active' => true,
        ]);

        $routes = [
            [$topicCbt->id, $lobby->id, 1],
            [$topicCbt->id, $ruangCbt->id, 2],

            [$topicPplg->id, $lobby->id, 1],
            [$topicPplg->id, $labPplg->id, 2],
            [$topicPplg->id, $ruangCbt->id, 3],

            [$topicGreen->id, $lobby->id, 1],
            [$topicGreen->id, $ecoArea->id, 2],
        ];

        foreach ($routes as [$topicId, $locationId, $stepOrder]) {
            TopicLocationRoute::create([
                'topic_id' => $topicId,
                'location_id' => $locationId,
                'step_order' => $stepOrder,
            ]);
        }

        VisitSession::create([
            'session_name' => 'Sesi 1 Pagi',
            'start_time' => '08:30:00',
            'end_time' => '11:30:00',
            'max_quota' => 2,
            'is_active' => true,
        ]);

        VisitSession::create([
            'session_name' => 'Sesi 2 Siang',
            'start_time' => '13:00:00',
            'end_time' => '15:30:00',
            'max_quota' => 2,
            'is_active' => true,
        ]);
    }
}
