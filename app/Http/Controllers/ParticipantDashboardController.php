<?php

namespace App\Http\Controllers;

use App\Models\EvaluationImage;
use App\Models\JudgeScore;
use App\Models\Registration;
use App\Models\User;
use App\Services\RubricService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ParticipantDashboardController extends Controller
{
    /**
     * Dashboard Peserta: Menampilkan informasi karya, peringkat kategori (1-10),
     * nilai resmi dari masing-masing juri & total nilai, serta komentar & gambar evaluasi.
     */
    public function index(): View
    {
        /** @var Registration $participant */
        $participant = Auth::guard('participant')->user();

        // 1. Rekapitulasi nilai resmi Bab IV (bobot 55%, 30%, 15%)
        $recap = RubricService::calculateRecap($participant);

        // 2. Hitung peringkat peserta khusus dalam kategorinya (Gim atau MPI)
        $rankedWorks = RubricService::getRankedWorks($participant->learning_category);
        $myRankWork = collect($rankedWorks)->firstWhere('id', $participant->id);
        $rank = $myRankWork?->category_rank;

        // Jika category_rank null (misal belum lengkap 3 juri), hitung peringkat sementara
        if ($rank === null && $participant->is_curated_top10) {
            $allFinalists = Registration::where('is_curated_top10', true)
                ->where('learning_category', $participant->learning_category)
                ->with(['rubricScores.user', 'judgeScores.user'])
                ->get()
                ->map(function ($w) {
                    $r = RubricService::calculateRecap($w);
                    $w->interim_calc_score = $r['is_complete'] ? $r['final_score'] : ($r['interim_score'] ?? 0.0);
                    return $w;
                })
                ->sortByDesc('interim_calc_score')
                ->values();

            $pos = $allFinalists->search(fn($w) => $w->id === $participant->id);
            $rank = ($pos !== false) ? ($pos + 1) : null;
        }

        $totalCategoryFinalists = count($rankedWorks) ?: 10;

        // 3. Ambil akun dewan juri untuk kategori peserta ini
        $judges = User::where('role', 'judge')
            ->where(function ($q) use ($participant) {
                $q->where('category', $participant->learning_category)
                    ->orWhereNull('category');
            })
            ->get();

        // 4. Ambil komentar juri khusus untuk karya ini
        $judgeNotes = JudgeScore::where('registration_id', $participant->id)
            ->select('id', 'user_id', 'notes', 'updated_at')
            ->get()
            ->keyBy('user_id');

        // 5. Ambil gambar evaluasi yang diunggah juri untuk karya ini
        $evaluationImages = EvaluationImage::with('user:id,name,judge_role')
            ->where('registration_id', $participant->id)
            ->latest('id')
            ->get();

        // 6. Susun 3 Juri secara konsisten (Juri 1, Juri 2, Juri 3) beserta skor dan komentarnya
        $juryReviews = [];
        for ($role = 1; $role <= 3; $role++) {
            $judge = $judges->first(function ($u) use ($role) {
                if ($u->judge_role === $role) {
                    return true;
                }
                return $u->judge_code === ('J' . $role);
            });

            $judgeName = $judge?->name ?? 'Dewan Juri ' . $role;
            $displayName = "Juri {$role} - {$judgeName}";

            $scoreRecord = $judge ? ($judgeNotes->get($judge->id)) : null;
            $comment = $scoreRecord?->notes ? trim($scoreRecord->notes) : null;
            $hasComment = !empty($comment);

            $imagesForJudge = $evaluationImages->filter(function ($img) use ($role, $judge) {
                if ($img->jury_role === $role) {
                    return true;
                }
                if ($judge && $img->user_id === $judge->id) {
                    return true;
                }
                return false;
            })->values();

            $roleScore = $recap['judges'][$role] ?? null;

            $juryReviews[] = [
                'role' => $role,
                'label' => "Juri {$role}",
                'judge_name' => $judgeName,
                'display_name' => $displayName,
                'has_comment' => $hasComment,
                'comment' => $comment,
                'commented_at' => $scoreRecord?->updated_at,
                'images' => $imagesForJudge,
                'role_score' => $roleScore,
                'aspect_name' => match ($role) {
                    1 => 'Pedagogis & Kualitas Teknis',
                    2 => 'Kreativitas & Desain Visual',
                    3 => 'Presentasi & Dampak',
                    default => 'Penilaian Juri',
                },
                'weight' => match ($role) {
                    1 => 55,
                    2 => 30,
                    3 => 15,
                    default => 0,
                },
            ];
        }

        return view('participant.dashboard', [
            'participant' => $participant,
            'recap' => $recap,
            'rank' => $rank,
            'totalFinalists' => $totalCategoryFinalists,
            'juryReviews' => $juryReviews,
            'allImages' => $evaluationImages,
        ]);
    }
}
