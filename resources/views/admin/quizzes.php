@extends('layouts.app')

@section('title', 'Manajemen Peserta CAT 1904')

@section('content')

<style>
    * {
        box-sizing: border-box;
    }

    .participant-container {
        max-width: 1100px;
        margin: auto;
    }

    .participant-panel {
        background: white;
        padding: 24px;
        border-radius: 12px;
        margin-bottom: 20px;
        box-shadow: 0 3px 15px #152b4d0d;
    }

    .participant-panel h2 {
        margin-top: 0;
        color: #1e3a5f;
        font-weight: bold;
    }

    .participant-panel h3 {
        color: #334155;
    }

    .participant-panel p {
        color: #64748b;
    }

    .participant-panel input {
        width: 100%;
        padding: 12px;
        border: 1px solid #d7dfeb;
        border-radius: 7px;
        font-size: 14px;
        outline: none;
    }

    .participant-panel input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px #2563eb15;
    }

    .participant-btn {
        display: inline-block;
        border: 0;
        border-radius: 7px;
        padding: 10px 14px;
        background: #2563eb;
        color: white;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
    }

    .participant-btn:hover {
        opacity: 0.88;
        color: white;
    }

    .participant-danger {
        background: #dc2626;
    }

    .participant-table-wrap {
        overflow-x: auto;
    }

    .participant-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 400px;
    }

    .participant-table th,
    .participant-table td {
        padding: 13px 12px;
        border-bottom: 1px solid #e5eaf1;
        text-align: left;
        font-size: 14px;
    }

    .participant-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
    }

    .participant-table tbody tr:hover {
        background: #f8fafc;
    }

    .participant-success {
        color: #15803d;
        background: #dcfce7;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 15px;
    }

    .participant-error {
        color: #dc2626;
        background: #fee2e2;
        padding: 12px;
        border-radius: 7px;
        margin-bottom: 15px;
    }

    @media(max-width: 700px) {
        .participant-panel {
            padding: 18px;
        }
    }
</style>

<div class="participant-container">

    {{-- FORM TAMBAH PESERTA --}}
    <div class="participant-panel">

        <div class="mb-4">
            <h2>Manajemen Peserta</h2>
            <p>Kelola data petugas yang akan mengikuti kuis CAT 1904.</p>
        </div>

        {{-- NOTIFIKASI SUKSES --}}
        @if(session('success'))
            <div class="participant-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- NOTIFIKASI ERROR --}}
        @if($errors->any())
            <div class="participant-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <h3>Tambah Peserta</h3>

        <form method="POST" action="{{ route('admin.participants.store') }}">
            @csrf

            <div class="mb-3">
                <input
                    type="text"
                    name="name"
                    placeholder="Nama lengkap peserta"
                    value="{{ old('name') }}"
                    maxlength="120"
                    required
                >
            </div>

            <button type="submit" class="participant-btn">
                + Simpan Peserta
            </button>

        </form>

    </div>

    {{-- DAFTAR PESERTA --}}
    <div class="participant-panel">

        <div class="mb-4">
            <h3>Daftar Peserta</h3>
            <p>Data petugas yang terdaftar dalam sistem kuis CAT.</p>
        </div>

        <div class="participant-table-wrap">

            <table class="participant-table">

                <thead>
                    <tr>
                        <th style="width:70px;">No.</th>
                        <th>Nama Peserta</th>
                        <th style="width:130px;">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($participants as $participant)

                        <tr>

                            <td>
                                {{ $participants->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $participant->name }}</strong>
                            </td>

                            <td>

                                {{-- HAPUS PESERTA --}}
                                <form
                                    method="POST"
                                    action="{{ route('admin.participants.destroy', $participant) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus peserta ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="participant-btn participant-danger"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" style="text-align:center; padding:30px;">
                                Belum ada data peserta.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $participants->links() }}
        </div>

    </div>

</div>

@endsection
