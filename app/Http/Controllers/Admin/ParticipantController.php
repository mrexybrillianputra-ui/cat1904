<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ParticipantController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $participants = Participant::when($search, function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('nip', 'like', "%{$search}%");
        })->latest()->paginate(10)->withQueryString();

        return view('admin.participants.index', compact('participants', 'search'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nip' => 'required|string|max:30|unique:participants,nip',
            'name' => 'required|string|max:120',
            'unit_kerja' => 'nullable|string|max:150',
            'jabatan' => 'nullable|string|max:150',
        ]);

        $data['is_active'] = true;
        Participant::create($data);

        return back()->with('success', 'Peserta berhasil ditambahkan.');
    }

    public function update(Request $request, Participant $participant)
    {
        $data = $request->validate([
            'nip' => [
                'required',
                'string',
                'max:30',
                Rule::unique('participants', 'nip')->ignore($participant->id),
            ],
            'name' => 'required|string|max:120',
            'unit_kerja' => 'nullable|string|max:150',
            'jabatan' => 'nullable|string|max:150',
        ]);

        $participant->update($data);

        return back()->with('success', 'Data peserta berhasil diperbarui.');
    }

    public function destroy(Participant $participant)
    {
        $participant->delete();

        return back()->with('success', 'Peserta berhasil dihapus.');
    }

    public function toggleStatus(Participant $participant)
    {
        $participant->update([
            'is_active' => !$participant->is_active,
        ]);

        return back()->with('success', 'Status peserta berhasil diubah.');
    }
}
