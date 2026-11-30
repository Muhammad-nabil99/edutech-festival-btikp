<?php

namespace Database\Seeders;

use App\Models\Registration;
use App\Models\RegistrationSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Administrator BTIKP
        User::updateOrCreate(
            ['email' => 'admin@btikp.sultra.go.id'],
            [
                'name' => 'Administrator BTIKP',
                'username' => 'admin',
                'role' => 'admin',
                'category' => null,
                'judge_role' => null,
                'password' => Hash::make('adminbtikp2026!'),
            ]
        );

        // 2. Enam Akun Dewan Juri: 3 Juri Gim Edukasi & 3 Juri MPI
        $judges = [
            // --- DEWAN JURI GIM EDUKASI ---
            [
                'name' => 'Dewan Juri 1 (Gim Edukasi)',
                'username' => 'juri1_gim',
                'email' => 'juri1.gim@edutech.btikp.id',
                'role' => 'judge',
                'category' => 'gim_edukasi',
                'judge_role' => 1,
                'password' => 'password123',
            ],
            [
                'name' => 'Dewan Juri 2 (Gim Edukasi)',
                'username' => 'juri2_gim',
                'email' => 'juri2.gim@edutech.btikp.id',
                'role' => 'judge',
                'category' => 'gim_edukasi',
                'judge_role' => 2,
                'password' => 'password123',
            ],
            [
                'name' => 'Dewan Juri 3 (Gim Edukasi)',
                'username' => 'juri3_gim',
                'email' => 'juri3.gim@edutech.btikp.id',
                'role' => 'judge',
                'category' => 'gim_edukasi',
                'judge_role' => 3,
                'password' => 'password123',
            ],

            // --- DEWAN JURI MEDIA PEMBELAJARAN INTERAKTIF (MPI) ---
            [
                'name' => 'Dewan Juri 1 (MPI)',
                'username' => 'juri1_mpi',
                'email' => 'juri1.mpi@edutech.btikp.id',
                'role' => 'judge',
                'category' => 'media_pembelajaran_interaktif',
                'judge_role' => 1,
                'password' => 'password123',
            ],
            [
                'name' => 'Dewan Juri 2 (MPI)',
                'username' => 'juri2_mpi',
                'email' => 'juri2.mpi@edutech.btikp.id',
                'role' => 'judge',
                'category' => 'media_pembelajaran_interaktif',
                'judge_role' => 2,
                'password' => 'password123',
            ],
            [
                'name' => 'Dewan Juri 3 (MPI)',
                'username' => 'juri3_mpi',
                'email' => 'juri3.mpi@edutech.btikp.id',
                'role' => 'judge',
                'category' => 'media_pembelajaran_interaktif',
                'judge_role' => 3,
                'password' => 'password123',
            ],
        ];

        foreach ($judges as $judge) {
            User::updateOrCreate(
                ['username' => $judge['username']],
                [
                    'name' => $judge['name'],
                    'email' => $judge['email'],
                    'role' => $judge['role'],
                    'category' => $judge['category'],
                    'judge_role' => $judge['judge_role'],
                    'password' => Hash::make($judge['password']),
                ]
            );
        }

        // Hapus akun juri lama yang redundan jika ada (misal juri1/juri2/juri3 lama agar tidak bentrok)
        User::whereIn('username', ['juri1', 'juri2', 'juri3'])
            ->where('role', 'judge')
            ->delete();

        // 3. Pengaturan Registrasi Awal (Default: Buka)
        RegistrationSetting::firstOrCreate(
            ['id' => 1],
            [
                'mode' => 'manual',
                'is_open' => true,
                'start_time' => null,
                'end_time' => null,
                'closed_message' => 'Pendaftaran ditutup',
            ]
        );

        // 4. Data Peserta (Masing-masing 10 Peserta untuk MPI dan 10 Peserta untuk Gim Edukasi)
        $mpiParticipants = [
            [
                'registration_number' => 'EDUTECH-2026-0001',
                'full_name' => 'Dr. La Ode Muhammad Rizal, S.Pd., M.Pd.',
                'school_name' => 'SMAN 1 KENDARI',
                'regency_city' => 'Kota Kendari',
                'email' => 'laode.rizal@sman1kendari.sch.id',
                'whatsapp_number' => '081234567801',
                'learning_category' => 'media_pembelajaran_interaktif',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://canva.com/design/DAF-mpi-kimia-ikatan/view',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0002',
                'full_name' => 'Sitti Rahmawati, S.Pd., M.Pd.',
                'school_name' => 'SMAN 2 BAUBAU',
                'regency_city' => 'Kota Baubau',
                'email' => 'sitti.rahmawati@sman2baubau.sch.id',
                'whatsapp_number' => '081234567802',
                'learning_category' => 'media_pembelajaran_interaktif',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://genial.ly/p/mpi-biologi-sel-tumbuhan/view',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0003',
                'full_name' => 'Ahmad Fauzi, S.Si.',
                'school_name' => 'SMAN 1 KOLAKA',
                'regency_city' => 'Kabupaten Kolaka',
                'email' => 'ahmad.fauzi@sman1kolaka.sch.id',
                'whatsapp_number' => '081234567803',
                'learning_category' => 'media_pembelajaran_interaktif',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://sites.google.com/view/mpi-fisika-gelombang/view',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0004',
                'full_name' => 'Nur Hikmah, S.Pd.',
                'school_name' => 'SMKN 1 UNAAHA',
                'regency_city' => 'Kabupaten Konawe',
                'email' => 'nur.hikmah@smkn1unaaha.sch.id',
                'whatsapp_number' => '081234567804',
                'learning_category' => 'media_pembelajaran_interaktif',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://canva.com/design/DAF-mpi-trigonometri/view',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0005',
                'full_name' => 'Hendra Kurniawan, S.Kom.',
                'school_name' => 'SMKN 2 KENDARI',
                'regency_city' => 'Kota Kendari',
                'email' => 'hendra.k@smkn2kendari.sch.id',
                'whatsapp_number' => '081234567805',
                'learning_category' => 'media_pembelajaran_interaktif',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://sway.cloud.microsoft/mpi-jaringan-komputer/view',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0006',
                'full_name' => 'Wa Ode Nurlina, S.Pd.',
                'school_name' => 'SMAN 1 RAHA',
                'regency_city' => 'Kabupaten Muna',
                'email' => 'waode.nurlina@sman1raha.sch.id',
                'whatsapp_number' => '081234567806',
                'learning_category' => 'media_pembelajaran_interaktif',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://genial.ly/p/mpi-sejarah-kerajaan-tiworo/view',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0007',
                'full_name' => 'Muhammad Firman, S.Pd.Gr.',
                'school_name' => 'SMAN 1 WANGI-WANGI',
                'regency_city' => 'Kabupaten Wakatobi',
                'email' => 'm.firman@sman1wangi.sch.id',
                'whatsapp_number' => '081234567807',
                'learning_category' => 'media_pembelajaran_interaktif',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://sites.google.com/view/mpi-konservasi-terumbu/view',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0008',
                'full_name' => 'Andi Tenri Bau, S.Pd.',
                'school_name' => 'SMAN 1 LASUSUA',
                'regency_city' => 'Kabupaten Kolaka Utara',
                'email' => 'andi.tenri@sman1lasusua.sch.id',
                'whatsapp_number' => '081234567808',
                'learning_category' => 'media_pembelajaran_interaktif',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://canva.com/design/DAF-mpi-english-debate/view',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0009',
                'full_name' => 'Dewi Sartika, S.Pd.',
                'school_name' => 'SMAN 1 PASARWAJO',
                'regency_city' => 'Kabupaten Buton',
                'email' => 'dewi.sartika@sman1pasarwajo.sch.id',
                'whatsapp_number' => '081234567809',
                'learning_category' => 'media_pembelajaran_interaktif',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://sites.google.com/view/mpi-geografi-aspal-buton/view',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0010',
                'full_name' => 'Fathur Rahman, S.Pd., M.Si.',
                'school_name' => 'SMAN 1 RUMBIA',
                'regency_city' => 'Kabupaten Bombana',
                'email' => 'fathur.rahman@sman1rumbia.sch.id',
                'whatsapp_number' => '081234567810',
                'learning_category' => 'media_pembelajaran_interaktif',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://genial.ly/p/mpi-sosiologi-masyarakat-adat/view',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
        ];

        $gimParticipants = [
            [
                'registration_number' => 'EDUTECH-2026-0011',
                'full_name' => 'Wa Ode Sitti Aminah, S.Kom.',
                'school_name' => 'SMKN 1 BAUBAU',
                'regency_city' => 'Kota Baubau',
                'email' => 'aminah.waode@gmail.com',
                'whatsapp_number' => '082198765411',
                'learning_category' => 'gim_edukasi',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://itch.io/edutech-math-adventure-sultra',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0012',
                'full_name' => 'Ilham Jaya Perkasa, S.Kom.',
                'school_name' => 'SMKN 1 KENDARI',
                'regency_city' => 'Kota Kendari',
                'email' => 'ilham.jaya@smkn1kendari.sch.id',
                'whatsapp_number' => '082198765412',
                'learning_category' => 'gim_edukasi',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://scratch.mit.edu/projects/aksara-daerah-sultra-game',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0013',
                'full_name' => 'Rahmat Hidayat, S.Pd.',
                'school_name' => 'SMAN 1 WUNDULAKO',
                'regency_city' => 'Kabupaten Kolaka',
                'email' => 'rahmat.h@sman1wundulako.sch.id',
                'whatsapp_number' => '082198765413',
                'learning_category' => 'gim_edukasi',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://itch.io/virtual-lab-chemistry-heroes',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0014',
                'full_name' => 'Dian Permatasari, S.Pd.',
                'school_name' => 'SMAN 1 ANDOOLO',
                'regency_city' => 'Kabupaten Konawe Selatan',
                'email' => 'dian.permatasari@gmail.com',
                'whatsapp_number' => '082198765414',
                'learning_category' => 'gim_edukasi',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://wordwall.net/resource/gim-ekosistem-rawa-aopa',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0015',
                'full_name' => 'Farhan Alamsyah, S.Kom.',
                'school_name' => 'SMKN 3 KENDARI',
                'regency_city' => 'Kota Kendari',
                'email' => 'farhan.alamsyah@smkn3kendari.sch.id',
                'whatsapp_number' => '082198765415',
                'learning_category' => 'gim_edukasi',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://itch.io/cyber-shield-smk-security-game',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0016',
                'full_name' => 'Wa Ode Rosmini, S.Pd.',
                'school_name' => 'SMAN 2 RAHA',
                'regency_city' => 'Kabupaten Muna',
                'email' => 'waode.rosmini@gmail.com',
                'whatsapp_number' => '082198765416',
                'learning_category' => 'gim_edukasi',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://scratch.mit.edu/projects/labirin-tata-surya-muna',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0017',
                'full_name' => 'La Ode Safaruddin, S.Pd.',
                'school_name' => 'SMAN 1 TOMIA',
                'regency_city' => 'Kabupaten Wakatobi',
                'email' => 'laode.safar@sman1tomia.sch.id',
                'whatsapp_number' => '082198765417',
                'learning_category' => 'gim_edukasi',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://itch.io/ocean-guardian-wakatobi-diver',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0018',
                'full_name' => 'Eka Putri Lestari, S.Pd.',
                'school_name' => 'SMAN 1 TIRAWUTA',
                'regency_city' => 'Kabupaten Kolaka Timur',
                'email' => 'eka.putri@sman1tirawuta.sch.id',
                'whatsapp_number' => '082198765418',
                'learning_category' => 'gim_edukasi',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://scratch.mit.edu/projects/pecahan-master-adventure',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0019',
                'full_name' => 'Agung Prasetyo, S.Kom.',
                'school_name' => 'SMKN 1 BATAUGA',
                'regency_city' => 'Kabupaten Buton Selatan',
                'email' => 'agung.prasetyo@smkn1batauga.sch.id',
                'whatsapp_number' => '082198765419',
                'learning_category' => 'gim_edukasi',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://itch.io/benteng-keraton-chronicles',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
            [
                'registration_number' => 'EDUTECH-2026-0020',
                'full_name' => 'Sri Wahyuni, S.Pd.',
                'school_name' => 'SMAN 1 LAWA',
                'regency_city' => 'Kabupaten Muna Barat',
                'email' => 'sri.wahyuni@sman1lawa.sch.id',
                'whatsapp_number' => '082198765420',
                'learning_category' => 'gim_edukasi',
                'profile_photo_path' => 'profile-photos/sample-participant.png',
                'media_link' => 'https://itch.io/kalkulus-runner-super-derivative',
                'is_curated_top10' => true,
                'curated_at' => now(),
            ],
        ];

        // Hapus data pendaftar lama agar bersih dan terstruktur rapi
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        Registration::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        foreach (array_merge($mpiParticipants, $gimParticipants) as $participant) {
            $participant['password'] = Hash::make(Registration::normalizeWhatsapp($participant['whatsapp_number']));
            Registration::create($participant);
        }
    }
}

