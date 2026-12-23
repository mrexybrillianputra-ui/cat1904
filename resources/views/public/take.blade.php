@extends('layouts.app')

@section('title', $quiz->name)
@section('body-class', 'exam-page')

@section('content')

<style>
    body.exam-page {
        background: #eef3f9;
    }

    body.exam-page main.container {
        padding-top: 20px;
        max-width: 1050px;
    }

    .exam-wrapper {
        padding-bottom: 30px;
    }

    /* Header ujian */
    .exam-header {
        background: linear-gradient(135deg, #102a43, #1d4ed8);
        color: white;
        border-radius: 20px;
        padding: 28px 32px;
        margin-bottom: 25px;
        box-shadow: 0 10px 30px rgba(37, 99, 235, .15);
    }

    .exam-label {
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: #bfdbfe;
        margin-bottom: 8px;
    }

    .exam-title {
        font-size: 27px;
        font-weight: 800;
        margin-bottom: 12px;
    }

    .exam-info {
        color: #dbeafe;
        font-size: 14px;
        margin: 0;
    }

    /* Timer */
    .timer-box {
        background: white;
        color: #dc2626;
        border-radius: 14px;
        padding: 14px 22px;
        text-align: center;
        min-width: 140px;
        box-shadow: 0 5px 15px rgba(0,0,0,.1);
    }

    .timer-label {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        letter-spacing: 1px;
        margin-bottom: 4px;
    }

    #timer {
        font-size: 27px;
        font-weight: 900;
        font-variant-numeric: tabular-nums;
    }

    /* Area soal */
    .question-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 20px;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .035);
        transition: .2s;
    }

    .question-card:hover {
        border-color: #bfdbfe;
        box-shadow: 0 8px 25px rgba(37, 99, 235, .07);
    }

    .question-heading {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        margin-bottom: 22px;
    }

    .question-number {
        width: 42px;
        height: 42px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #dbeafe;
        color: #1d4ed8;
        border-radius: 12px;
        font-weight: 800;
        font-size: 17px;
    }

    .question-text {
        font-size: 17px;
        line-height: 1.7;
        font-weight: 650;
        color: #1e293b;
        margin: 5px 0 0;
    }

    /* Pilihan jawaban */
    .answer-option {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 15px 18px;
        margin-bottom: 12px;
        border: 1.5px solid #e2e8f0;
        border-radius: 13px;
        cursor: pointer;
        transition: all .2s ease;
        background: #fff;
        color: #334155;
        line-height: 1.6;
    }

    .answer-option:hover {
        border-color: #93c5fd;
        background: #f8fbff;
    }

    .answer-option:has(input:checked) {
        background: #eff6ff;
        border-color: #2563eb;
        color: #1d4ed8;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, .06);
    }

    .answer-option input {
        width: 18px;
        height: 18px;
        flex-shrink: 0;
        accent-color: #2563eb;
        cursor: pointer;
    }

    .answer-letter {
        font-weight: 800;
        font-size: 14px;
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #64748b;
        border-radius: 8px;
        flex-shrink: 0;
    }

    .answer-option:has(input:checked) .answer-letter {
        background: #2563eb;
        color: white;
    }

    /* Tombol submit */
    .submit-panel {
        background: white;
        padding: 22px 25px;
        border-radius: 18px;
        border: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-top: 25px;
    }

    .submit-info {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .submit-btn {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        font-weight: 700;
        padding: 14px 28px;
        border-radius: 12px;
        border: none;
        transition: .2s;
    }

    .submit-btn:hover {
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(37, 99, 235, .25);
    }

/* POSISI TENGAH LAPTOP DAN DESKTOP */
body.exam-page main.container {
    width: 100% !important;
    max-width: 100% !important;
    margin: 0 auto !important;
    padding: 20px !important;
    box-sizing: border-box;
}

.exam-wrapper {
    width: 100%;
    max-width: 1100px;
    margin: 0 auto;
    padding-bottom: 30px;
}

.exam-header,
.question-card,
.submit-panel {
    width: 100%;
    box-sizing: border-box;
}

    @media(max-width: 600px) {
        .exam-title {
            font-size: 21px;
        }

        .timer-box {
            min-width: 100px;
            padding: 10px 14px;
        }

        #timer {
            font-size: 22px;
        }

        .question-card {
            padding: 18px;
        }

        .question-text {
            font-size: 15px;
        }

        .answer-option {
            padding: 13px;
            gap: 10px;
        }

        .submit-panel {
            flex-direction: column;
            align-items: stretch;
        }

        .submit-btn {
            width: 100%;
        }

    }
