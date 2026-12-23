<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Activity;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ==========================================
    // LOGIN ADMIN
    // ==========================================

    public function login()
    {
        if (session('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('auth.admin-login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('username', $request->username)
            ->where('role', 'admin')
            ->where('is_active', true)
            ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password Admin salah.',
                ])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        session([
            'admin_id' => $user->id,
            'admin_name' => $user->name,
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Login Admin berhasil.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'admin_id',
            'admin_name',
        ]);

        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Anda berhasil logout.');
    }

    // ==========================================
    // DASHBOARD ADMIN
    // ==========================================

    public function dashboard()
{
    $activities = Activity::withCount('quizzes')
        ->latest()
        ->get();

    return view('admin.index', compact('activities'));
}

    // ==========================================
    // MANAJEMEN KEGIATAN
    // ==========================================

    public function activities()
    {
        $activities = Activity::latest()->get();

        return view('admin.activities', compact('activities'));
    }

    public function storeActivity(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'access_code' => ['required', 'string', 'max:100', 'unique:activities,access_code'],
            'description' => ['nullable', 'string'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Activity::create($data);

        return redirect()
            ->route('admin.activities')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function updateActivity(Request $request, Activity $activity)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'access_code' => [
                'required',
                'string',
                'max:100',
                'unique:activities,access_code,' . $activity->id,
            ],
            'description' => ['nullable', 'string'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $activity->update($data);

        return redirect()
            ->route('admin.activities')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function deleteActivity(Activity $activity)
    {
        if ($activity->quizzes()->exists()) {
            return back()->withErrors([
                'activity' => 'Kegiatan tidak dapat dihapus karena masih memiliki kuis.',
            ]);
        }

        $activity->delete();

        return redirect()
            ->route('admin.activities')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    // ==========================================
    // MANAJEMEN KUIS
    // ==========================================

    public function quizzes()
    {
        $quizzes = Quiz::with('activity')
            ->withCount('questions')
            ->latest()
            ->paginate(15);

        $activities = Activity::orderBy('name')->get();

        return view('admin.quizzes.index', compact(
            'quizzes',
            'activities'
        ));
    }

    public function storeQuiz(Request $request)
    {
        $data = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:100'],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'deadline' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Quiz::create($data);

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Kuis berhasil ditambahkan.');
    }

    public function updateQuiz(Request $request, Quiz $quiz)
    {
        $data = $request->validate([
            'activity_id' => ['required', 'exists:activities,id'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'max:100'],
            'kkm' => ['required', 'integer', 'min:0', 'max:100'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:600'],
            'deadline' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $quiz->update($data);

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Kuis berhasil diperbarui.');
    }

    public function deleteQuiz(Quiz $quiz)
    {
        DB::transaction(function () use ($quiz) {
            $quiz->questions()->delete();
            $quiz->delete();
        });

        return redirect()
            ->route('admin.quizzes.index')
            ->with('success', 'Kuis berhasil dihapus.');
    }
}
