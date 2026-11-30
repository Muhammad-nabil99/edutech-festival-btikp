<?php

namespace App\Http\Controllers;

use App\Models\EvaluationImage;
use App\Models\JudgeScore;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ParticipantDashboardController extends Controller
{
    /**
     * Dashboard Peserta: Menampilkan informasi karya, komentar 3 Dewan Juri,
     * dan gambar evaluasi dari juri TANPA mengekspos skor/nilai sama sekali.
     */
    public function index(): View
    {
        /** @var Registration $participant */
        $participant = Auth::guard('participant')->user();

        // Ambil akun dewan juri untuk kategori peserta ini (Gim atau MPI)
        $judges = User::where('role', 'judge')
            ->where(function ($q) use ($participant) {
                $q->where('category', $participant->learning_category)
                    ->orWhereNull('category');
            })
            ->get();

        // Ambil komentar juri khusus untuk karya ini
        // PENTING: Hanya select kolom identitas & notes, TIDAK PERNAH select kolom skor/nilai
        $judgeNotes = JudgeScore::where('registration_id', $participant->id)
            ->select('id', 'user_id', 'notes', 'updated_at')
            ->get()
            ->keyBy('user_id');

        // Ambil gambar evaluasi yang diunggah juri untuk karya ini
        $evaluationImages = EvaluationImage::with('user:id,name,judge_role')
            ->where('registration_id', $participant->id)
            ->latest('id')
            ->get();

        // Susun 3 Juri secara konsisten (Juri 1, Juri 2, Juri 3)
        $juryReviews = [];
        for ($role = 1; $role <= 3; $role++) {
            // Temukan juri yang memegang role ini
            $judge = $judges->first(function ($u) use ($role) {
                if ($u->judge_role === $role) {
                    return true;
                }
                return $u->judge_code === ('J' . $role);
            });

            // Tentukan label dan nama
            $judgeName = $judge?->name ?? 'Dewan Juri ' . $role;
            $displayName = "Juri {$role} - {$judgeName}";

            // Cari catatan/komentar
            $scoreRecord = $judge ? ($judgeNotes->get($judge->id)) : null;
            $comment = $scoreRecord?->notes ? trim($scoreRecord->notes) : null;
            $hasComment = !empty($comment);

            // Filter gambar milik juri ini
            $imagesForJudge = $evaluationImages->filter(function ($img) use ($role, $judge) {
                if ($img->jury_role === $role) {
                    return true;
                }
                if ($judge && $img->user_id === $judge->id) {
                    return true;
                }
                return false;
            })->values();

            $juryReviews[] = [
                'role' => $role,
                'label' => "Juri {$role}",
                'judge_name' => $judgeName,
                'display_name' => $displayName,
                'has_comment' => $hasComment,
                'comment' => $comment,
                'commented_at' => $scoreRecord?->updated_at,
                'images' => $imagesForJudge,
            ];
        }

        return view('participant.dashboard', [
            'participant' => $participant,
            'juryReviews' => $juryReviews,
            'allImages' => $evaluationImages,
        ]);
    }
}
