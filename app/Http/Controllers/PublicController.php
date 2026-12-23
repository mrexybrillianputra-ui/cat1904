<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Quiz;
use App\Models\Participant;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Mengambil percobaan terakhir peserta pada kuis tertentu.
    private function latestAttempt(Quiz $quiz)
    {
        return QuizAttempt::where('quiz_id', $quiz->id)
            ->where('participant_code', session('participant_code'))
            ->orderByDesc('id')
            ->first();
    }

    // Halaman utama peserta.
    public function index()
    {
        $activities = Activity::where('is_active', true)
            ->orderBy('name')
            ->get();

        // Peserta tidak lagi menggunakan kolom is_active.
        $participants = Participant::orderBy('name')
            ->get();

        return view('public.home', compact('activities', 'participants'));
    }

    // Daftar kuis berdasarkan kegiatan.
    public function quizzes(Activity $activity)
    {
        abort_unless($activity->is_active, 404);

        $quizzes = Quiz::where('activity_id', $activity->id)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('deadline')
                    ->orWhere('deadline', '>=', now());
            })
            ->orderBy('type')
            ->orderBy('name')
            ->get(['id', 'name', 'type']);

        return response()->json($quizzes);
    }

    // Verifikasi akses peserta.
    public function verify(Request $request)
    {
        $data = $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'participant_id' => 'required|exists:participants,id',
            'quiz_id' => 'required|exists:quizzes,id',
            'access_code' => 'required|string|max:100',
        ]);

        $activity = Activity::where('id', $data['activity_id'])
            ->where('is_active', true)
            ->where('access_code', $data['access_code'])
            ->first();

        // Peserta tidak lagi menggunakan kolom is_active.
        $participant = Participant::find($data['participant_id']);

        $quiz = Quiz::where('id', $data['quiz_id'])
            ->where('activity_id', $data['activity_id'])
            ->where('is_active', true)
            ->first();

        if (!$activity || !$participant || !$quiz) {
            return back()->withErrors([
                'access_code' => 'Data peserta, kegiatan, kuis, atau kode akses tidak sesuai.'
            ])->withInput();
        }

        if ($activity->starts_at && now()->lt($activity->starts_at)) {
            return back()->withErrors([
                'access_code' => 'Kegiatan belum dimulai.'
            ])->withInput();
        }

        if ($activity->ends_at && now()->gt($activity->ends_at)) {
            return back()->withErrors([
                'access_code' => 'Kegiatan telah berakhir.'
            ])->withInput();
        }

        if ($quiz->deadline && now()->gt($quiz->deadline)) {
            return back()->withErrors([
                'access_code' => 'Batas waktu kuis telah berakhir.'
            ])->withInput();
        }

        // Gunakan ID peserta sebagai participant_code.
        session([
            'public_activity_id' => $activity->id,
            'participant_id' => $participant->id,
            'participant_name' => $participant->name,
            'participant_code' => (string) $participant->id,
        ]);

        $lastAttempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('participant_code', (string) $participant->id)
            ->orderByDesc('id')
            ->first();

        if ($lastAttempt) {
            if ($lastAttempt->score >= $quiz->kkm) {
                return back()->withErrors([
                    'access_code' => 'Kamu sudah mencapai KKM untuk kuis ini.'
                ])->withInput();
            }

            // Jika sebelumnya belum lulus, arahkan ke hasil agar bisa remedial.
            return redirect()->route('public.result', $lastAttempt);
        }

        return redirect()->route('public.take', $quiz);
    }

    // Halaman pengerjaan kuis.
    public function take(Quiz $quiz)
    {
        abort_unless(
            (int) session('public_activity_id') === (int) $quiz->activity_id
            && session()->has('participant_id')
            && $quiz->is_active,
            403
        );

        $lastAttempt = $this->latestAttempt($quiz);

        // Peserta yang sudah lulus tidak boleh mengulang.
        abort_if(
            $lastAttempt && $lastAttempt->score >= $quiz->kkm,
            403,
            'Kamu sudah mencapai KKM.'
        );

        // Deadline hanya membatasi percobaan pertama.
        if (!$lastAttempt && $quiz->deadline && now()->gt($quiz->deadline)) {
            abort(403, 'Batas waktu kuis telah berakhir.');
        }

        return view('public.take', [
            'quiz' => $quiz->load('questions')
        ]);
    }

    // Memulai remedial.
    public function retry(Quiz $quiz)
    {
        abort_unless(
            (int) session('public_activity_id') === (int) $quiz->activity_id
            && session()->has('participant_id')
            && $quiz->is_active,
            403
        );

        $lastAttempt = $this->latestAttempt($quiz);

        // Remedial hanya boleh jika sudah pernah mencoba dan belum lulus.
        abort_unless(
            $lastAttempt && $lastAttempt->score < $quiz->kkm,
            403,
            'Remedial tidak tersedia atau kamu sudah mencapai KKM.'
        );

        // Tidak memeriksa deadline di sini: remedial tetap diperbolehkan.
        return redirect()->route('public.take', $quiz);
    }

    // Menyimpan jawaban dan menghitung nilai.
    public function submit(Request $request, Quiz $quiz)
    {
        abort_unless(
            (int) session('public_activity_id') === (int) $quiz->activity_id
            && session()->has('participant_id')
            && $quiz->is_active,
            403
        );

        $lastAttempt = $this->latestAttempt($quiz);

        // Cegah pengiriman jawaban lagi jika peserta sudah lulus.
        abort_if(
            $lastAttempt && $lastAttempt->score >= $quiz->kkm,
            403,
            'Kamu sudah mencapai KKM.'
        );

        // Deadline membatasi percobaan pertama, bukan remedial.
        if (!$lastAttempt && $quiz->deadline && now()->gt($quiz->deadline)) {
            abort(403, 'Batas waktu kuis telah berakhir.');
        }

        $validated = $request->validate([
            'answers' => 'nullable|array',
            'answers.*' => 'nullable|in:A,B,C,D',
        ]);

        $answers = $validated['answers'] ?? [];
        $questions = $quiz->questions;

        $correct = 0;

        foreach ($questions as $question) {
            if (
                isset($answers[$question->id]) &&
                strtoupper((string) $answers[$question->id]) ===
                strtoupper((string) $question->correct_option)
            ) {
                $correct++;
            }
        }

        $score = $questions->count()
            ? round(($correct / $questions->count()) * 100, 2)
            : 0;

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'participant_name' => session('participant_name'),
            'participant_code' => session('participant_code'),
            'answers' => $answers,
            'score' => $score,
            'submitted_at' => now(),
        ]);

        return redirect()->route('public.result', $attempt);
    }

    // Halaman hasil dan pembahasan.
    public function result(QuizAttempt $attempt)
    {
        abort_unless(
            session()->has('participant_id')
            && (string) $attempt->participant_code === (string) session('participant_code'),
            403
        );

        $attempt->load('quiz.questions');

        abort_unless(
            (int) session('public_activity_id') === (int) $attempt->quiz->activity_id,
            403
        );

        return view('public.result', compact('attempt'));
    }
}
