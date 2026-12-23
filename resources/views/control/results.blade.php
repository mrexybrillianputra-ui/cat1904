@extends('layouts.app')

@section('title', 'Rekap Nilai')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="fw-bold mb-1">Rekap Nilai Kegiatan</h1>
            <p class="text-muted mb-0">
                Seluruh hasil pengerjaan dan riwayat remedial peserta.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('control.dashboard') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Control Center
            </a>

            <a href="{{ route('control.results.export') }}"
               class="btn btn-success">
                <i class="bi bi-file-earmark-excel"></i>
                Export Excel
            </a>
        </div>
    </div>

    @forelse($quizzes as $quiz)
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-1">{{ $quiz->name }}</h5>
                <small class="text-muted">
                    Jenis: {{ $quiz->type }}
                    | KKM: {{ $quiz->kkm }}
                    | Total percobaan: {{ $quiz->attempts->count() }}
                </small>
            </div>

            <div class="card-body">
                @if($quiz->attempts->isNotEmpty())
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No.</th>
                                    <th>Peserta</th>
                                    <th>Nilai</th>
                                    <th>KKM</th>
                                    <th>Status</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($quiz->attempts as $a)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $a->participant_name }}</td>
                                        <td class="fw-bold">
                                            {{ number_format($a->score, 2) }}
                                        </td>
                                        <td>{{ $quiz->kkm }}</td>
                                        <td>
                                            @if($a->score >= $quiz->kkm)
                                                <span class="badge bg-success">LULUS</span>
                                            @else
                                                <span class="badge bg-danger">BELUM LULUS</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $a->submitted_at?->format('d-m-Y H:i:s') ?? '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted mb-0">
                        Belum ada peserta yang mengerjakan kuis ini.
                    </p>
                @endif
            </div>
        </div>
    @empty
        <div class="alert alert-info">
            Belum ada kuis untuk kegiatan ini.
        </div>
    @endforelse

</div>
@endsection
