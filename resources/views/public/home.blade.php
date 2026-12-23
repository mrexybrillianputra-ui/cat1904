<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KUIS 1904 | BPS BANGKA TENGAH</title>

<style>
*{box-sizing:border-box}

.top-navbar {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    padding: 18px 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.nav-brand {
    font-size: 20px;
    font-weight: bold;
    color: #173b70;
    text-decoration: none;
}

.nav-brand span {
    color: #2563eb;
}

.nav-buttons {
    display: flex;
    gap: 10px;
}

.nav-buttons a {
    padding: 9px 17px;
    border: 1px solid #2563eb;
    border-radius: 8px;
    color: #2563eb;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    transition: .2s;
}

.nav-buttons a:hover {
    background: #2563eb;
    color: white;
}

@media(max-width: 500px) {
    .top-navbar {
        padding: 15px;
    }

    .nav-brand {
        font-size: 16px;
    }

    .nav-buttons a {
        padding: 8px 11px;
        font-size: 12px;
    }
}
body{
    margin:0;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:25px;
    font-family:Arial,sans-serif;
    background:linear-gradient(135deg,#e8f1ff,#f5f8ff,#e5edff);
    color:#1e293b;
}
.container{width:100%;max-width:460px}
.brand{text-align:center;margin-bottom:25px}

.logo {
    width: 200px;
    height: 200px;
    background: transparent;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: auto auto 15px;
}

.logo img {
    width: 200px;
    height: 200px;
    object-fit: contain;
}

.brand h1{margin:0;font-size:25px}
.brand p{color:#64748b;font-size:14px}
.card{
    background:white;padding:30px;border-radius:18px;
    box-shadow:0 15px 45px #1e40af14;
}
.card h2{margin:0 0 7px;font-size:21px}
.subtitle{font-size:13px;color:#64748b;margin-bottom:25px}
.field{margin-bottom:17px}
label{display:block;font-size:13px;font-weight:bold;margin-bottom:8px}
input,select{
    width:100%;padding:13px;border:1px solid #dbe3ef;
    border-radius:9px;background:white;font-size:14px;
    outline:none;
}
input:focus,select:focus{border-color:#2563eb}
button{
    width:100%;padding:14px;border:0;border-radius:9px;
    background:#2563eb;color:white;font-weight:bold;
    font-size:14px;cursor:pointer;margin-top:5px;
}
button:hover{background:#1d4ed8}
.error{
    padding:12px;background:#fee2e2;color:#b91c1c;
    border-radius:8px;font-size:13px;margin-bottom:18px;
}
.footer{text-align:center;color:#94a3b8;font-size:12px;margin-top:22px}
select:disabled{background:#f1f5f9;color:#94a3b8}



</style>
</head>

<body>
<nav class="top-navbar">
    <a class="nav-brand" href="/">
        KUIS <span>1904</span>
    </a>

    <div class="nav-buttons">
        <a href="/control/login">Control</a>
        <a href="/admin/login">Admin</a>
    </div>
</nav>
<div class="container">

    <div class="brand">
        
<div class="logo">
    <img src="{{ asset('images/quiz_time.png') }}" alt="Logo Quiz Time">
</div>

        <h1>KUIS 1904</h1>
        <p>Sistem Computer Assisted Test</p>
    </div>

    <div class="card">
        <h2>Selamat Datang</h2>
        <div class="subtitle">Silakan isi data untuk memulai ujian.</div>

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('public.verify') }}">
            @csrf

            <div class="field">
                <label>Nama Kegiatan</label>
                <select name="activity_id" id="activity" required>
                    <option value="">Pilih kegiatan</option>
                    @foreach($activities as $activity)
                        <option value="{{ $activity->id }}"
                            @selected(old('activity_id') == $activity->id)>
                            {{ $activity->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
    <label>Nama Petugas</label>
    <select name="participant_id" required>
        <option value="">Pilih nama petugas</option>
        @foreach($participants as $participant)
            <option value="{{ $participant->id }}"
                @selected(old('participant_id') == $participant->id)>
                {{ $participant->name }}
            </option>
        @endforeach
    </select>
</div>

            <div class="field">
                <label>Jenis / Nama Kuis</label>
                <select name="quiz_id" id="quiz" required disabled>
                    <option value="">Pilih kegiatan terlebih dahulu</option>
                </select>
            </div>

            <div class="field">
                <label>Kode Akses</label>
                <input type="password" name="access_code"
                    placeholder="Masukkan kode akses kegiatan"
                    required autocomplete="off">
            </div>

            <button type="submit">MASUK DAN MULAI UJIAN</button>
        </form>
    </div>

    <div class="footer">
        KUIS 1904 &copy; {{ date('Y') }} — BPS BANGKA TENGAH
    </div>

</div>

<script>
const activitySelect = document.getElementById('activity');
const quizSelect = document.getElementById('quiz');

async function loadQuizzes(activityId, selectedQuiz = '') {
    quizSelect.innerHTML = '<option value="">Memuat daftar kuis...</option>';
    quizSelect.disabled = true;

    if (!activityId) {
        quizSelect.innerHTML = '<option value="">Pilih kegiatan terlebih dahulu</option>';
        return;
    }

    try {
        const response = await fetch(
            `/activities/${activityId}/quizzes`,
            { headers: { 'Accept': 'application/json' } }
        );

        if (!response.ok) {
            throw new Error('Gagal mengambil data kuis');
        }

        const quizzes = await response.json();

        quizSelect.innerHTML = '<option value="">Pilih jenis / nama kuis</option>';

        quizzes.forEach(item => {
            const option = document.createElement('option');
            option.value = item.id;
            option.textContent = `${item.type} — ${item.name}`;

            if (String(item.id) === String(selectedQuiz)) {
                option.selected = true;
            }

            quizSelect.appendChild(option);
        });

        if (quizzes.length === 0) {
            quizSelect.innerHTML = '<option value="">Belum ada kuis aktif</option>';
        } else {
            quizSelect.disabled = false;
        }

    } catch (error) {
        quizSelect.innerHTML = '<option value="">Gagal memuat kuis</option>';
        console.error(error);
    }
}

activitySelect.addEventListener('change', function () {
    loadQuizzes(this.value);
});

const oldActivity = @json(old('activity_id'));
const oldQuiz = @json(old('quiz_id'));

if (oldActivity) {
    loadQuizzes(oldActivity, oldQuiz);
}
</script>

</body>
</html>
