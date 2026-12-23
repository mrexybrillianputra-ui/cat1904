@extends('layouts.app')

@section('title', 'Edit Kuis')

@section('content')

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Edit Kuis</h2>
            <p class="text-secondary mb-0">
                Ubah informasi dan pengaturan kuis.
            </p>
        </div>

        <a href="{{ route('control.dashboard') }}"
           class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="POST"
                  action="{{ route('control.quiz.update', $quiz) }}">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Kuis</label>
                    <input type="text"
                           name="name"
                           class="form-control"
                           value="{{ old('name', $quiz->name) }}"
                           required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Jenis Kuis</label>
                    <input type="text"
                           name="type"
                           class="form-control"
                           value="{{ old('type', $quiz->type) }}"
                           required>
                    @error('type')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deadline</label>
                    <input type="datetime-local"
                           name="deadline"
                           class="form-control"
                           value="{{ old('deadline', $quiz->deadline ? $quiz->deadline->format('Y-m-d\TH:i') : '') }}">
                    @error('deadline')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">KKM</label>
                        <input type="number"
                               name="kkm"
                               class="form-control"
                               min="0"
                               max="100"
                               value="{{ old('kkm', $quiz->kkm) }}"
                               required>
                        @error('kkm')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">
                            Durasi (Menit)
                        </label>
                        <input type="number"
                               name="duration_minutes"
                               class="form-control"
                               min="1"
                               max="300"
                               value="{{ old('duration_minutes', $quiz->duration_minutes) }}"
                               required>
                        @error('duration_minutes')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input"
                           type="checkbox"
                           name="is_active"
                           value="1"
                           id="is_active"
                           {{ old('is_active', $quiz->is_active) ? 'checked' : '' }}>

                    <label class="form-check-label" for="is_active">
                        Aktifkan Kuis
                    </label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('control.dashboard') }}"
                       class="btn btn-light">
                        Batal
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
