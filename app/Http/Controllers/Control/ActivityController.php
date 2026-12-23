<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::latest()->paginate(10);

        return view('control.activities.index', compact('activities'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'access_code' => 'required|string|max:100|unique:activities,access_code',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        Activity::create($data);

        return back()->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function update(Request $request, Activity $activity)
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:1000',
            'access_code' => 'required|string|max:100|unique:activities,access_code,' . $activity->id,
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after_or_equal:starts_at',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $activity->update($data);

        return back()->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Activity $activity)
    {
        if ($activity->quizzes()->exists()) {
            return back()->withErrors([
                'activity' => 'Kegiatan tidak dapat dihapus karena masih memiliki kuis.'
            ]);
        }

        $activity->delete();

        return back()->with('success', 'Kegiatan berhasil dihapus.');
    }

    public function generateCode()
    {
        do {
            $code = strtoupper(Str::random(8));
        } while (Activity::where('access_code', $code)->exists());

        return response()->json(['code' => $code]);
    }
}
