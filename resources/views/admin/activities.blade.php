@extends('layouts.app')

@section('title', 'Kelola Kegiatan')

@section('content')

<div class="container-fluid">

    {{-- TOMBOL KEMBALI --}}
    <div class="mb-4">
        <a href="{{ route('admin.dashboard') }}"
           class="btn btn-outline-primary">
            ← Kembali ke Dashboard Admin
        </a>
    </div>

    {{-- JUDUL --}}
    <h1 class="fw-bold mb-3">Kegiatan & Kode Akses</h1>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- TAMBAH KEGIATAN --}}
    <div class="card p-4 mb-4">
        <h5 class="fw-bold mb-3">Tambah Kegiatan</h5>

        <form method="POST" action="{{ route('admin.activity.store') }}">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <input class="form-control"
                           name="name"
                           placeholder="Nama kegiatan"
                           required>
                </div>

                <div class="col-md-6">
                    <input class="form-control"
                           name="access_code"
                           placeholder="Kode akses unik"
                           required>
                </div>

                <div class="col-12">
                    <textarea class="form-control"
                              name="description"
                              placeholder="Deskripsi kegiatan"></textarea>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Mulai</label>
                    <input class="form-control"
                           type="datetime-local"
                           name="starts_at">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Selesai</label>
                    <input class="form-control"
                           type="datetime-local"
                           name="ends_at">
                </div>

                <div class="col-md-4 d-flex align-items-center">
                    <div class="form-check mt-3">
                        <input class="form-check-input"
                               type="checkbox"
                               name="is_active"
                               value="1"
                               checked>
                        <label class="form-check-label">
                            Aktif
                        </label>
                    </div>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        + Simpan Kegiatan
                    </button>
                </div>

            </div>
        </form>
    </div>

    {{-- DAFTAR KEGIATAN --}}
    <h5 class="fw-bold mb-3">Daftar Kegiatan</h5>

    @forelse($activities as $a)

        <div class="card p-4 mb-3">

            <form method="POST"
                  action="{{ route('admin.activity.update', $a) }}">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-5">
                        <label class="form-label">Nama Kegiatan</label>
                        <input class="form-control"
                               name="name"
                               value="{{ $a->name }}"
                               required>
                    </div>

                    <div class="col-md-5">
                        <label class="form-label">Kode Akses</label>
                        <input class="form-control"
                               name="access_code"
                               value="{{ $a->access_code }}"
                               required>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            Update
                        </button>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control"
                                  name="description">{{ $a->description }}</textarea>
                    </div>

                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_active"
                                   value="1"
                                   {{ $a->is_active ? 'checked' : '' }}>
                            <label class="form-check-label">
                                Kegiatan Aktif
                            </label>
                        </div>
                    </div>

                </div>
            </form>

            <div class="mt-3 pt-3 border-top">
                <form method="POST"
                      action="{{ route('admin.activity.delete', $a) }}"
                      onsubmit="return confirm('Yakin ingin menghapus kegiatan ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        Hapus Kegiatan
                    </button>
                </form>
            </div>

        </div>

    @empty

        <div class="alert alert-info">
            Belum ada kegiatan yang ditambahkan.
        </div>

    @endforelse

</div>

@endsection
