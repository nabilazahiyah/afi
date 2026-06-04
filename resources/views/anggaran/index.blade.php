<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anggaran - AFI</title>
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

    .ang-summary-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr;
        gap: 16px;
        margin-bottom: 24px;
    }

    .ang-summary-main {
        background: linear-gradient(135deg, #4361ee, #7c3aed);
        border-radius: 16px;
        padding: 24px;
        color: white;
    }

    .ang-summary-main-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 16px;
    }

    .ang-summary-main-label {
        font-size: 13px;
        opacity: 0.8;
        margin-bottom: 6px;
    }

    .ang-summary-main-amount {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 16px;
    }

    .ang-progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        opacity: 0.8;
        margin-bottom: 6px;
    }

    .ang-progress-wrap {
        height: 6px;
        background: rgba(255,255,255,0.3);
        border-radius: 99px;
        overflow: hidden;
    }

    .ang-progress-fill {
        height: 100%;
        background: white;
        border-radius: 99px;
    }

    .ang-summary-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
    }

    .ang-summary-card-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        margin-bottom: 16px;
    }

    .ang-summary-card-label {
        font-size: 13px;
        color: #888;
        margin-bottom: 6px;
    }

    .ang-summary-card-amount {
        font-size: 1.5rem;
        font-weight: 700;
        color: #333;
        margin-bottom: 4px;
    }

    .ang-summary-card-sub {
        font-size: 13px;
        color: #aaa;
    }

    .ang-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .ang-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #f0f0f0;
    }

    .ang-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 12px;
    }

    .ang-card-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ang-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
    }

    .ang-card-nama {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        color: #333;
    }

    .ang-card-trx {
        font-size: 12px;
        color: #aaa;
        margin: 0;
    }

    .ang-card-persen {
        font-size: 16px;
        font-weight: 700;
        color: #333;
    }

    .ang-bar-wrap {
        height: 8px;
        background: #f0f0f0;
        border-radius: 99px;
        overflow: hidden;
        margin: 12px 0;
    }

    .ang-bar-fill {
        height: 100%;
        border-radius: 99px;
        transition: width 0.4s ease;
    }

    .ang-nominal-row {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        color: #888;
        margin-bottom: 12px;
    }

    .ang-trx-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: #aaa;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .ang-trx-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 6px;
        font-size: 13px;
    }

    .ang-trx-item-left {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #555;
    }

    .ang-trx-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--primary-main, #4361ee);
        flex-shrink: 0;
    }

    .ang-trx-item-right {
        text-align: right;
    }

    .ang-trx-nominal {
        font-weight: 600;
        color: #333;
        display: block;
    }

    .ang-trx-tanggal {
        font-size: 11px;
        color: #aaa;
    }

    .ang-card-actions {
        display: flex;
        gap: 8px;
    }

    .ang-action-btn {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 15px;
        padding: 2px;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.ang-icon').forEach(function(el) {
        el.style.backgroundColor = el.getAttribute('data-color');
    });

    document.querySelectorAll('.ang-bar-fill').forEach(function(bar) {
        bar.style.width           = bar.getAttribute('data-width') + '%';
        bar.style.backgroundColor = bar.getAttribute('data-color');
    });

    const mainBar = document.getElementById('mainProgressBar');
    if (mainBar) {
        mainBar.style.width = mainBar.getAttribute('data-width') + '%';
    }
});
</script>

