@extends('layouts.app')

@section('title', 'Hasil Kuis')

@section('content')
<div class="container py-4">

    @php
        $lulus = $attempt->score >= $attempt->quiz->kkm;
    @endphp

    <div class="card shadow-sm border-0 p-4 p-md-5">

        <div class="text-center">
            <h1 class="fw-bold mb-2">Kuis Selesai</h1>

            <p class="text-muted mb-1">
                Peserta: {{ $attempt->participant_name }}
            </p>

            <p class="text-muted">
                Kuis: {{ $attempt->quiz->name }}
            </p>

            <div class="display-1 fw-bold {{ $lulus ? 'text-success' : 'text-danger' }}">
                {{ number_format($attempt->score, 2) }}
            </div>

            <h4 class="mb-3">
                @if($lulus)
                    <span class="badge bg-success">LULUS KKM</span>
                @else
                    <span class="badge bg-danger">BELUM MENCAPAI KKM</span>
                @endif
            </h4>

            <p>
                Nilai kamu:
                <strong>{{ number_format($attempt->score, 2) }}</strong>

                <span class="mx-2">|</span>

                KKM:
                <strong>{{ $attempt->quiz->kkm }}</strong>
            </p>
        </div>

        <hr>

        <h3 class="fw-bold mb-3">Pembahasan Soal</h3>

        @foreach($attempt->quiz->questions as $q)

            @php
                $jawaban = $attempt->answers[$q->id] ?? null;

                $benar = strtoupper((string) $jawaban) ===
                         strtoupper((string) $q->correct_option);
            @endphp

            <div class="border rounded-3 p-3 mb-3">

                <h5 class="fw-bold">
                    {{ $loop->iteration }}. {{ $q->question_text }}
                </h5>

                <p class="mb-1">
                    Jawaban kamu:
                    <strong>{{ $jawaban ?? 'Tidak dijawab' }}</strong>

                    @if($benar)
                        <span class="text-success fw-bold">(Benar)</span>
                    @else
                        <span class="text-danger fw-bold">(Salah)</span>
                    @endif
                </p>

                <p class="mb-1">
                    Kunci jawaban:
                    <strong class="text-success">
                        {{ $q->correct_option }}
                    </strong>
                </p>

                <div class="bg-light rounded p-3 mt-2">
                    <strong>Pembahasan:</strong>

                    <p class="mb-0">
                        {{ $q->explanation ?: 'Belum ada pembahasan untuk soal ini.' }}
                    </p>
                </div>

            </div>

        @endforeach

        <hr>

        @if(!$lulus)

            <div class="alert alert-warning">
                <h5 class="fw-bold">Kesempatan Remedial</h5>

                <p class="mb-0">
                    Nilai kamu belum mencapai KKM. Silakan pelajari pembahasan
                    dan ulangi kuis sampai mencapai nilai minimal KKM.
                </p>
            </div>

            <a href="{{ route('public.retry', $attempt->quiz_id) }}"
               class="btn btn-primary btn-lg">
                Ulangi Kuis
            </a>

        @else

            <div class="alert alert-success mt-3">
                <h5 class="fw-bold">Selamat!</h5>
                Kamu telah mencapai KKM dan berhasil menyelesaikan kuis.
            </div>

        @endif

        <div class="text-center mt-4">
            <a href="/" class="btn btn-outline-secondary">
                Kembali ke Beranda
            </a>
        </div>

    </div>
</div>
@endsection