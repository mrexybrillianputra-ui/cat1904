<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Manajemen Kegiatan | CAT 1904</title>
<style>
*{box-sizing:border-box}
body{margin:0;background:#f3f6fb;font-family:Arial;color:#243247}
.container{max-width:1150px;margin:35px auto;padding:0 20px}
.card{background:white;padding:24px;border-radius:13px;margin-bottom:22px;box-shadow:0 4px 18px #1e293b0a}
h2{margin-top:0}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
label{font-size:13px;font-weight:bold;display:block;margin-bottom:7px}
input,textarea{width:100%;padding:12px;border:1px solid #dbe2ed;border-radius:8px;font:inherit}
textarea{resize:vertical}
button{border:0;background:#2563eb;color:white;padding:11px 15px;border-radius:8px;cursor:pointer}
.green{background:#16a36a}.red{background:#dc3545}.gray{background:#64748b}
.code{display:flex;gap:8px}
.code input{flex:1}
table{width:100%;border-collapse:collapse;min-width:850px}
th,td{padding:13px;text-align:left;border-bottom:1px solid #e9edf3;font-size:13px}
th{background:#f8fafc}
.table-wrap{overflow-x:auto}
.badge{padding:5px 9px;background:#dcfce7;color:#15803d;border-radius:20px}
.off{background:#fee2e2;color:#b91c1c}
.actions{display:flex;gap:6px}
.success{background:#dcfce7;color:#166534;padding:12px;border-radius:8px;margin-bottom:15px}
.error{color:#dc2626;margin-bottom:12px}
.modal{display:none;position:fixed;inset:0;background:#0008;align-items:center;justify-content:center;padding:15px}
.modal.active{display:flex}
.modal-content{background:white;padding:25px;border-radius:13px;width:100%;max-width:600px;max-height:90vh;overflow:auto}
@media(max-width:650px){.grid{grid-template-columns:1fr}.container{margin:15px auto}}
</style>
</head>
<body>
<div class="container">

    <div class="card">
        <h2>Manajemen Kegiatan</h2>
        <p>Kelola kegiatan dan kode akses untuk peserta CAT.</p>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <h3>Tambah Kegiatan</h3>

        <form method="POST" action="{{ route('control.activities.store') }}">
            @csrf

            <div class="grid">
                <div>
                    <label>Nama Kegiatan</label>
                    <input name="name" value="{{ old('name') }}" placeholder="Contoh: Ujian Kompetensi 2026" required>
                </div>

                <div>
                    <label>Kode Akses Kegiatan</label>
                    <div class="code">
                        <input name="access_code" id="newCode" value="{{ old('access_code') }}" required>
                        <button type="button" onclick="generateCode('newCode')">Buat</button>
                    </div>
                </div>

                <div>
                    <label>Tanggal dan Waktu Mulai</label>
                    <input type="datetime-local" name="starts_at">
                </div>

                <div>
                    <label>Tanggal dan Waktu Selesai</label>
                    <input type="datetime-local" name="ends_at">
                </div>

                <div style="grid-column:1/-1">
                    <label>Deskripsi</label>
                    <textarea name="description" rows="3" placeholder="Deskripsi kegiatan"></textarea>
                </div>
            </div>

            <p><label><input type="checkbox" name="is_active" value="1" checked style="width:auto"> Aktifkan kegiatan</label></p>
            <button class="green" type="submit">Simpan Kegiatan</button>
        </form>
    </div>

    <div class="card">
        <h3>Daftar Kegiatan</h3>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kegiatan</th>
                        <th>Kode Akses</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($activities as $activity)
                    <tr>
                        <td>{{ $activities->firstItem() + $loop->index }}</td>
                        <td><strong>{{ $activity->name }}</strong></td>
                        <td>{{ $activity->access_code }}</td>
                        <td>{{ $activity->starts_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>{{ $activity->ends_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $activity->is_active ? '' : 'off' }}">
                                {{ $activity->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <button type="button" onclick="editActivity(
                                    {{ $activity->id }},
                                    @js($activity->name),
                                    @js($activity->access_code),
                                    @js($activity->description),
                                    @js($activity->starts_at?->format('Y-m-d\TH:i')),
                                    @js($activity->ends_at?->format('Y-m-d\TH:i')),
                                    {{ $activity->is_active ? 'true' : 'false' }}
                                )">Edit</button>

                                <form method="POST" action="{{ route('control.activities.destroy', $activity) }}"
                                    onsubmit="return confirm('Hapus kegiatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="red">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">Belum ada kegiatan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <br>
        {{ $activities->links() }}
    </div>
</div>

<div class="modal" id="editModal">
    <div class="modal-content">
        <h3>Edit Kegiatan</h3>
        <form method="POST" id="editForm">
            @csrf
            @method('PUT')

            <label>Nama Kegiatan</label>
            <input name="name" id="editName" required>

            <br><br>
            <label>Kode Akses</label>
            <input name="access_code" id="editCode" required>

            <br><br>
            <label>Mulai</label>
            <input type="datetime-local" name="starts_at" id="editStart">

            <br><br>
            <label>Selesai</label>
            <input type="datetime-local" name="ends_at" id="editEnd">

            <br><br>
            <label>Deskripsi</label>
            <textarea name="description" id="editDescription" rows="3"></textarea>

            <p>
                <label>
                    <input type="checkbox" name="is_active" value="1" id="editActive" style="width:auto">
                    Aktifkan kegiatan
                </label>
            </p>

            <button class="green">Simpan Perubahan</button>
            <button type="button" class="gray" onclick="closeModal()">Batal</button>
        </form>
    </div>
</div>

<script>
async function generateCode(inputId){
    try{
        const response = await fetch("{{ route('control.activities.generate-code') }}");
        const data = await response.json();
        document.getElementById(inputId).value = data.code;
    }catch(error){
        alert('Gagal membuat kode akses.');
    }
}

function editActivity(id,name,code,description,start,end,active){
    document.getElementById('editForm').action='/control/activities/'+id;
    document.getElementById('editName').value=name||'';
    document.getElementById('editCode').value=code||'';
    document.getElementById('editDescription').value=description||'';
    document.getElementById('editStart').value=start||'';
    document.getElementById('editEnd').value=end||'';
    document.getElementById('editActive').checked=active;
    document.getElementById('editModal').classList.add('active');
}

function closeModal(){
    document.getElementById('editModal').classList.remove('active');
}
</script>
</body>
</html>
