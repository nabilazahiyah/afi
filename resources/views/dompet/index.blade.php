<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dompet - AFI</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<style>
    #main-content {
    margin-left: 260px;
    flex: 1;
    min-height: 100vh;
}
    body {
        display: flex;
        min-height: 100vh;
        background-color: #f5f6fa;
        margin: 0;
    }

    .total-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 24px;
    }

    .total-label {
        font-size: 14px;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
    }

    .total-amount {
        font-size: 2rem;
        font-weight: 700;
        color: var(--primary-main, #4361ee);
        margin-bottom: 12px;
    }

    .total-footer {
        display: flex;
        align-items: center;
        gap: 6px;
        color: #16a34a;
        font-size: 13px;
        border-top: 1px solid #f0f0f0;
        padding-top: 12px;
    }

    .dompet-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .dompet-card {
        border-radius: 16px;
        padding: 20px;
        color: white;
        min-height: 180px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        cursor: pointer;
    }

    .dompet-card-top {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .dompet-card-nama {
        font-size: 14px;
        opacity: 0.9;
        margin: 0;
    }

    .dompet-card-amount {
        font-size: 1.6rem;
        font-weight: 700;
        margin: 0;
    }

    .dompet-card-link {
        color: rgba(255,255,255,0.85);
        font-size: 13px;
        text-decoration: underline;
        cursor: pointer;
        background: none;
        border: none;
        padding: 0;
        text-align: left;
    }

    .dompet-tambah {
        border-radius: 16px;
        background: #f0f0f5;
        min-height: 180px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        cursor: pointer;
        border: 2px dashed #d0d0e0;
        transition: background 0.15s;
    }

    .dompet-tambah:hover {
        background: #e8e8f5;
    }

    .dompet-tambah-icon {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: var(--primary-main, #4361ee);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .dompet-tambah-label {
        font-size: 14px;
        font-weight: 600;
        color: #555;
    }

    .toggle-saldo {
        background: none;
        border: none;
        color: #aaa;
        font-size: 20px;
        cursor: pointer;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/global.js') }}"></script>

<body>
    @include('components.sidebar')
    <div id="main-content">

        @include('components.header')

        <div class="container-fluid" style="padding: 24px 32px;">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0">Dompet</h4>
                <button class="btn fw-semibold d-flex align-items-center gap-2"
                        onclick="bukaModalDompet()"
                        style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding: 10px 20px;">
                    <i class="bi bi-plus"></i> Tambah Dompet
                </button>
            </div>

            <div class="total-card">
                <div class="d-flex justify-content-between align-items-start">
                    <p class="total-label">Total Aset Kamu</p>
                    <button class="toggle-saldo" onclick="toggleSaldo()">
                        <i class="bi bi-eye" id="iconSaldo"></i>
                    </button>
                </div>
                <p class="total-amount" id="totalSaldo">
                    Rp{{ number_format($totalSaldo, 0, ',', '.') }}
                </p>
                <div class="total-footer">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Total aset yang dapat kamu pakai</span>
                </div>
            </div>

            <h5 class="fw-bold mb-3">Dompet Kamu</h5>
            <div class="dompet-grid">

                @foreach($rekening as $rek)
                <div class="dompet-card" data-color="{{ $rek->color ?? '#4361ee' }}">
                    <div class="dompet-card-top">
                        <div class="d-flex justify-content-between align-items-start">
                            <i class="bi bi-wallet2" style="font-size:22px;"></i>
                            <button onclick="bukaModalEditDompet('{{ $rek->_id }}')"
                            style="background:rgba(255,255,255,0.2); border:none; border-radius:8px; padding:4px 8px; color:white; cursor:pointer;">
                            <i class="bi bi-pencil" style="font-size:14px;"></i>
                        </button>
                        </div>
                    <p class="dompet-card-nama">{{ $rek->wallet_name }} – {{ $rek->account_name }}</p>
                    <p class="dompet-card-amount">Rp{{ number_format($rek->balance, 0, ',', '.') }}</p>
                    </div>
                    <button class="dompet-card-link" onclick="bukaModalRekening('{{ $rek->_id }}')">
                        Lihat riwayat transaksi
                    </button>
                </div>
            @endforeach

                <div class="dompet-tambah" onclick="bukaModalDompet()">
                    <div class="dompet-tambah-icon">
                        <i class="bi bi-plus"></i>
                    </div>
                    <span class="dompet-tambah-label">Tambah Dompet</span>
                </div>

            </div>

<h5 class="fw-bold mb-3 mt-4">Target Tabungan</h5>
<div class="dompet-grid">

    @foreach($wishlist as $goal)
    @php
        $persen   = $goal->target_amount > 0
            ? min(round(($goal->current_amount / $goal->target_amount) * 100), 100)
            : 0;
        $hariLagi = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($goal->target_date), false);
        $hariLagi = max(0, (int) \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($goal->target_date), false));

    @endphp
    <div class="target-card">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div class="target-icon" data-color="{{ $goal->color ?? '#4361ee' }}">
                <i class="bi bi-bullseye"></i>
            </div>
            <div class="d-flex gap-2">
                <button onclick="bukaModalEditTarget('{{ $goal->_id }}')"
                        style="background:none; border:none; color:#aaa; cursor:pointer; font-size:16px;">
                    <i class="bi bi-pencil-square"></i>
                </button>
                <button onclick="hapusTarget('{{ $goal->_id }}')"
                        style="background:none; border:none; color:#ef4444; cursor:pointer; font-size:16px;">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>

        <h6 class="fw-bold mb-3">{{ $goal->goal_name }}</h6>

        <div class="d-flex justify-content-between mb-1" style="font-size:14px;">
            <span style="color:#888;">Target</span>
            <span class="fw-semibold">Rp{{ number_format($goal->target_amount, 0, ',', '.') }}</span>
        </div>
        <div class="d-flex justify-content-between mb-3" style="font-size:14px;">
            <span style="color:#888;">Terkumpul</span>
            <span class="fw-semibold" style="color: var(--primary-main);">Rp{{ number_format($goal->current_amount, 0, ',', '.') }}</span>
        </div>

        <div class="d-flex justify-content-between mb-1" style="font-size:14px;">
            <span style="color:#888;">Progress</span>
            <span class="fw-semibold">{{ $persen }}%</span>
        </div>
        <div class="progress-bar-wrap">
            <div class="progress-bar-fill" data-width="{{ $persen }}" data-color="{{ $goal->color ?? '#4361ee' }}"></div>
        </div>

        <div class="d-flex align-items-center gap-2 mt-3" style="font-size:13px; color:#888;">
            <i class="bi bi-calendar3"></i>
            <span>{{ $hariLagi }} hari lagi</span>
        </div>
    </div>
    @endforeach

    <div class="dompet-tambah" onclick="bukaModalTambahTarget()">
        <div class="dompet-tambah-icon">
            <i class="bi bi-plus"></i>
        </div>
        <span class="dompet-tambah-label">Tambah Target</span>
    </div>

</div>

        </div>
    </div>

    @include('components.modal-tambah-dompet')
    @include('components.modal-detail-rekening')
    @include('components.modal-edit-dompet')
    @include('components.modal-tambah-target')
    @include('components.modal-edit-target')

</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.dompet-card').forEach(function(card) {
        const color = card.getAttribute('data-color');
        if (color) card.style.backgroundColor = color;
    });
});

let saldoVisible = true;
const saldoAsli  = document.getElementById('totalSaldo').textContent;

function toggleSaldo() {
    const el   = document.getElementById('totalSaldo');
    const icon = document.getElementById('iconSaldo');
    if (saldoVisible) {
        el.textContent = 'Rp ••••••••';
        icon.className = 'bi bi-eye-slash';
    } else {
        el.textContent = saldoAsli;
        icon.className = 'bi bi-eye';
    }
    saldoVisible = !saldoVisible;
}
</script>

</html>