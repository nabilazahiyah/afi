<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - AFI</title>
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
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body>

    @include('components.sidebar')

    <div id="main-content">
        @include('components.header')

        <div class="container-fluid" style="padding: 24px;">

            <h1 style="color: var(--primary-main)">
                Halo, <span style="text-transform: uppercase;">{{ Auth::user()->nama_lengkap }}</span>!
            </h1>

            <div class="d-flex gap-2 mb-3">
                <button class="carousel-btn" onclick="document.getElementById('carouselPrev').click()">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <button class="carousel-btn" onclick="document.getElementById('carouselNext').click()">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

            <div class="mb-3">
                <div id="carouselRekening" class="carousel slide" data-bs-ride="false">
                    <div class="carousel-inner">
                        @foreach($rekening->chunk(4) as $chunkIndex => $chunk)
                        <div class="carousel-item {{ $chunkIndex === 0 ? 'active' : '' }}">
                            <div class="d-flex gap-3">
                                @foreach($chunk as $rek)
                                <div class="card-rekening flex-fill" data-color="{{ $rek->color ?? '#4361ee' }}">
                                    <i class="bi bi-wallet2 mb-3" style="font-size: 20px;"></i>
                                    <p class="rekening-label">{{ $rek->wallet_name }} - {{ $rek->account_name }}</p>
                                    <p class="rekening-amount">Rp{{ number_format($rek->balance, 0, ',', '.') }}</p>
                                    <a href="#" class="trx-link" onclick="bukaModalRekening('{{ $rek->_id }}'); return false;">
                                        Lihat riwayat transaksi
                                    </a>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <button id="carouselPrev" class="carousel-control-prev" data-bs-target="#carouselRekening" data-bs-slide="prev" style="display:none;"></button>
                    <button id="carouselNext" class="carousel-control-next" data-bs-target="#carouselRekening" data-bs-slide="next" style="display:none;"></button>
                </div>
            </div>

            <div style="background: #fff; border-radius: 16px; padding: 24px;">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Riwayat</h5>
                </div>

                @forelse($transaksi as $trx)
                @php
    $isPemasukan   = $trx->tipe === 'pemasukan';
    $nama          = $isPemasukan ? $trx->income_name : $trx->expense_name;
    $namaKategori  = $trx->kategori->category_name ?? '-'; // ganti jadi $namaKategori
    $rekeningNama  = $trx->rekening->account_name ?? '-';
    $tanggal       = \Carbon\Carbon::parse($trx->created_at)->format('d M Y');
    $ikonBgClass   = $isPemasukan ? 'bg-pemasukan' : 'bg-pengeluaran';
    $ikonClass     = $isPemasukan ? 'bi-arrow-down-left' : 'bi-arrow-up-right';
    $nominalClass  = $isPemasukan ? 'nominal-masuk' : 'nominal-keluar';
    $nominalPrefix = $isPemasukan ? '+' : '-';
@endphp

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="trx-icon-wrap {{ $ikonBgClass }}">
                            <i class="bi {{ $ikonClass }} {{ $nominalClass }}" style="font-size:18px;"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-semibold" style="font-size:14px;">{{ $nama }}</p>
                            <p class="mb-0 trx-sub-info">{{ $namaKategori }} · {{ $rekeningNama }} · {{ $tanggal }}</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="fw-bold trx-nominal {{ $nominalClass }}">
                            {{ $nominalPrefix }}Rp{{ number_format($trx->amount, 0, ',', '.') }}
                        </span>
                        <button onclick="bukaModalEdit('{{ $trx->tipe }}', '{{ $trx->_id }}')"
                                style="background:none; border:none; color:#aaa; cursor:pointer; font-size:16px; padding:4px;">
                            <i class="bi bi-pencil"></i>
                        </button>
                    </div>
                </div>

                @if(!$loop->last)
                <hr style="border-color: #f5f5f5; margin: 8px 0;">
                @endif

                @empty
                <p style="color: #aaa; text-align: center; font-size: 14px;">Belum ada transaksi</p>
                @endforelse
            </div>

        </div>
    </div>

    {{-- FAB --}}
    <div class="fab-container">
        <div class="fab-options" id="fabOptions">
            <div class="fab-option-item">
                <span class="fab-label">Tambah Dompet</span>
                <a href="#" class="fab-option-btn" onclick="bukaModalDompet(); return false;">
                    <i class="bi bi-wallet2"></i>
                </a>
            </div>
            <div class="fab-option-item">
                <span class="fab-label">Tambah Transaksi</span>
                <a href="#" class="fab-option-btn" onclick="bukaModalTransaksi(); return false;">
                    <i class="bi bi-arrow-left-right"></i>
                </a>
            </div>
            <div class="fab-option-item">
                <span class="fab-label">Tambah Target</span>
                <a href="#" class="fab-option-btn" onclick="bukaModalTambahTarget(); return false;">
                    <i class="bi bi-bullseye"></i>
                </a>
            </div>
        </div>
        <button class="fab-main" id="fabMain" onclick="toggleFab()">
            <i class="bi bi-plus" id="fabIcon"></i>
        </button>
    </div>

    @include('components.modal-tambah-dompet')
    @include('components.modal-tambah-target', ['wishlist' => $wishlist])
    @include('components.modal-detail-rekening')
    @include('components.modal-edit-transaksi', ['rekening' => $rekening, 'kategori' => $kategori])
    @include('components.modal-tambah-transaksi', [
    'rekening' => $rekening,
    'kategori' => $kategori,
    'wishlist' => $wishlist
])

<script src="{{ asset('js/dashboard.js') }}"></script>
<script src="{{ asset('js/global.js') }}"></script>

</body>

</html>