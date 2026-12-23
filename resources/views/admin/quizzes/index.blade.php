@extends('layouts.app')

@section('title', 'Manajemen Kuis - KUIS 1904')

@section('content')

<style>
    .quiz-container {
        max-width: 1250px;
        margin: auto;
    }

    .quiz-header {
        background: linear-gradient(135deg, #173b70, #2563a6);
        color: white;
        padding: 28px;
        border-radius: 16px;
        margin-bottom: 25px;
    }

    .quiz-header h2 {
        font-weight: 800;
        margin-bottom: 7px;
    }

    .quiz-header p {
        color: #dbeafe;
        margin: 0;
    }

    .quiz-panel {
        background: white;
        border: 1px solid #e8edf4;
        border-radius: 15px;
        padding: 23px;
        margin-bottom: 22px;
        box-shadow: 0 3px 12px rgba(15,23,42,.04);
    }

    .quiz-panel h5 {
        font-weight: 750;
        color: #1e293b;
    }

    .quiz-form .form-control,
    .quiz-form .form-select {
        border-radius: 9px;
        padding: 10px 12px;
        border-color: #dce3ed;
    }

    .quiz-form label {
        color: #475569;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .quiz-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .4px;
        white-space: nowrap;
        padding: 14px;
    }

    .quiz-table td {
        padding: 14px;
        vertical-align: middle;
        font-size: 13px;
    }

    .quiz-table tbody tr:hover {
        background: #f8fafc;
    }

    .quiz-badge {
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .quiz-active {
        background: #dcfce7;
        color: #15803d;
    }

    .quiz-inactive {
        background: #fee2e2;
        color: #b91c1c;
    }

    .quiz-actions {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .quiz-actions .btn {
        font-size: 12px;
    }

    .quiz-empty {
        text-align: center;
        padding: 35px;
        color: #64748b;
    }
</style>

<div class="quiz-container">

    {{-- HEADER --}}
    <div class="quiz-header">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <div class="small text-uppercase fw-semibold mb-2"
                     style="letter-spacing:1px;">
                    KUIS 1904 / ADMIN PANEL
                </div>
                <h2>Manajemen Kuis</h2>
                <p>Kelola daftar kuis, kategori, KKM, durasi, dan status kuis.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="btn btn-light btn-sm fw-semibold">
                <i class="bi bi-arrow-left me-1"></i>
                Dashboard
            </a>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- DAFTAR KUIS --}}
    <div class="quiz-panel">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h5 class="mb-1">Daftar Kuis</h5>
                <small class="text-secondary">
                    Daftar seluruh kuis yang sudah dibuat.
                </small>
            </div>

            <span class="badge bg-primary">
                {{ $quizzes->total() }} Kuis
            </span>
        </div>

        <div class="table-responsive">
            <table class="table quiz-table align-middle mb-0">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kuis</th>
                        <th>Kegiatan</th>
                        <th>Jenis</th>
                        <th>KKM</th>
                        <th>Durasi</th>
                        <th>Soal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($quizzes as $quiz)

                        <tr>
                            <td>{{ $quizzes->firstItem() + $loop->index }}</td>

                            <td>
                                <strong>{{ $quiz->name }}</strong>
                            </td>

                            <td>{{ $quiz->activity->name ?? '-' }}</td>

                            <td>{{ $quiz->type }}</td>

                            <td>{{ $quiz->kkm }}</td>

                            <td>{{ $quiz->duration_minutes }} menit</td>

                            <td>{{ $quiz->questions_count }}</td>

                            <td>
                                @if($quiz->is_active)
                                    <span class="quiz-badge quiz-active">Aktif</span>
                                @else
                                    <span class="quiz-badge quiz-inactive">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="quiz-actions">
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editQuiz{{ $quiz->id }}">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>

                                    <form method="POST"
                                          action="{{ route('admin.quizzes.delete', $quiz) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus kuis ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="quiz-empty">
                                <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                                Belum ada kuis yang dibuat.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $quizzes->links() }}
        </div>
    </div>

</div>

{{-- MODAL EDIT KUIS --}}
@foreach($quizzes as $quiz)
<div class="modal fade" id="editQuiz{{ $quiz->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST"
                  action="{{ route('admin.quizzes.update', $quiz) }}">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Kuis</h5>
                    <button type="button" class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body quiz-form">

                    <div class="mb-3">
                        <label>Kegiatan</label>
                        <select name="activity_id" class="form-select" required>
                            @foreach($activities as $activity)
                                <option value="{{ $activity->id }}"
                                    {{ $quiz->activity_id == $activity->id ? 'selected' : '' }}>
                                    {{ $activity->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Nama Kuis</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ $quiz->name }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Jenis Kuis</label>
                        <input type="text" name="type" class="form-control"
                               value="{{ $quiz->type }}" required>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <label>KKM</label>
                            <input type="number" name="kkm" class="form-control"
                                   value="{{ $quiz->kkm }}"
                                   min="0" max="100" required>
                        </div>

                        <div class="col-6">
                            <label>Durasi (Menit)</label>
                            <input type="number" name="duration_minutes"
                                   class="form-control"
                                   value="{{ $quiz->duration_minutes }}"
                                   min="1" max="600" required>
                        </div>
                    </div>

                    <div class="mt-3">
                        <label>Batas Waktu</label>
                        <input type="datetime-local" name="deadline"
                               class="form-control"
                               value="{{ $quiz->deadline ? $quiz->deadline->format('Y-m-d\TH:i') : '' }}">
                    </div>

                    <div class="form-check mt-3">
                        <input type="checkbox" name="is_active" value="1"
                               class="form-check-input"
                               id="editActive{{ $quiz->id }}"
                               {{ $quiz->is_active ? 'checked' : '' }}>
                        <label class="form-check-label"
                               for="editActive{{ $quiz->id }}">
                            Aktifkan kuis
                        </label>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
@endforeach

@endsection
