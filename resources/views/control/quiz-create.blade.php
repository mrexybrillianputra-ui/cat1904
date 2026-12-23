@extends('layouts.app')

@section('title', 'Buat Kuis')

@section('content')

<div class="card border-0 shadow-sm rounded-4 p-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h2 class="fw-bold mb-1">Buat Kuis</h2>
            <p class="text-secondary mb-0">
                Buat kuis baru untuk kegiatan ini.
            </p>
        </div>

        <a href="{{ route('control.dashboard') }}"
           class="btn btn-outline-secondary rounded-3 mt-2 mt-md-0">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Control Center
        </a>
    </div>

    {{-- FORM --}}
    <form method="post" action="{{ route('control.quiz.store') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kuis</label>
            <input class="form-control"
                   name="name"
                   placeholder="Masukkan nama kuis"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Jenis Kuis</label>
            <input class="form-control"
                   name="type"
                   placeholder="CAT / Evaluasi / Pretest"
                   required>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">KKM</label>
                <input class="form-control"
                       type="number"
                       name="kkm"
                       value="75"
                       min="0"
                       max="100">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Durasi (menit)</label>
                <input class="form-control"
                       type="number"
                       name="duration_minutes"
                       value="60"
                       min="1">
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label fw-semibold">Deadline</label>
                <input class="form-control"
                       type="datetime-local"
                       name="deadline">
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input"
                   type="checkbox"
                   name="is_active"
                   value="1"
                   checked>

            <label class="form-check-label">
                Aktif
            </label>
        </div>

        <button type="submit" class="btn btn-primary px-4 rounded-3">
            <i class="bi bi-save"></i>
            Simpan Kuis
        </button>

    </form>

</div>

@endsection
