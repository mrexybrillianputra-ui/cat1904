@extends('layouts.app')

@section('title', 'Manajemen Peserta')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manajemen Peserta</h2>
            <p class="text-secondary mb-0">
                Kelola data peserta KUIS 1904.
            </p>
        </div>

        <div class="d-flex gap-2 mt-3 mt-md-0">
            <a href="{{ route('control.dashboard') }}"
               class="btn btn-outline-secondary px-4">
                <i class="bi bi-arrow-left"></i>
                Kembali ke Control Center
            </a>

            <button class="btn btn-primary px-4"
                    data-bs-toggle="modal"
                    data-bs-target="#modalTambah">
                <i class="bi bi-person-plus"></i>
                Tambah Peserta
            </button>
        </div>
    </div>

    {{-- NOTIFIKASI SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- NOTIFIKASI ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3">
                <div class="text-secondary small">Total Peserta</div>
                <h3 class="fw-bold mb-0">
                    {{ $participants->total() }}
                </h3>
            </div>
        </div>
    </div>

    {{-- TABEL PESERTA --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            {{-- PENCARIAN --}}
            <form method="GET"
                  action="{{ route('control.participants.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-6">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama peserta..."
                           value="{{ $search }}">
                </div>

                <div class="col-auto">
                    <button class="btn btn-outline-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('control.participants.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            {{-- TABEL --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="60">No.</th>
                            <th>Nama Peserta</th>
                            <th width="160">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($participants as $index => $participant)
                            <tr>
                                <td>
                                    {{ $participants->firstItem() + $index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $participant->name }}
                                </td>

                                <td>
                                    <div class="d-flex gap-1 flex-wrap">

                                        {{-- EDIT --}}
                                        <button type="button"
                                                class="btn btn-sm btn-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#edit{{ $participant->id }}">
                                            <i class="bi bi-pencil"></i> Edit
                                        </button>

                                        {{-- HAPUS --}}
                                        <form method="POST"
                                              action="{{ route('control.participants.destroy', $participant) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus peserta ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            {{-- MODAL EDIT --}}
                            <div class="modal fade"
                                 id="edit{{ $participant->id }}"
                                 tabindex="-1">

                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">

                                        <form method="POST"
                                              action="{{ route('control.participants.update', $participant) }}">
                                            @csrf
                                            @method('PUT')

                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">
                                                    Edit Peserta
                                                </h5>

                                                <button type="button"
                                                        class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">
                                                        Nama Peserta
                                                    </label>

                                                    <input type="text"
                                                           name="name"
                                                           class="form-control"
                                                           value="{{ $participant->name }}"
                                                           maxlength="120"
                                                           required>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button"
                                                        class="btn btn-light"
                                                        data-bs-dismiss="modal">
                                                    Batal
                                                </button>

                                                <button type="submit"
                                                        class="btn btn-primary">
                                                    Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="3"
                                    class="text-center py-5 text-secondary">
                                    <i class="bi bi-people fs-1 d-block mb-2"></i>
                                    Belum ada data peserta.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $participants->links() }}
            </div>

        </div>
    </div>

</div>

{{-- MODAL TAMBAH --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <form method="POST"
                  action="{{ route('control.participants.store') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-bold">
                        <i class="bi bi-person-plus text-primary"></i>
                        Tambah Peserta
                    </h5>

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               maxlength="120"
                               placeholder="Masukkan nama peserta"
                               value="{{ old('name') }}"
                               required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button"
                            class="btn btn-light"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-primary">
                        <i class="bi bi-check-circle"></i>
                        Simpan Peserta
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
