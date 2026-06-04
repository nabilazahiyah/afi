<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan - AFI</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<style>
    body {
        display: flex;
        width: 100%;
        min-height: 100vh;
        background-color: #f5f6fa;
        margin: 0;
        padding: 0;
    }

    .peng-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 16px;
    }

    .peng-profile-wrap {
        text-align: center;
        padding: 24px;
    }

    .peng-foto-wrap {
        position: relative;
        display: inline-block;
        margin-bottom: 16px;
    }

    .peng-foto {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        background: linear-gradient(135deg, #4361ee, #7c3aed);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        color: white;
    }

    .peng-foto-edit {
        position: absolute;
        bottom: 0;
        right: 0;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #fff;
        border: 2px solid #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 14px;
        color: #555;
    }

    .peng-nama {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 4px;
        color: #333;
    }

    .peng-email {
        font-size: 14px;
        color: #aaa;
        margin-bottom: 0;
    }

    .peng-edit-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 12px;
        border-radius: 12px;
        background: var(--primary-main, #4361ee);
        color: white;
        font-weight: 600;
        font-size: 14px;
        border: none;
        cursor: pointer;
        margin-top: 16px;
    }

    .peng-stat-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
        border-bottom: 1px solid #f5f5f5;
        font-size: 14px;
    }

    .peng-stat-row:last-child {
        border-bottom: none;
    }

    .peng-stat-label {
        color: #666;
    }

    .peng-stat-value {
        font-weight: 700;
        color: var(--primary-main, #4361ee);
    }

    .peng-menu-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 0;
        border-bottom: 1px solid #f5f5f5;
        cursor: pointer;
        text-decoration: none;
    }

    .peng-menu-item:last-child {
        border-bottom: none;
    }

    .peng-menu-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .peng-menu-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: #f5f6fa;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #555;
    }

    .peng-menu-label {
        font-size: 14px;
        font-weight: 500;
        color: #333;
        margin: 0;
    }

    .peng-menu-right {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #aaa;
    }

    .peng-badge {
        background: #fef2f2;
        color: #ef4444;
        font-size: 12px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 99px;
    }

    .zona-berbahaya {
        background: #fff;
        border-radius: 16px;
        padding: 20px 24px;
        border: 1px solid #fecaca;
        margin-bottom: 16px;
    }

    .zona-berbahaya h6 {
        color: #ef4444;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .zona-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        border: 1px solid #fecaca;
        border-radius: 12px;
        cursor: pointer;
        text-decoration: none;
    }

    .zona-label {
        font-size: 14px;
        font-weight: 600;
        color: #ef4444;
        margin: 0;
    }

    .zona-sub {
        font-size: 12px;
        color: #aaa;
        margin: 8px 0 0 0;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body>

    @include('components.sidebar')

    <div id="main-content">

        @include('components.header')

        <div class="container-fluid" style="padding: 24px; max-width: 680px;">

            {{-- Judul --}}
            <div class="mb-4">
                <h4 class="fw-bold mb-1">Pengaturan</h4>
                <p style="color:#aaa; font-size:14px; margin:0;">Kelola akun dan preferensi aplikasi Anda</p>
            </div>

            {{-- Alert sukses/error --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif
            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- Profile Card --}}
            <div class="peng-card">
                <div class="peng-profile-wrap">
                    <div class="peng-foto-wrap">
                        @if(Auth::user()->foto)
                            <img src="{{ asset(Auth::user()->foto) }}"
                                 alt="Foto Profil"
                                 class="peng-foto"
                                 id="previewFoto">
                        @else
                            <div class="peng-foto" id="previewFoto">
                                <i class="bi bi-person"></i>
                            </div>
                        @endif
                        <div class="peng-foto-edit" onclick="document.getElementById('inputFoto').click()">
                            <i class="bi bi-camera"></i>
                        </div>
                    </div>
                    <p class="peng-nama">{{ Auth::user()->nama_lengkap }}</p>
                    <p class="peng-email">{{ Auth::user()->email }}</p>

                    <button class="peng-edit-btn" onclick="bukaModalEditProfile()">
                        <i class="bi bi-pencil-square"></i> Edit Profile
                    </button>
                </div>
            </div>

            <div class="peng-card">
                <h6 class="fw-bold mb-3">Statistik Akun</h6>
                <div class="peng-stat-row">
                    <span class="peng-stat-label">Total Transaksi</span>
                    <span class="peng-stat-value">{{ number_format($totalTrx, 0, ',', '.') }}</span>
                </div>
                <div class="peng-stat-row">
                    <span class="peng-stat-label">Dompet Aktif</span>
                    <span class="peng-stat-value">{{ $dompetAktif }}</span>
                </div>
                <div class="peng-stat-row">
                    <span class="peng-stat-label">Target Berjalan</span>
                    <span class="peng-stat-value">{{ $targetBerjalan }}</span>
                </div>
                <div class="peng-stat-row">
                    <span class="peng-stat-label">Anggota Sejak</span>
                    <span class="peng-stat-value">{{ $anggotaSejak }}</span>
                </div>
            </div>

            <div class="peng-card">
                <h6 class="fw-bold mb-3">Akun</h6>

                <a class="peng-menu-item" onclick="bukaModalEditProfile()">
                    <div class="peng-menu-left">
                        <div class="peng-menu-icon">
                            <i class="bi bi-person"></i>
                        </div>
                        <p class="peng-menu-label">Edit Profile</p>
                    </div>
                    <div class="peng-menu-right">
                        <i class="bi bi-chevron-right"></i>
                    </div>
                </a>

                <a class="peng-menu-item" onclick="bukaModalPassword()">
                    <div class="peng-menu-left">
                        <div class="peng-menu-icon">
                            <i class="bi bi-shield-lock"></i>
                        </div>
                        <p class="peng-menu-label">Keamanan & Password</p>
                    </div>
                    <div class="peng-menu-right">
                        <i class="bi bi-chevron-right"></i>
                    </div>
                </a>
            </div>

            <div class="peng-card">
                <h6 class="fw-bold mb-3">Lainnya</h6>
                <a href="#" class="peng-menu-item">
                    <div class="peng-menu-left">
                        <div class="peng-menu-icon">
                            <i class="bi bi-question-circle"></i>
                        </div>
                        <p class="peng-menu-label">Bantuan & Dukungan</p>
                    </div>
                    <div class="peng-menu-right">
                        <i class="bi bi-chevron-right"></i>
                    </div>
                </a>
            </div>

            {{-- Zona Berbahaya --}}
            <div class="zona-berbahaya">
                <h6>Zona Berbahaya</h6>
                <form action="{{ route('pengaturan.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="zona-item w-100" style="background:none; border:1px solid #fecaca; text-align:left;">
                        <i class="bi bi-box-arrow-right" style="color:#ef4444; font-size:18px;"></i>
                        <div>
                            <p class="zona-label">Keluar dari Akun</p>
                        </div>
                    </button>
                </form>
                <p class="zona-sub">Anda akan keluar dari akun dan perlu login kembali untuk mengakses aplikasi</p>
            </div>

        </div>
    </div>

    <div class="modal-overlay" id="modalEditProfile" onclick="closeModalEditProfile(event)">
        <div class="modal-box">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Edit Profile</h5>
                <button onclick="document.getElementById('modalEditProfile').classList.remove('show')"
                        style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form action="{{ route('pengaturan.profile') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Preview foto --}}
                <div class="text-center mb-4">
                    <div class="peng-foto-wrap d-inline-block">
                        @if(Auth::user()->foto)
                            <img src="{{ asset(Auth::user()->foto) }}"
                                 alt="Foto"
                                 id="modalPreviewFoto"
                                 style="width:90px; height:90px; border-radius:50%; object-fit:cover;">
                        @else
                            <div id="modalPreviewFoto"
                                 style="width:90px; height:90px; border-radius:50%; background:linear-gradient(135deg,#4361ee,#7c3aed); display:flex; align-items:center; justify-content:center;">
                                <i class="bi bi-person" style="font-size:36px; color:white;"></i>
                            </div>
                        @endif
                        <div class="peng-foto-edit" onclick="document.getElementById('inputFoto').click()">
                            <i class="bi bi-camera"></i>
                        </div>
                    </div>
                    <input type="file" name="foto" id="inputFoto" style="display:none;"
                           accept="image/*" onchange="previewFoto(this)">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control modal-input"
                           value="{{ Auth::user()->nama_lengkap }}">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="text" class="form-control modal-input"
                           value="{{ Auth::user()->email }}" disabled
                           style="opacity:0.6;">
                </div>

                <button type="submit" class="btn w-100 fw-semibold"
                        style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding:12px;">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

    <div class="modal-overlay" id="modalPassword" onclick="closeModalPassword(event)">
        <div class="modal-box">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Keamanan & Password</h5>
                <button onclick="document.getElementById('modalPassword').classList.remove('show')"
                        style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form action="{{ route('pengaturan.password') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Lama</label>
                    <input type="password" name="password_lama" class="form-control modal-input"
                           placeholder="Masukkan password lama">
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password Baru</label>
                    <input type="password" name="password_baru" class="form-control modal-input"
                           placeholder="Minimal 8 karakter">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="password_baru_confirmation" class="form-control modal-input"
                           placeholder="Ulangi password baru">
                </div>

                <button type="submit" class="btn w-100 fw-semibold"
                        style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding:12px;">
                    Ubah Password
                </button>
            </form>
        </div>
    </div>

    <script src="{{ asset('js/global.js') }}"></script>

</body>

<script>
    function bukaModalEditProfile() {
        document.getElementById('modalEditProfile').classList.add('show');
    }

    function closeModalEditProfile(event) {
        if (event.target === document.getElementById('modalEditProfile')) {
            document.getElementById('modalEditProfile').classList.remove('show');
        }
    }

    function bukaModalPassword() {
        document.getElementById('modalPassword').classList.add('show');
    }

    function closeModalPassword(event) {
        if (event.target === document.getElementById('modalPassword')) {
            document.getElementById('modalPassword').classList.remove('show');
        }
    }

    function previewFoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('modalPreviewFoto');
                if (preview.tagName === 'IMG') {
                    preview.src = e.target.result;
                } else {
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.id  = 'modalPreviewFoto';
                    img.style = 'width:90px; height:90px; border-radius:50%; object-fit:cover;';
                    preview.replaceWith(img);
                }
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        fetch('/notifikasi')
            .then(res => res.json())
            .then(data => {
                const badge = document.getElementById('notifBadgeMenu');
                if (badge && data.length > 0) {
                    badge.innerHTML = `<span class="peng-badge">${data.length}</span> <i class="bi bi-chevron-right"></i>`;
                } else if (badge) {
                    badge.innerHTML = '<i class="bi bi-chevron-right"></i>';
                }
            });
    });
</script>

</html>