<body>

    @include('components.sidebar')

    <div id="main-content">

        @include('components.header')

        <div class="container-fluid" style="padding: 24px;">

            {{-- Judul --}}
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Budget & Anggaran</h4>
                    <p style="color:#aaa; font-size:14px; margin:0;">Kelola anggaran bulanan Anda dengan mudah</p>
                </div>
                <button class="btn fw-semibold d-flex align-items-center gap-2"
                        onclick="bukaModalTambahAnggaran()"
                        style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding: 10px 20px;">
                    <i class="bi bi-plus"></i> Tambah Anggaran
                </button>
            </div>

            {{-- Summary --}}
            <div class="ang-summary-grid">

                {{-- Total Pengeluaran --}}
                <div class="ang-summary-main">
                    <div class="ang-summary-main-icon">
                        <i class="bi bi-graph-down-arrow"></i>
                    </div>
                    <p class="ang-summary-main-label">Total Pengeluaran</p>
                    <p class="ang-summary-main-amount">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</p>
                    <div class="ang-progress-label">
                        <span>Budget Progress</span>
                        <span>{{ $persenTotal }}%</span>
                    </div>
                    @php $persenStyle = $persenTotal . '%'; @endphp
                    <div class="ang-progress-wrap">
                        <div class="ang-progress-fill" id="mainProgressBar" data-width="{{ $persenTotal }}"></div>
                    </div>
                </div>

                {{-- Sisa Budget --}}
                <div class="ang-summary-card">
                    <div class="ang-summary-card-icon" style="background:#ecfdf5;">
                        <i class="bi bi-graph-up-arrow" style="color:#16a34a; font-size:22px;"></i>
                    </div>
                    <p class="ang-summary-card-label">Sisa Budget</p>
                    <p class="ang-summary-card-amount">Rp {{ number_format($sisaBudget, 0, ',', '.') }}</p>
                    <p class="ang-summary-card-sub">
                        {{ $totalBudget > 0 ? round(($sisaBudget / $totalBudget) * 100, 1) : 0 }}% tersisa
                    </p>
                </div>

                {{-- Total Budget --}}
                <div class="ang-summary-card">
                    <div class="ang-summary-card-icon" style="background:#f0f4ff;">
                        <i class="bi bi-bar-chart-fill" style="color: var(--primary-main, #4361ee); font-size:22px;"></i>
                    </div>
                    <p class="ang-summary-card-label">Total Budget</p>
                    <p class="ang-summary-card-amount">Rp {{ number_format($totalBudget, 0, ',', '.') }}</p>
                    <p class="ang-summary-card-sub">{{ $kategoriAktif }} Kategori Aktif</p>
                </div>

            </div>

            {{-- Grid Anggaran --}}
            <div class="ang-grid">
                @forelse($anggaranData as $ang)
                @php
                    $barColor = $ang->persen >= 90 ? '#ef4444' : ($ang->persen >= 70 ? '#f59e0b' : 'var(--primary-main, #4361ee)');
                @endphp

                <div class="ang-card">
                    <div class="ang-card-header">
                        <div class="ang-card-left">
                            <div class="ang-icon" data-color="{{ $ang->color ?? '#4361ee' }}">
                                {{ $ang->icon ?? '💰' }}
                            </div>
                            <div>
                                <p class="ang-card-nama">{{ $ang->kategori_nama }}</p>
                                <p class="ang-card-trx">{{ $ang->jumlah_trx }} transaksi</p>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="ang-card-persen">{{ $ang->persen }}%</span>
                            <div class="ang-card-actions">
                                <button class="ang-action-btn"
                                        onclick="bukaModalEditAnggaran('{{ $ang->_id }}')"
                                        style="color:#aaa;">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="ang-action-btn"
                                        onclick="hapusAnggaran('{{ $ang->_id }}')"
                                        style="color:#ef4444;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="ang-bar-wrap">
                        <div class="ang-bar-fill" data-width="{{ $ang->persen }}" data-color="{{ $barColor }}"></div>
                    </div>

                    <div class="ang-nominal-row">
                        <span>Rp {{ number_format($ang->terpakai, 0, ',', '.') }}</span>
                        <span>Rp {{ number_format($ang->jumlah, 0, ',', '.') }}</span>
                    </div>

                    @if($ang->trx_terakhir->count() > 0)
                    <p class="ang-trx-label">Transaksi Terakhir</p>
                    @foreach($ang->trx_terakhir as $trx)
                    <div class="ang-trx-item">
                        <div class="ang-trx-item-left">
                            <div class="ang-trx-dot"></div>
                            <span>{{ $trx->expense_name }}</span>
                        </div>
                        <div class="ang-trx-item-right">
                            <span class="ang-trx-nominal">Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                            <span class="ang-trx-tanggal">{{ \Carbon\Carbon::parse($trx->created_at)->format('M d') }}</span>
                        </div>
                    </div>
                    @endforeach
                    @endif

                </div>
                @empty
                <div style="grid-column: span 2; text-align:center; padding:40px; color:#aaa;">
                    Belum ada anggaran
                </div>
                @endforelse
            </div>

        </div>
    </div>

    @include('components.modal-tambah-anggaran')
    @include('components.modal-edit-anggaran')

    <script src="{{ asset('js/global.js') }}"></script>

</body>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.ang-icon').forEach(function(el) {
            el.style.backgroundColor = el.getAttribute('data-color');
        });

        document.querySelectorAll('.ang-bar-fill').forEach(function(bar) {
            bar.style.width           = bar.getAttribute('data-width') + '%';
            bar.style.backgroundColor = bar.getAttribute('data-color');
        });
    });

    function bukaModalTambahAnggaran() {
        document.getElementById('modalTambahAnggaran').classList.add('show');
    }

    function closeModalTambahAnggaran(event) {
        if (event.target === document.getElementById('modalTambahAnggaran')) {
            document.getElementById('modalTambahAnggaran').classList.remove('show');
        }
    }

    function bukaModalEditAnggaran(id) {
        fetch('/anggaran/' + id)
            .then(res => res.json())
            .then(data => {
                document.getElementById('formEditAnggaran').action    = '/anggaran/' + id;
                document.getElementById('editAnggaranKategori').value = data.cat_id;
                document.getElementById('editAnggaranJumlah').value   = data.jumlah;
                document.getElementById('editAnggaranFrekAngka').value = data.frekuensi_angka;
                document.getElementById('editAnggaranFrekSatuan').value = data.frekuensi_satuan;
                document.getElementById('editAnggaranIcon').value     = data.icon;
                document.getElementById('editAnggaranIconPreview').textContent = data.icon;

                document.querySelectorAll('#editAnggaranColorPicker input[name="color"]').forEach(function(radio) {
                    radio.checked = radio.value === data.color;
                });

                document.getElementById('modalEditAnggaran').classList.add('show');
            });
    }

    function closeModalEditAnggaran(event) {
        if (event.target === document.getElementById('modalEditAnggaran')) {
            document.getElementById('modalEditAnggaran').classList.remove('show');
        }
    }

    function hapusAnggaran(id) {
        if (confirm('Yakin mau hapus anggaran ini?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/anggaran/' + id;
            form.innerHTML = `
                <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                <input type="hidden" name="_method" value="DELETE">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }
</script>

</html>