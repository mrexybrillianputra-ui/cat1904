@extends('layouts.app')

@section('title', 'Control Center')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="fw-bold">Control Center</h1>
        <p class="text-secondary mb-0">
            Kegiatan: {{ $activity->name }}
        </p>
    </div>

    <form method="post" action="{{ route('control.logout') }}">
        @csrf
        <button class="btn btn-outline-danger rounded-3">
            Logout
        </button>
    </form>
</div>

{{-- Menu Control Center --}}
<div class="row g-3 mb-4">

    {{-- Buat Kuis --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-body p-4">
                <div class="mb-3 text-primary">
                    <i class="bi bi-file-earmark-plus fs-1"></i>
                </div>

                <h5 class="fw-bold">Buat Kuis</h5>

                <p class="text-muted">
                    Buat dan kelola soal kuis untuk kegiatan ini.
                </p>

                <a href="{{ route('control.quiz.create') }}"
                   class="btn btn-primary w-100 rounded-3">
                    + Buat Kuis
                </a>
            </div>
        </div>
    </div>

    {{-- Rekap Nilai --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-body p-4">
                <div class="mb-3 text-success">
                    <i class="bi bi-bar-chart-line fs-1"></i>
                </div>

                <h5 class="fw-bold">Rekap Nilai</h5>

                <p class="text-muted">
                    Lihat hasil pengerjaan kuis dan nilai peserta.
                </p>

                <a href="{{ route('control.results') }}"
                   class="btn btn-outline-success w-100 rounded-3">
                    Lihat Rekap Nilai
                </a>
            </div>
        </div>
    </div>

    {{-- Manajemen Peserta --}}
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4 h-100">
            <div class="card-body p-4">
                <div class="mb-3 text-info">
                    <i class="bi bi-people-fill fs-1"></i>
                </div>

                <h5 class="fw-bold">Manajemen Peserta</h5>

                <p class="text-muted">
                    Tambah, edit, dan hapus daftar peserta kuis CAT.
                </p>

                <a href="{{ route('control.participants.index') }}"
   class="btn btn-outline-primary w-100 rounded-3">
    Kelola Peserta
</a>
            </div>
        </div>
    </div>

</div>

{{-- Daftar Kuis --}}
<h4 class="fw-bold mb-3">Daftar Kuis</h4>

<div class="row g-3">

    @forelse($activity->quizzes as $q)

        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-4 h-100">
                <div class="card-body p-4">

                    <h5 class="fw-bold">
                        {{ $q->name }}
                    </h5>

                    <p class="text-muted mb-2">
                        Jenis: {{ $q->type }}
                    </p>

                    <p class="text-muted mb-2">
                        KKM: {{ $q->kkm }}
                    </p>

                    <p class="text-muted">
                        Deadline:
                        {{ $q->deadline ? \Carbon\Carbon::parse($q->deadline)->format('d/m/Y H:i') : 'Tidak ada' }}
                    </p>

                </div>
            </div>
        </div>

    @empty

        <div class="col-12">
            <div class="alert alert-info rounded-3">
                Belum ada kuis pada kegiatan ini.
            </div>
        </div>

    @endforelse

</div>

@endsection