</style>

<div class="exam-wrapper">

    {{-- HEADER UJIAN --}}
    <div class="exam-header">
        <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">

            <div>
                <div class="exam-label">CAT 1904 · Computer Based Test</div>

                <h1 class="exam-title">
                    {{ $quiz->name }}
                </h1>

                <p class="exam-info">
                    <i class="bi bi-person-circle"></i>
                    Peserta: {{ session('participant_name') }}
                </p>

                <p class="exam-info mt-2">
                    {{ $quiz->questions->count() }} Soal
                    &nbsp;·&nbsp;
                    Durasi {{ $quiz->duration_minutes }} Menit
                </p>
            </div>

            <div class="timer-box">
                <div class="timer-label">SISA WAKTU</div>
                <div id="timer">00:00</div>
            </div>

        </div>
    </div>

    {{-- FORM SOAL --}}
    <form id="quizForm" method="post"
          action="{{ route('public.submit', $quiz) }}">

        @csrf

        @foreach($quiz->questions as $q)

            <div class="question-card">

                <div class="question-heading">

                    <div class="question-number">
                        {{ $loop->iteration }}
                    </div>

                    <h5 class="question-text">
                        {{ $q->question_text }}
                    </h5>

                </div>

                <div class="answer-list">

                    @foreach(['A'=>'option_a','B'=>'option_b','C'=>'option_c','D'=>'option_d'] as $letter=>$field)

                        <label class="answer-option">

                            <input type="radio"
                                   name="answers[{{ $q->id }}]"
                                   value="{{ $letter }}">

                            <span class="answer-letter">
                                {{ $letter }}
                            </span>

                            <span>
                                {{ $q->$field }}
                            </span>

                        </label>

                    @endforeach

                </div>

            </div>

        @endforeach

        {{-- SUBMIT --}}
        <div class="submit-panel">

            <div>
                <h6 class="fw-bold mb-1">
                    Pastikan jawaban sudah benar
                </h6>

                <p class="submit-info">
                    Setelah dikirim, jawaban tidak dapat diubah kembali.
                </p>
            </div>

            <button type="submit"
                    class="btn submit-btn"
                    onclick="return confirm('Apakah kamu yakin ingin menyelesaikan kuis?')">

                Submit Jawaban &nbsp; &#10140;

            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    let sec = {{ (int) $quiz->duration_minutes * 60 }};
    const timer = document.getElementById('timer');
    const quizForm = document.getElementById('quizForm');
    let isSubmitted = false;

    function tick() {
        if (isSubmitted) return;

        let menit = Math.floor(sec / 60);
        let detik = sec % 60;

        timer.textContent =
            String(menit).padStart(2, '0') + ':' +
            String(detik).padStart(2, '0');

        if (sec <= 60) {
            timer.style.color = '#dc2626';
        }

        if (sec <= 0) {
            isSubmitted = true;
            timer.textContent = '00:00';

            clearInterval(timerInterval);

            alert('Waktu kuis habis! Jawaban dikirim otomatis.');

            HTMLFormElement.prototype.submit.call(quizForm);
            return;
        }

        sec--;
    }

    tick();

    const timerInterval = setInterval(tick, 1000);

    quizForm.addEventListener('submit', function () {
        isSubmitted = true;
        clearInterval(timerInterval);
    });

});
</script>

@endsection