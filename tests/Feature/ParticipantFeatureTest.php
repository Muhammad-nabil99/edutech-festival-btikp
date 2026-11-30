<?php

namespace Tests\Feature;

use App\Models\EvaluationImage;
use App\Models\JudgeScore;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ParticipantFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        RateLimiter::clear('participant-login:test@edutech.id|127.0.0.1');
    }

    private function createParticipant(array $attributes = []): Registration
    {
        $rawWa = $attributes['whatsapp_number'] ?? '081234567890';
        $normalizedWa = Registration::normalizeWhatsapp($rawWa);

        return Registration::create(array_merge([
            'registration_number' => 'EDUTECH-2026-0099',
            'full_name' => 'Peserta Uji Coba',
            'school_name' => 'SMAN 1 KENDARI',
            'regency_city' => 'Kota Kendari',
            'email' => 'peserta@edutech.id',
            'whatsapp_number' => $rawWa,
            'password' => Hash::make($normalizedWa),
            'learning_category' => 'gim_edukasi',
            'profile_photo_path' => 'profile-photos/test.jpg',
            'media_link' => 'https://itch.io/test-game',
            'is_curated_top10' => true,
        ], $attributes));
    }

    private function createJudge(int $role, string $name, string $category = 'gim_edukasi'): User
    {
        return User::create([
            'name' => $name,
            'username' => 'juri' . $role . '_' . ($category === 'gim_edukasi' ? 'gim' : 'mpi'),
            'email' => "juri{$role}.{$category}@edutech.id",
            'role' => 'judge',
            'category' => $category,
            'judge_role' => $role,
            'password' => Hash::make('password123'),
        ]);
    }

    public function test_login_page_renders_dual_tabs_correctly(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
        $response->assertSee('Admin / Juri');
        $response->assertSee('Peserta');
        $response->assertSee('Email Pendaftaran');
        $response->assertSee('Nomor WhatsApp (Kata Sandi)');
    }

    public function test_participant_can_login_with_normalized_whatsapp_and_case_insensitive_email(): void
    {
        $participant = $this->createParticipant([
            'email' => 'peserta.juara@edutech.id',
            'whatsapp_number' => '081234567890',
        ]);

        // Uji berbagai variasi format penulisan nomor WhatsApp dan huruf besar pada email
        $formats = [
            '081234567890',
            '+62 812-3456-7890',
            '6281234567890',
            '0812-3456-7890',
        ];

        foreach ($formats as $waInput) {
            Auth::guard('participant')->logout();

            $response = $this->post(route('participant.login.post'), [
                'email' => 'PESERTA.JUARA@EDUTECH.ID',
                'whatsapp_number' => $waInput,
            ]);

            $response->assertRedirect(route('participant.dashboard'));
            $this->assertTrue(Auth::guard('participant')->check());
            $this->assertEquals($participant->id, Auth::guard('participant')->id());
        }
    }

    public function test_participant_login_fails_with_generic_error_message(): void
    {
        $this->createParticipant([
            'email' => 'peserta@edutech.id',
            'whatsapp_number' => '081234567890',
        ]);

        $response = $this->post(route('participant.login.post'), [
            'email' => 'peserta@edutech.id',
            'whatsapp_number' => '089999999999', // salah
        ]);

        $response->assertRedirect(route('admin.login', ['tab' => 'participant']));
        $response->assertSessionHasErrors(['participant']);
        $this->assertEquals(
            'Email atau nomor WhatsApp salah.',
            session('errors')->first('participant')
        );
        $this->assertFalse(Auth::guard('participant')->check());
    }

    public function test_participant_login_rate_limiting_after_consecutive_failures(): void
    {
        $ip = '127.0.0.1';
        $email = 'limit@edutech.id';
        $throttleKey = 'participant-login:' . $email . '|' . $ip;
        RateLimiter::clear($throttleKey);

        for ($i = 0; $i < 5; $i++) {
            $this->from(route('admin.login', ['tab' => 'participant']))
                ->post(route('participant.login.post'), [
                    'email' => $email,
                    'whatsapp_number' => '081111111111',
                ]);
        }

        // Percobaan ke-6 harus ditahan rate limiter
        $response = $this->from(route('admin.login', ['tab' => 'participant']))
            ->post(route('participant.login.post'), [
                'email' => $email,
                'whatsapp_number' => '081111111111',
            ]);

        $response->assertRedirect(route('admin.login', ['tab' => 'participant']));
        $response->assertSessionHasErrors(['participant']);
        $this->assertStringContainsString('Terlalu banyak percobaan', session('errors')->first('participant'));
    }

    public function test_participant_cannot_access_admin_or_judge_routes(): void
    {
        $participant = $this->createParticipant();

        // Acting as participant guard
        $responseAdmin = $this->actingAs($participant, 'participant')->get(route('admin.dashboard'));
        $responseAdmin->assertRedirect(route('admin.login'));

        $responseJudge = $this->actingAs($participant, 'participant')->get(route('judge.dashboard'));
        $responseJudge->assertRedirect(route('admin.login'));
    }

    public function test_participant_dashboard_displays_all_three_judges_and_comments_without_scores(): void
    {
        $participant = $this->createParticipant(['learning_category' => 'gim_edukasi']);

        $j1 = $this->createJudge(1, 'Budi Santoso', 'gim_edukasi');
        $j2 = $this->createJudge(2, 'Siti Rahma', 'gim_edukasi');
        $j3 = $this->createJudge(3, 'Ahmad Dahlan', 'gim_edukasi');

        // Juri 1 memberi komentar dan skor
        JudgeScore::create([
            'user_id' => $j1->id,
            'registration_id' => $participant->id,
            'pedagogical_score' => 95.0,
            'creativity_score' => 0.0,
            'technical_score' => 90.0,
            'presentation_score' => 0.0,
            'total_score' => 93.5,
            'notes' => 'Karya edukatif sangat menarik dan mudah dimainkan siswa.',
        ]);

        // Juri 2 dan 3 belum memberi komentar
        $response = $this->actingAs($participant, 'participant')->get(route('participant.dashboard'));

        $response->assertStatus(200);

        // Format Juri 1 - Nama Juri
        $response->assertSee('Juri 1 - Budi Santoso');
        $response->assertSee('Karya edukatif sangat menarik dan mudah dimainkan siswa.');

        // Juri 2 & 3 tetap muncul dengan status "Belum ada komentar"
        $response->assertSee('Juri 2 - Siti Rahma');
        $response->assertSee('Juri 3 - Ahmad Dahlan');
        $response->assertSee('Belum ada komentar');

        // KEAMANAN KRUSIAL: Nilai skor TIDAK BOLEH tampil di dashboard peserta
        $response->assertDontSee('95.0');
        $response->assertDontSee('93.50');
        $response->assertDontSee('pedagogical_score');
        $response->assertDontSee('total_score');
        $response->assertDontSee('Rubrik Standar Bab IV');
    }

    public function test_admin_updating_judge_name_reflects_in_participant_dashboard(): void
    {
        $participant = $this->createParticipant(['learning_category' => 'gim_edukasi']);
        $j1 = $this->createJudge(1, 'Budi Santoso', 'gim_edukasi');

        // Tampilan awal
        $response = $this->actingAs($participant, 'participant')->get(route('participant.dashboard'));
        $response->assertSee('Juri 1 - Budi Santoso');

        // Admin mengubah nama juri
        $j1->update(['name' => 'Dr. Budi Santoso, M.Kom']);

        // Tampilan baru langsung mencerminkan nama terbaru
        $response2 = $this->actingAs($participant, 'participant')->get(route('participant.dashboard'));
        $response2->assertSee('Juri 1 - Dr. Budi Santoso, M.Kom');
    }

    public function test_judge_can_upload_and_preview_image_for_participant(): void
    {
        Storage::fake('public');
        $participant = $this->createParticipant(['learning_category' => 'gim_edukasi']);
        $judge = $this->createJudge(1, 'Budi Santoso', 'gim_edukasi');

        $file = UploadedFile::fake()->image('evaluasi-game.png', 800, 600)->size(1500); // 1.5MB (valid)

        $response = $this->actingAs($judge, 'web')
            ->postJson(route('judge.works.images.upload', $participant), [
                'image' => $file,
                'caption' => 'Tangkapan layar level interaktif 2',
            ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'message' => 'Gambar evaluasi berhasil diunggah!',
        ]);

        $this->assertDatabaseHas('evaluation_images', [
            'registration_id' => $participant->id,
            'user_id' => $judge->id,
            'jury_role' => 1,
            'caption' => 'Tangkapan layar level interaktif 2',
        ]);
    }

    public function test_judge_image_upload_validation_rejects_oversized_file(): void
    {
        Storage::fake('public');
        $participant = $this->createParticipant(['learning_category' => 'gim_edukasi']);
        $judge = $this->createJudge(1, 'Budi Santoso', 'gim_edukasi');

        $oversizedFile = UploadedFile::fake()->image('big-game.png', 2000, 2000)->size(3000); // 3MB (> 2MB)

        $response = $this->actingAs($judge, 'web')
            ->postJson(route('judge.works.images.upload', $participant), [
                'image' => $oversizedFile,
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['image']);
    }

    public function test_judge_can_replace_own_uploaded_image(): void
    {
        Storage::fake('public');
        $participant = $this->createParticipant(['learning_category' => 'gim_edukasi']);
        $judge = $this->createJudge(1, 'Budi Santoso', 'gim_edukasi');

        $firstFile = UploadedFile::fake()->image('first.jpg', 600, 400)->size(500);
        $path1 = $firstFile->store('evaluations', 'public');

        $image = EvaluationImage::create([
            'registration_id' => $participant->id,
            'user_id' => $judge->id,
            'jury_role' => 1,
            'image_path' => $path1,
            'caption' => 'Versi 1',
        ]);

        $newFile = UploadedFile::fake()->image('updated.png', 600, 400)->size(600);

        $response = $this->actingAs($judge, 'web')
            ->postJson(route('judge.works.images.upload', $participant), [
                'image_id' => $image->id,
                'image' => $newFile,
                'caption' => 'Versi 2 Diperbarui',
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('evaluation_images', [
            'id' => $image->id,
            'caption' => 'Versi 2 Diperbarui',
        ]);
    }

    public function test_judge_cannot_edit_or_delete_other_judges_image(): void
    {
        Storage::fake('public');
        $participant = $this->createParticipant(['learning_category' => 'gim_edukasi']);
        $judge1 = $this->createJudge(1, 'Budi Santoso', 'gim_edukasi');
        $judge2 = $this->createJudge(2, 'Siti Rahma', 'gim_edukasi');

        $image = EvaluationImage::create([
            'registration_id' => $participant->id,
            'user_id' => $judge1->id,
            'jury_role' => 1,
            'image_path' => 'evaluations/juri1.png',
            'caption' => 'Milik Juri 1',
        ]);

        // Juri 2 mencoba menghapus gambar milik Juri 1 -> 403 Forbidden
        $responseDelete = $this->actingAs($judge2, 'web')
            ->deleteJson(route('judge.works.images.delete', ['registration' => $participant, 'image' => $image]));

        $responseDelete->assertStatus(403);
        $this->assertDatabaseHas('evaluation_images', ['id' => $image->id]);

        // Juri 2 mencoba mengubah gambar milik Juri 1 -> 403 Forbidden
        $newFile = UploadedFile::fake()->image('hacked.png', 500, 500)->size(500);
        $responseEdit = $this->actingAs($judge2, 'web')
            ->postJson(route('judge.works.images.upload', $participant), [
                'image_id' => $image->id,
                'image' => $newFile,
            ]);

        $responseEdit->assertStatus(403);
    }

    public function test_participant_dashboard_shows_evaluation_image_with_judge_label_and_name(): void
    {
        Storage::fake('public');
        $participant = $this->createParticipant(['learning_category' => 'gim_edukasi']);
        $judge = $this->createJudge(2, 'Siti Rahma', 'gim_edukasi');

        EvaluationImage::create([
            'registration_id' => $participant->id,
            'user_id' => $judge->id,
            'jury_role' => 2,
            'image_path' => 'evaluations/bukti-ui.webp',
            'caption' => 'Bukti pengujian antarmuka pengguna',
        ]);

        $response = $this->actingAs($participant, 'participant')->get(route('participant.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Juri 2 - Siti Rahma');
        $response->assertSee('Bukti pengujian antarmuka pengguna');
    }

    public function test_participant_can_logout_successfully(): void
    {
        $participant = $this->createParticipant();

        $response = $this->actingAs($participant, 'participant')
            ->post(route('participant.logout'));

        $response->assertRedirect(route('admin.login', ['tab' => 'participant']));
        $this->assertFalse(Auth::guard('participant')->check());
    }
}
