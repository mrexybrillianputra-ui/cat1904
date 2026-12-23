<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    private function scoped(Quiz $quiz)
    {
        abort_unless(
            $quiz->activity_id == session('control_activity_id'),
            403
        );

        return $quiz;
    }

    public function create()
    {
        return view('control.quiz-create');
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'name' => 'required|string|max:160',
            'type' => 'required|string|max:80',
            'deadline' => 'nullable|date',
            'kkm' => 'required|integer|min:0|max:100',
            'duration_minutes' => 'required|integer|min:1|max:300',
            'is_active' => 'nullable|boolean'
        ]);

        $d['activity_id'] = session('control_activity_id');
        $d['is_active'] = $request->boolean('is_active');

        Quiz::create($d);

        return redirect()->route('control.dashboard')
            ->with('success', 'Kuis dibuat.');
    }

    public function questions(Quiz $quiz)
    {
        $this->scoped($quiz);

        return view('control.questions', [
            'quiz' => $quiz->load('questions')
        ]);
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $this->scoped($quiz);

        $d = $request->validate([
            'question_text' => 'required|string',
            'option_a' => 'required|string|max:500',
            'option_b' => 'required|string|max:500',
            'option_c' => 'required|string|max:500',
            'option_d' => 'required|string|max:500',
            'correct_option' => 'required|in:A,B,C,D',
            'explanation' => 'nullable|string'
        ]);

        $d['quiz_id'] = $quiz->id;

        Question::create($d);

        return back()->with('success', 'Soal ditambahkan.');
    }

    public function deleteQuestion(Question $question)
    {
        $this->scoped($question->quiz);

        $question->delete();

        return back()->with('success', 'Soal dihapus.');
    }

    public function edit(Quiz $quiz)
    {
        $this->scoped($quiz);

        return view('control.quiz-edit', [
            'quiz' => $quiz
        ]);
    }

    public function update(Request $request, Quiz $quiz)
    {
        $this->scoped($quiz);

        $d = $request->validate([
            'name' => 'required|string|max:160',
            'type' => 'required|string|max:80',
            'deadline' => 'nullable|date',
            'kkm' => 'required|integer|min:0|max:100',
            'duration_minutes' => 'required|integer|min:1|max:300',
            'is_active' => 'nullable|boolean'
        ]);

        $d['is_active'] = $request->boolean('is_active');

        $quiz->update($d);

        return redirect()->route('control.dashboard')
            ->with('success', 'Kuis berhasil diperbarui.');
    }
}
