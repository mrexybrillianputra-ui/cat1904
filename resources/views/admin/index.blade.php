@extends('layouts.app')

@section('title', 'Dashboard Admin - KUIS 1904')

@section('content')

<style>
    .admin-dashboard {
        max-width: 1250px;
        margin: auto;
    }

    .admin-header {
        background: linear-gradient(135deg, #173b70, #2563a6);
        color: white;
        padding: 30px;
        border-radius: 16px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .admin-header h2 {
        font-weight: 700;
        margin-bottom: 7px;
    }

    .admin-header p {
        margin: 0;
        opacity: .85;
    }

    .admin-logout {
        background: white;
        color: #173b70;
        border: none;
        border-radius: 8px;
        padding: 10px 18px;
        font-weight: 600;
        cursor: pointer;
    }

    .admin-logout:hover {
        background: #eaf1fb;
    }

    .admin-section-title {
        color: #1e3a5f;
        font-weight: 700;
        margin-bottom: 18px;
    }

    .admin-stat {
        background: white;
        border-radius: 14px;
        padding: 22px;
        box-shadow: 0 3px 15px #152b4d0d;
        height: 100%;
    }

    .admin-stat-label {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .admin-stat-value {
        color: #1e3a5f;
        font-size: 30px;
        font-weight: 700;
    }

    .admin-menu {
        display: block;
        background: white;
        border-radius: 14px;
        padding: 25px;
        text-decoration: none;
        color: #1e293b;
        box-shadow: 0 3px 15px #152b4d0d;
        height: 100%;
        transition: .2s;
        border: 1px solid #edf1f7;
    }

    .admin-menu:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 22px #152b4d18;
        color: #2563eb;
    }

    .admin-menu-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        background: #eaf2ff;
        margin-bottom: 16px;
    }

    .admin-menu h5 {
        font-weight: 700;
        margin-bottom: 8px;
    }

    .admin-menu p {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 0;
    }

    .admin-footer {
        text-align: center;
        color: #94a3b8;
        font-size: 13px;
        margin-top: 35px;
    }

    @media(max-width: 600px) {
        .admin-header {
            padding: 22px;
        }
    }
</style>

<div class="container-fluid admin-dashboard">

    {{-- HEADER --}}
    <div class="admin-header">
        <div>
            <h2>Dashboard Admin</h2>
            <p>Selamat datang kembali, {{ session('admin_name', 'Administrator') }}.</p>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="admin-logout">
                Keluar
            </button>
        </form>
    </div>

    {{-- STATISTIK --}}
    <h4 class="admin-section-title">Ringkasan Sistem</h4>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="admin-stat">
                <div class="admin-stat-label">Total Kegiatan</div>
                <div class="admin-stat-value">
                    {{ $activities->count() }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-stat">
                <div class="admin-stat-label">Kegiatan Aktif</div>
                <div class="admin-stat-value">
                    {{ $activities->where('is_active', 1)->count() }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="admin-stat">
                <div class="admin-stat-label">Total Kuis</div>
                <div class="admin-stat-value">
                    {{ $activities->sum('quizzes_count') }}
                </div>
            </div>
        </div>

    </div>

    {{-- MENU --}}
    <h4 class="admin-section-title">Menu Pengelolaan</h4>

    <div class="row g-3">

        <div class="col-md-6">
            <a href="{{ route('admin.activities') }}" class="admin-menu">
                <div class="admin-menu-icon">📋</div>
                <h5>Kelola Kegiatan</h5>
                <p>
                    Tambah, ubah, dan kelola kegiatan yang digunakan
                    dalam pelaksanaan kuis1904.
                </p>
            </a>
        </div>

        <div class="col-md-6">
            <a href="{{ route('admin.quizzes.index') }}" class="admin-menu">
                <div class="admin-menu-icon">📝</div>
                <h5>Manajemen Kuis</h5>
                <p>
                    Kelola daftar kuis dan pengaturan kuis
                    yang tersedia dalam setiap kegiatan.
                </p>
            </a>
        </div>

    </div>

</div>

@endsection
