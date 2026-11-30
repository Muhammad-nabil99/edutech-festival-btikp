<?php

namespace Tests\Feature;

use App\Models\Registration;
use App\Models\RegistrationSetting;
use App\Models\RubricScore;
use App\Models\User;
use App\Services\RubricService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Pengujian Otomatis Selaras Dokumen: scenario-test.md
 * Lembar Penilaian Finalis – Rubrik Standar Bab IV
 * EduTech Festival BTIKP Dinas Pendidikan dan Kebudayaan Sulawesi Tenggara
 */
class ScenarioTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $juri1Gim;
    private User $juri2Gim;
    private User $juri3Gim;
    private User $juri1Mpi;
    private User $juri2Mpi;
    private User $juri3Mpi;

    /** @var array<int, Registration> */
    private array $mpiWorks = [];

    /** @var array<int, Registration> */
    private array $gimWorks = [];

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Akun Admin
        $this->admin = User::create([
            'name' => 'Administrator BTIKP',
            'username' => 'admin',
            'email' => 'admin@btikp.sultra.go.id',
            'role' => 'admin',
            'password' => Hash::make('adminbtikp2026!'),
        ]);

        // 2. Akun Dewan Juri Gim Edukasi
        $this->juri1Gim = User::create([
            'name' => 'Dewan Juri 1 (Gim Edukasi)',
            'username' => 'juri1_gim',
            'email' => 'juri1.gim@edutech.btikp.id',
            'role' => 'judge',
            'category' => 'gim_edukasi',
            'judge_role' => 1,
            'password' => Hash::make('password123'),
        ]);

        $this->juri2Gim = User::create([
            'name' => 'Dewan Juri 2 (Gim Edukasi)',
            'username' => 'juri2_gim',
            'email' => 'juri2.gim@edutech.btikp.id',
            'role' => 'judge',
            'category' => 'gim_edukasi',
            'judge_role' => 2,
            'password' => Hash::make('password123'),
        ]);

        $this->juri3Gim = User::create([
            'name' => 'Dewan Juri 3 (Gim Edukasi)',
            'username' => 'juri3_gim',
            'email' => 'juri3.gim@edutech.btikp.id',
            'role' => 'judge',
            'category' => 'gim_edukasi',
            'judge_role' => 3,
            'password' => Hash::make('password123'),
        ]);

        // 3. Akun Dewan Juri Media Pembelajaran Interaktif (MPI)
        $this->juri1Mpi = User::create([
            'name' => 'Dewan Juri 1 (MPI)',
            'username' => 'juri1_mpi',
            'email' => 'juri1.mpi@edutech.btikp.id',
            'role' => 'judge',
            'category' => 'media_pembelajaran_interaktif',
            'judge_role' => 1,
            'password' => Hash::make('password123'),
        ]);

        $this->juri2Mpi = User::create([
            'name' => 'Dewan Juri 2 (MPI)',
            'username' => 'juri2_mpi',
            'email' => 'juri2.mpi@edutech.btikp.id',
            'role' => 'judge',
            'category' => 'media_pembelajaran_interaktif',
            'judge_role' => 2,
            'password' => Hash::make('password123'),
        ]);

        $this->juri3Mpi = User::create([
            'name' => 'Dewan Juri 3 (MPI)',
            'username' => 'juri3_mpi',
            'email' => 'juri3.mpi@edutech.btikp.id',
            'role' => 'judge',
            'category' => 'media_pembelajaran_interaktif',
            'judge_role' => 3,
            'password' => Hash::make('password123'),
        ]);

        // 4. Pengaturan Sistem Aktif
        RegistrationSetting::create([
            'id' => 1,
            'mode' => 'manual',
            'is_open' => true,
        ]);

        // 5. 10 Peserta Media Pembelajaran Interaktif (MPI)
        $mpiNames = [
            'Dr. La Ode Muhammad Rizal, S.Pd., M.Pd.',
            'Sitti Rahmawati, S.Pd., M.Pd.',
            'Ahmad Fauzi, S.Si.',
            'Nur Hikmah, S.Pd.',
            'Hendra Kurniawan, S.Kom.',
            'Wa Ode Nurlina, S.Pd.',
            'Muhammad Firman, S.Pd.Gr.',
            'Andi Tenri Bau, S.Pd.',
            'Dewi Sartika, S.Pd.',
            'Fathur Rahman, S.Pd., M.Si.',
        ];

        foreach ($mpiNames as $i => $name) {
            $num = str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT);
            $this->mpiWorks[$i + 1] = Registration::create([
                'registration_number' => "EDUTECH-2026-{$num}",
                'full_name' => $name,
                'school_name' => "SMAN " . ($i + 1) . " KENDARI",
                'regency_city' => 'Kota Kendari',
                'email' => "mpi{$num}@edutech.test",
                'whatsapp_number' => "0812345678{$num}",
                'learning_category' => 'media_pembelajaran_interaktif',
                'profile_photo_path' => 'profile-photos/sample.png',
                'media_link' => "https://canva.com/design/mpi-{$num}/view",
                'is_curated_top10' => true,
                'curated_at' => now(),
            ]);
        }

        // 6. 10 Peserta Gim Edukasi
        $gimNames = [
            'Wa Ode Sitti Aminah, S.Kom.',
            'Ilham Jaya Perkasa, S.Kom.',
            'Rahmat Hidayat, S.Pd.',
            'Dian Permatasari, S.Pd.',
            'Farhan Alamsyah, S.Kom.',
            'Wa Ode Rosmini, S.Pd.',
            'La Ode Safaruddin, S.Pd.',
            'Eka Putri Lestari, S.Pd.',
            'Agung Prasetyo, S.Kom.',
            'Sri Wahyuni, S.Pd.',
        ];

        foreach ($gimNames as $i => $name) {
            $idx = $i + 11;
            $num = str_pad((string) $idx, 4, '0', STR_PAD_LEFT);
            $this->gimWorks[$idx] = Registration::create([
                'registration_number' => "EDUTECH-2026-{$num}",
                'full_name' => $name,
                'school_name' => "SMKN " . ($i + 1) . " BAUBAU",
                'regency_city' => 'Kota Baubau',
                'email' => "gim{$num}@edutech.test",
                'whatsapp_number' => "0821987654{$num}",
                'learning_category' => 'gim_edukasi',
                'profile_photo_path' => 'profile-photos/sample.png',
                'media_link' => "https://itch.io/game-{$num}",
                'is_curated_top10' => true,
                'curated_at' => now(),
            ]);
        }
    }

    /**
     * TC-AUTH-01: Login juri dengan kredensial username valid.
     */
    public function test_tc_auth_01_login_juri_dengan_username_valid(): void
    {
        $response = $this->post(route('admin.login.post'), [
            'login' => 'juri1_gim',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('judge.dashboard'));
        $this->assertAuthenticatedAs($this->juri1Gim);

        $dash = $this->actingAs($this->juri1Gim)->get(route('judge.dashboard'));
        $dash->assertStatus(200);
        $dash->assertSee('Kategori Tugas: Gim Edukasi');
        $dash->assertSee('Dewan Juri 1 (Gim Edukasi)');
    }

    /**
     * TC-AUTH-02: Login juri menggunakan email.
     */
    public function test_tc_auth_02_login_juri_menggunakan_email(): void
    {
        $response = $this->post(route('admin.login.post'), [
            'login' => 'juri1.mpi@edutech.btikp.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('judge.dashboard'));
        $this->assertAuthenticatedAs($this->juri1Mpi);

        $dash = $this->actingAs($this->juri1Mpi)->get(route('judge.dashboard'));
        $dash->assertStatus(200);
        $dash->assertSee('Kategori Tugas: Media Pembelajaran Interaktif (MPI)');
    }

    /**
     * TC-AUTH-03: Login dengan kata sandi salah.
     */
    public function test_tc_auth_03_login_dengan_kredensial_salah(): void
    {
        $response = $this->post(route('admin.login.post'), [
            'login' => 'juri1_gim',
            'password' => 'wrongpass!',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    /**
     * TC-AUTH-04: Akses halaman juri tanpa login (Guest) dialihkan ke halaman login.
     */
    public function test_tc_auth_04_proteksi_halaman_juri_tanpa_autentikasi(): void
    {
        $response = $this->get(route('judge.dashboard'));
        $response->assertRedirect(route('admin.login'));
    }

    /**
     * TC-AUTH-05: Isolasi kategori karya dewan juri (Juri Gim hanya melihat karya Gim).
     */
    public function test_tc_auth_05_isolasi_kategori_karya_dewan_juri(): void
    {
        // Juri Gim
        $resGim = $this->actingAs($this->juri1Gim)->get(route('judge.dashboard', ['tab' => 'finalists']));
        $resGim->assertStatus(200);
        $resGim->assertSee('Wa Ode Sitti Aminah, S.Kom.'); // Peserta Gim
        $resGim->assertDontSee('Dr. La Ode Muhammad Rizal'); // Peserta MPI tidak boleh terlihat

        // Juri MPI
        $resMpi = $this->actingAs($this->juri1Mpi)->get(route('judge.dashboard', ['tab' => 'finalists']));
        $resMpi->assertStatus(200);
        $resMpi->assertSee('Dr. La Ode Muhammad Rizal'); // Peserta MPI
        $resMpi->assertDontSee('Wa Ode Sitti Aminah, S.Kom.'); // Peserta Gim tidak boleh terlihat
    }

    /**
     * TC-AUTH-06: Percobaan manipulasi lintas kategori di server menghasilkan 403 Forbidden.
     */
    public function test_tc_auth_06_percobaan_lintas_kategori_di_server_menghasilkan_403(): void
    {
        $mpiWork = $this->mpiWorks[1];
        $gimWork = $this->gimWorks[11];

        // Juri Gim mencoba menilai karya MPI
        $this->actingAs($this->juri1Gim)
            ->postJson(route('judge.works.score', $mpiWork), ['subindicators' => [5, 5, 5, 5, 5]])
            ->assertStatus(403);

        // Juri MPI mencoba menilai karya Gim
        $this->actingAs($this->juri1Mpi)
            ->postJson(route('judge.works.score', $gimWork), ['subindicators' => [5, 5, 5, 5, 5]])
            ->assertStatus(403);

        // Juri Gim mencoba mereset nilai karya MPI
        $this->actingAs($this->juri1Gim)
            ->deleteJson(route('judge.works.score.reset', $mpiWork))
            ->assertStatus(403);
    }

    /**
     * TC-INPUT-01 & TC-INPUT-02: Pembatasan jumlah subindikator sesuai peran juri (5, 4, dan 3 subindikator).
     */
    public function test_tc_input_01_dan_02_pembatasan_subindikator_sesuai_peran_juri(): void
    {
        $this->assertCount(5, RubricService::getRoleConfig(1)['subindicators']); // J1: 5 subindikator
        $this->assertCount(4, RubricService::getRoleConfig(2)['subindicators']); // J2: 4 subindikator
        $this->assertCount(3, RubricService::getRoleConfig(3)['subindicators']); // J3: 3 subindikator

        // Bobot masing-masing peran
        $this->assertEquals(55, RubricService::getRoleConfig(1)['weight']);
        $this->assertEquals(30, RubricService::getRoleConfig(2)['weight']);
        $this->assertEquals(15, RubricService::getRoleConfig(3)['weight']);
    }

    /**
     * TC-INPUT-04: Upaya submit sebelum seluruh subindikator terisi ditolak server (422).
     */
    public function test_tc_input_04_upaya_submit_sebelum_seluruh_subindikator_terisi_ditolak(): void
    {
        $gimWork = $this->gimWorks[11];

        // Juri 1 hanya mengisi 3 dari 5 subindikator
        $response = $this->actingAs($this->juri1Gim)->postJson(route('judge.works.score', $gimWork), [
            'subindicators' => [5, 4, 5],
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['subindicators.4', 'subindicators.5']);
    }

    /**
     * TC-INPUT-05: Penolakan nilai di luar rentang 1 sampai 5 di sisi server (422).
     */
    public function test_tc_input_05_penolakan_nilai_di_luar_rentang_1_sampai_5_di_backend(): void
    {
        $gimWork = $this->gimWorks[11];

        // Nilai 0 ditolak
        $resZero = $this->actingAs($this->juri1Gim)->postJson(route('judge.works.score', $gimWork), [
            'subindicators' => [0, 4, 5, 4, 4],
        ]);
        $resZero->assertStatus(422);

        // Nilai 6 ditolak
        $resSix = $this->actingAs($this->juri1Gim)->postJson(route('judge.works.score', $gimWork), [
            'subindicators' => [6, 4, 5, 4, 4],
        ]);
        $resSix->assertStatus(422);

        // Nilai huruf / string ditolak
        $resStr = $this->actingAs($this->juri1Gim)->postJson(route('judge.works.score', $gimWork), [
            'subindicators' => ['abc', 4, 5, 4, 4],
        ]);
        $resStr->assertStatus(422);
    }

    /**
     * TC-CALC-01 s.d. TC-CALC-04: Akurasi perhitungan bobot & nilai akhir (Contoh Standar Bab IV: 86.90).
     */
    public function test_tc_calc_01_sampai_04_akurasi_perhitungan_bobot_dan_nilai_akhir_86_90(): void
    {
        $gimWork = $this->gimWorks[13]; // Rahmat Hidayat

        // 1. Juri 1: skor 5, 4, 5, 4, 4 (Total: 22/25 * 55 = 48.40)
        $resJ1 = $this->actingAs($this->juri1Gim)->postJson(route('judge.works.score', $gimWork), [
            'subindicators' => [5, 4, 5, 4, 4],
        ]);
        $resJ1->assertStatus(200);
        $this->assertEquals(48.4, $resJ1->json('recap.judges.1.weighted_score'));
        $this->assertFalse($resJ1->json('recap.is_complete'));
        $this->assertEquals('Nilai Sementara', $resJ1->json('recap.status_label'));

        // 2. Juri 2: skor 5, 4, 4, 4 (Total: 17/20 * 30 = 25.50)
        $resJ2 = $this->actingAs($this->juri2Gim)->postJson(route('judge.works.score', $gimWork), [
            'subindicators' => [5, 4, 4, 4],
        ]);
        $resJ2->assertStatus(200);
        $this->assertEquals(25.5, $resJ2->json('recap.judges.2.weighted_score'));
        $this->assertFalse($resJ2->json('recap.is_complete'));

        // 3. Juri 3: skor 5, 4, 4 (Total: 13/15 * 15 = 13.00)
        $resJ3 = $this->actingAs($this->juri3Gim)->postJson(route('judge.works.score', $gimWork), [
            'subindicators' => [5, 4, 4],
        ]);
        $resJ3->assertStatus(200);
        $this->assertEquals(13.0, $resJ3->json('recap.judges.3.weighted_score'));

        // 4. Verifikasi Nilai Akhir Lengkap = 86.90
        $this->assertTrue($resJ3->json('recap.is_complete'));
        $this->assertEquals('Nilai Akhir', $resJ3->json('recap.status_label'));
        $this->assertEquals(86.9, $resJ3->json('recap.final_score'));
        $this->assertEquals('86.90', $resJ3->json('recap.display_score'));
    }

    /**
     * TC-RESET-01: Reset mandiri juri tidak menghapus nilai juri lain.
     */
    public function test_tc_reset_01_reset_mandiri_tidak_menghapus_nilai_juri_lain(): void
    {
        $gimWork = $this->gimWorks[11];

        // Juri 1 dan Juri 2 menilai
        $this->actingAs($this->juri1Gim)->postJson(route('judge.works.score', $gimWork), ['subindicators' => [5, 5, 5, 5, 5]]);
        $this->actingAs($this->juri2Gim)->postJson(route('judge.works.score', $gimWork), ['subindicators' => [5, 5, 5, 5]]);

        $this->assertDatabaseHas('rubric_scores', ['registration_id' => $gimWork->id, 'jury_role' => 1]);
        $this->assertDatabaseHas('rubric_scores', ['registration_id' => $gimWork->id, 'jury_role' => 2]);

        // Juri 2 mereset nilainya sendiri
        $resetRes = $this->actingAs($this->juri2Gim)->deleteJson(route('judge.works.score.reset', $gimWork));
        $resetRes->assertStatus(200);

        // Nilai Juri 2 terhapus, nilai Juri 1 tetap utuh
        $this->assertDatabaseMissing('rubric_scores', ['registration_id' => $gimWork->id, 'jury_role' => 2]);
        $this->assertDatabaseHas('rubric_scores', ['registration_id' => $gimWork->id, 'jury_role' => 1]);

        // Rekapitulasi kembali ke Nilai Sementara
        $this->assertFalse($resetRes->json('recap.is_complete'));
        $this->assertEquals('Nilai Sementara', $resetRes->json('recap.status_label'));
    }

    /**
     * TC-RESET-02: Admin dapat mereset nilai juri tertentu dari panel admin.
     */
    public function test_tc_reset_02_admin_mereset_nilai_juri_tertentu(): void
    {
        $mpiWork = $this->mpiWorks[1];

        $this->actingAs($this->juri1Mpi)->postJson(route('judge.works.score', $mpiWork), ['subindicators' => [5, 5, 5, 5, 5]]);
        $this->assertDatabaseHas('rubric_scores', ['registration_id' => $mpiWork->id, 'jury_role' => 1]);

        // Admin mereset nilai juri 1
        $res = $this->actingAs($this->admin)->delete(route('admin.works.judge-score.reset', [
            'registration' => $mpiWork->id,
            'judge' => $this->juri1Mpi->id,
        ]));

        $res->assertRedirect();
        $this->assertDatabaseMissing('rubric_scores', ['registration_id' => $mpiWork->id, 'jury_role' => 1]);
    }

    /**
     * TC-REALTIME-01: Endpoint realtime score-recap menyajikan data multi-juri secara presisi.
     */
    public function test_tc_realtime_01_endpoint_rekap_realtime_multi_juri(): void
    {
        $mpiWork = $this->mpiWorks[2];

        $this->actingAs($this->juri1Mpi)->postJson(route('judge.works.score', $mpiWork), ['subindicators' => [5, 5, 5, 5, 4]]); // 24/25 * 55 = 52.80

        $res = $this->getJson(route('realtime.work.score-recap', $mpiWork));
        $res->assertStatus(200);
        $res->assertJsonPath('judges.1.is_complete', true);
        $res->assertJsonPath('judges.1.weighted_score', 52.8);
        $res->assertJsonPath('judges.2.is_complete', false);
        $res->assertJsonPath('is_complete', false);
    }

    /**
     * TC-RANK-01 & TC-RANK-02: Pemisahan pemeringkatan antar kategori & karya belum lengkap tidak masuk peringkat final.
     */
    public function test_tc_rank_01_dan_02_pemisahan_pemeringkatan_dan_karya_belum_lengkap(): void
    {
        $gim1 = $this->gimWorks[11];
        $gim2 = $this->gimWorks[12];
        $mpi1 = $this->mpiWorks[1];

        // Gim 1 dinilai lengkap (Skor 5 semua = 100)
        $this->actingAs($this->juri1Gim)->postJson(route('judge.works.score', $gim1), ['subindicators' => [5, 5, 5, 5, 5]]);
        $this->actingAs($this->juri2Gim)->postJson(route('judge.works.score', $gim1), ['subindicators' => [5, 5, 5, 5]]);
        $this->actingAs($this->juri3Gim)->postJson(route('judge.works.score', $gim1), ['subindicators' => [5, 5, 5]]);

        // Gim 2 baru dinilai juri 1 saja (belum lengkap)
        $this->actingAs($this->juri1Gim)->postJson(route('judge.works.score', $gim2), ['subindicators' => [4, 4, 4, 4, 4]]);

        // MPI 1 dinilai lengkap (Skor 5 semua = 100)
        $this->actingAs($this->juri1Mpi)->postJson(route('judge.works.score', $mpi1), ['subindicators' => [5, 5, 5, 5, 5]]);
        $this->actingAs($this->juri2Mpi)->postJson(route('judge.works.score', $mpi1), ['subindicators' => [5, 5, 5, 5]]);
        $this->actingAs($this->juri3Mpi)->postJson(route('judge.works.score', $mpi1), ['subindicators' => [5, 5, 5]]);

        // Evaluasi peringkat Gim
        $gimRanked = RubricService::getRankedWorks('gim_edukasi');
        $this->assertEquals(1, $gimRanked[0]->category_rank); // Gim 1 dapat Rank #1
        $this->assertEquals($gim1->id, $gimRanked[0]->id);

        $gim2Entry = collect($gimRanked)->firstWhere('id', $gim2->id);
        $this->assertNull($gim2Entry->category_rank); // Gim 2 belum lengkap -> rank null

        // Evaluasi peringkat MPI
        $mpiRanked = RubricService::getRankedWorks('media_pembelajaran_interaktif');
        $this->assertEquals(1, $mpiRanked[0]->category_rank); // MPI 1 dapat Rank #1 (terpisah dari Gim 1)
        $this->assertEquals($mpi1->id, $mpiRanked[0]->id);
    }

    /**
     * SIMULASI LENGKAP BAGIAN 4: Top 10 Gim Edukasi & Top 10 MPI sesuai data uji skenario.
     */
    public function test_full_simulation_20_peserta_top10_ranking_gim_dan_mpi(): void
    {
        // 1. Simulasi Penilaian Gim Edukasi (EDUTECH-2026-0011 s.d. 0020)
        // Skor J1 (5 item), J2 (4 item), J3 (3 item)
        $gimScores = [
            11 => ['j1' => [5, 5, 5, 5, 5], 'j2' => [5, 5, 5, 5], 'j3' => [5, 5, 4]], // J1:25 (55), J2:20 (30), J3:14 (14) = 99.00 (#1)
            12 => ['j1' => [5, 5, 5, 5, 4], 'j2' => [5, 5, 5, 4], 'j3' => [5, 5, 5]], // J1:24 (52.8), J2:19 (28.5), J3:15 (15) = 96.30 (#2)
            15 => ['j1' => [5, 5, 5, 4, 4], 'j2' => [5, 5, 4, 4], 'j3' => [5, 5, 4]], // J1:23 (50.6), J2:18 (27.0), J3:14 (14) = 91.60 (#3)
            13 => ['j1' => [5, 4, 5, 4, 4], 'j2' => [5, 4, 4, 4], 'j3' => [5, 4, 4]], // J1:22 (48.4), J2:17 (25.5), J3:13 (13) = 86.90 (#4)
            17 => ['j1' => [5, 4, 4, 4, 4], 'j2' => [5, 4, 4, 4], 'j3' => [5, 4, 4]], // J1:21 (46.2), J2:17 (25.5), J3:13 (13) = 84.70 (#5)
            14 => ['j1' => [4, 4, 4, 4, 4], 'j2' => [4, 4, 4, 4], 'j3' => [4, 4, 4]], // J1:20 (44.0), J2:16 (24.0), J3:12 (12) = 80.00 (#6)
            19 => ['j1' => [4, 4, 4, 4, 3], 'j2' => [4, 4, 4, 3], 'j3' => [4, 4, 4]], // J1:19 (41.8), J2:15 (22.5), J3:12 (12) = 76.30 (#7)
            16 => ['j1' => [4, 4, 4, 3, 3], 'j2' => [4, 4, 3, 3], 'j3' => [4, 4, 3]], // J1:18 (39.6), J2:14 (21.0), J3:11 (11) = 71.60 (#8)
            18 => ['j1' => [4, 4, 3, 3, 3], 'j2' => [4, 3, 3, 3], 'j3' => [4, 3, 3]], // J1:17 (37.4), J2:13 (19.5), J3:10 (10) = 66.90 (#9)
            20 => ['j1' => [4, 3, 3, 3, 3], 'j2' => [3, 3, 3, 3], 'j3' => [4, 3, 3]], // J1:16 (35.2), J2:12 (18.0), J3:10 (10) = 63.20 (#10)
        ];

        foreach ($gimScores as $workId => $judgeInputs) {
            $work = $this->gimWorks[$workId];
            $this->actingAs($this->juri1Gim)->postJson(route('judge.works.score', $work), ['subindicators' => $judgeInputs['j1']]);
            $this->actingAs($this->juri2Gim)->postJson(route('judge.works.score', $work), ['subindicators' => $judgeInputs['j2']]);
            $this->actingAs($this->juri3Gim)->postJson(route('judge.works.score', $work), ['subindicators' => $judgeInputs['j3']]);
        }

        $gimRanked = RubricService::getRankedWorks('gim_edukasi');
        $this->assertCount(10, $gimRanked);

        // Verifikasi Peringkat #1 Gim adalah EDUTECH-2026-0011 (Wa Ode Sitti Aminah) dengan skor 99.00
        $this->assertEquals($this->gimWorks[11]->id, $gimRanked[0]->id);
        $this->assertEquals(1, $gimRanked[0]->category_rank);
        $this->assertEquals(99.00, $gimRanked[0]->calculated_score);

        // Verifikasi Peringkat #4 Gim adalah EDUTECH-2026-0013 dengan skor 86.90
        $this->assertEquals($this->gimWorks[13]->id, $gimRanked[3]->id);
        $this->assertEquals(4, $gimRanked[3]->category_rank);
        $this->assertEquals(86.90, $gimRanked[3]->calculated_score);

        // Verifikasi Peringkat #10 Gim adalah EDUTECH-2026-0020 dengan skor 63.20
        $this->assertEquals($this->gimWorks[20]->id, $gimRanked[9]->id);
        $this->assertEquals(10, $gimRanked[9]->category_rank);
        $this->assertEquals(63.20, $gimRanked[9]->calculated_score);

        // 2. Simulasi Penilaian MPI (EDUTECH-2026-0001 s.d. 0010)
        $mpiScores = [
            1  => ['j1' => [5, 5, 5, 5, 5], 'j2' => [5, 5, 5, 4], 'j3' => [5, 5, 5]], // J1:25 (55), J2:19 (28.5), J3:15 (15) = 98.50 (#1)
            2  => ['j1' => [5, 5, 5, 5, 4], 'j2' => [5, 5, 5, 4], 'j3' => [5, 5, 4]], // J1:24 (52.8), J2:19 (28.5), J3:14 (14) = 95.30 (#2)
            5  => ['j1' => [5, 5, 5, 4, 4], 'j2' => [5, 5, 4, 4], 'j3' => [5, 5, 4]], // J1:23 (50.6), J2:18 (27.0), J3:14 (14) = 91.60 (#3)
            3  => ['j1' => [5, 4, 5, 4, 4], 'j2' => [5, 5, 4, 4], 'j3' => [5, 4, 4]], // J1:22 (48.4), J2:18 (27.0), J3:13 (13) = 88.40 (#4)
            4  => ['j1' => [5, 4, 4, 4, 4], 'j2' => [5, 4, 4, 4], 'j3' => [5, 4, 4]], // J1:21 (46.2), J2:17 (25.5), J3:13 (13) = 84.70 (#5)
            7  => ['j1' => [4, 4, 4, 4, 4], 'j2' => [4, 4, 4, 4], 'j3' => [4, 4, 4]], // J1:20 (44.0), J2:16 (24.0), J3:12 (12) = 80.00 (#6)
            6  => ['j1' => [4, 4, 4, 4, 3], 'j2' => [4, 4, 4, 3], 'j3' => [4, 4, 4]], // J1:19 (41.8), J2:15 (22.5), J3:12 (12) = 76.30 (#7)
            8  => ['j1' => [4, 4, 4, 3, 3], 'j2' => [4, 4, 4, 3], 'j3' => [4, 4, 3]], // J1:18 (39.6), J2:15 (22.5), J3:11 (11) = 73.10 (#8)
            9  => ['j1' => [4, 4, 3, 3, 3], 'j2' => [4, 4, 3, 3], 'j3' => [4, 4, 3]], // J1:17 (37.4), J2:14 (21.0), J3:11 (11) = 69.40 (#9)
            10 => ['j1' => [4, 3, 3, 3, 3], 'j2' => [4, 3, 3, 3], 'j3' => [4, 3, 3]], // J1:16 (35.2), J2:13 (19.5), J3:10 (10) = 64.70 (#10)
        ];

        foreach ($mpiScores as $workId => $judgeInputs) {
            $work = $this->mpiWorks[$workId];
            $this->actingAs($this->juri1Mpi)->postJson(route('judge.works.score', $work), ['subindicators' => $judgeInputs['j1']]);
            $this->actingAs($this->juri2Mpi)->postJson(route('judge.works.score', $work), ['subindicators' => $judgeInputs['j2']]);
            $this->actingAs($this->juri3Mpi)->postJson(route('judge.works.score', $work), ['subindicators' => $judgeInputs['j3']]);
        }

        $mpiRanked = RubricService::getRankedWorks('media_pembelajaran_interaktif');
        $this->assertCount(10, $mpiRanked);

        // Verifikasi Peringkat #1 MPI adalah EDUTECH-2026-0001 (Dr. La Ode Muhammad Rizal) dengan skor 98.50
        $this->assertEquals($this->mpiWorks[1]->id, $mpiRanked[0]->id);
        $this->assertEquals(1, $mpiRanked[0]->category_rank);
        $this->assertEquals(98.50, $mpiRanked[0]->calculated_score);

        // Verifikasi Peringkat #10 MPI adalah EDUTECH-2026-0010 dengan skor 64.70
        $this->assertEquals($this->mpiWorks[10]->id, $mpiRanked[9]->id);
        $this->assertEquals(10, $mpiRanked[9]->category_rank);
        $this->assertEquals(64.70, $mpiRanked[9]->calculated_score);
    }
}
