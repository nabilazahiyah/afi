<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaksi - AFI</title>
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

    .summary-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .summary-label {
        font-size: 13px;
        color: #888;
        margin-bottom: 6px;
    }

    .summary-amount-green {
        font-size: 1.5rem;
        font-weight: 700;
        color: #16a34a;
    }

    .summary-amount-red {
        font-size: 1.5rem;
        font-weight: 700;
        color: #dc2626;
    }

    .summary-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        color: white;
    }

    .filter-bar {
        background: #fff;
        border-radius: 16px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .filter-search {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #f5f6fa;
        border-radius: 10px;
        padding: 8px 14px;
        flex: 1;
        min-width: 200px;
    }

    .filter-search input {
        border: none;
        background: transparent;
        outline: none;
        font-size: 14px;
        width: 100%;
    }

    .filter-btn {
        padding: 8px 20px;
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        background: #fff;
        font-size: 14px;
        font-weight: 500;
        color: #555;
        cursor: pointer;
        transition: all 0.15s;
    }

    .filter-btn.active {
        background: var(--primary-main, #4361ee);
        color: #fff;
        border-color: var(--primary-main, #4361ee);
    }

    .trx-list-card {
        background: #fff;
        border-radius: 16px;
        padding: 8px 0;
    }

    .trx-list-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px;
        transition: background 0.1s;
        cursor: pointer;
    }

    .trx-list-item:hover {
        background: #f9f9ff;
    }

    .trx-list-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .trx-list-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    flex-shrink: 0;
}

    .trx-list-nama {
        font-size: 14px;
        font-weight: 600;
        margin: 0;
        color: #333;
    }

    .trx-list-sub {
        font-size: 12px;
        color: #aaa;
        margin: 0;
    }

    .trx-list-right {
        text-align: right;
    }

    .trx-list-nominal {
        font-size: 15px;
        font-weight: 700;
    }

    .trx-list-tanggal {
        font-size: 12px;
        color: #aaa;
    }

    .btn-tambah-trx {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 20px;
        border-radius: 10px;
        border: none;
        background: var(--primary-main, #4361ee);
        color: white;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body>

    @include('components.sidebar')

    <div id="main-content">

        @include('components.header')

        <div class="container-fluid" style="padding: 24px;">

            <h4 class="fw-bold mb-4">Transaksi</h4>

            {{-- Summary --}}
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="summary-card">
                        <div>
                            <p class="summary-label">Total Pemasukan</p>
                            <p class="summary-amount-green mb-0">
                                Rp{{ number_format($totalPemasukan, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="summary-icon" style="background:#16a34a;">
                            <i class="bi bi-graph-up-arrow"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="summary-card">
                        <div>
                            <p class="summary-label">Total Pengeluaran</p>
                            <p class="summary-amount-red mb-0">
                                Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="summary-icon" style="background:#f97316;">
                            <i class="bi bi-graph-down-arrow"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Filter Bar --}}
            <div class="filter-bar mb-4">
                <div class="filter-search">
                    <i class="bi bi-search" style="color:#aaa;"></i>
                    <input type="text" id="searchInput" placeholder="Cari transaksi..."
                           oninput="filterTransaksi()">
                </div>
                <button class="filter-btn active" onclick="setFilter('semua', this)">Semua</button>
                <button class="filter-btn" onclick="setFilter('pemasukan', this)">Pemasukan</button>
                <button class="filter-btn" onclick="setFilter('pengeluaran', this)">Pengeluaran</button>
                <button class="btn-tambah-trx" onclick="bukaModalTransaksi()">
                    <i class="bi bi-plus"></i> Tambah Transaksi
                </button>
            </div>

            {{-- List Transaksi --}}
            <div class="trx-list-card" id="trxListContainer">
                @forelse($transaksi as $trx)
                @php
    $isPemasukan   = $trx->tipe === 'pemasukan';
    $nama          = $isPemasukan ? $trx->income_name : $trx->expense_name;
    $namaKategori  = $trx->kategori->category_name ?? '-';
    $rekeningNama  = $trx->rekening->account_name ?? '-';
    $tanggal       = \Carbon\Carbon::parse($trx->created_at)->format('d M Y');
    $nominalPrefix = $isPemasukan ? '+' : '-';
    $nominalClass  = $isPemasukan ? 'nominal-masuk' : 'nominal-keluar';
    $iconBgClass   = $isPemasukan ? 'bg-pemasukan' : 'bg-pengeluaran';
    $iconClass     = $isPemasukan ? 'bi-arrow-down-left' : 'bi-arrow-up-right';
    $iconColorClass = $isPemasukan ? 'nominal-masuk' : 'nominal-keluar';
@endphp

                <div class="trx-list-item"
                     data-tipe="{{ $trx->tipe }}"
                     data-nama="{{ strtolower($nama) }}"
                     data-kategori="{{ strtolower($namaKategori) }}"
                     onclick="bukaModalEdit('{{ $trx->tipe }}', '{{ $trx->_id }}')">
                    <div class="trx-list-left">
                        <div class="trx-list-icon {{ $iconBgClass }}">
                            <i class="bi {{ $iconClass }} {{ $iconColorClass }}"></i>
                        </div>
                        <div>
                            <p class="trx-list-nama">{{ $nama }}</p>
                            <p class="trx-list-sub">{{ $namaKategori }} &bull; {{ $rekeningNama }}</p>
                        </div>
                    </div>
                    <div class="trx-list-right">
                        <p class="trx-list-nominal mb-0 {{ $nominalClass }}">
                        {{ $nominalPrefix }}Rp{{ number_format($trx->amount, 0, ',', '.') }}
                    </p>
                        <p class="trx-list-tanggal mb-0">{{ $tanggal }}</p>
                    </div>
                </div>

                @if(!$loop->last)
                <hr style="margin: 0 20px; border-color: #f5f5f5;">
                @endif

                @empty
                <p style="text-align:center; color:#aaa; padding: 32px; font-size:14px;">
                    Belum ada transaksi
                </p>
                @endforelse
            </div>

        </div>
    </div>

    @include('components.modal-tambah-transaksi', [
        'rekening' => $rekening,
        'kategori' => $kategori,
        'wishlist' => $wishlist
    ])
    @include('components.modal-edit-transaksi', [
        'rekening' => $rekening,
        'kategori' => $kategori
    ])

    <script src="{{ asset('js/global.js') }}"></script>

</body>

<script>
    let filterAktif = 'semua';

    function setFilter(tipe, btn) {
        filterAktif = tipe;
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        filterTransaksi();
    }

    function filterTransaksi() {
        const keyword = document.getElementById('searchInput').value.toLowerCase();
        const items   = document.querySelectorAll('.trx-list-item');

        items.forEach(function(item) {
            const tipe     = item.getAttribute('data-tipe');
            const nama     = item.getAttribute('data-nama');
            const kategori = item.getAttribute('data-kategori');

            const matchFilter  = filterAktif === 'semua' || tipe === filterAktif;
            const matchKeyword = nama.includes(keyword) || kategori.includes(keyword);

            item.style.display = (matchFilter && matchKeyword) ? '' : 'none';
        });
    }

    function bukaModalTransaksi() {
        document.getElementById('modalTransaksi').classList.add('show');
        filterKategori('pemasukan');
    }

    function closeModalTransaksi(event) {
        if (event.target === document.getElementById('modalTransaksi')) {
            document.getElementById('modalTransaksi').classList.remove('show');
        }
    }

    function bukaModalEdit(jenis, id) {
        fetch('/transaksi/' + jenis + '/' + id)
            .then(res => res.json())
            .then(data => {
                document.getElementById('formEditTransaksi').action  = '/transaksi/' + jenis + '/' + id;
                document.getElementById('formHapusTransaksi').action = '/transaksi/' + jenis + '/' + id;

                const nama = jenis === 'pemasukan' ? data.income_name : data.expense_name;
                document.getElementById('editNama').value      = nama;
                document.getElementById('editAmount').value    = data.amount;
                document.getElementById('editAccountId').value = data.account_id;

                document.querySelectorAll('#modalEditTransaksi input[name="jenis"]').forEach(function(radio) {
                    radio.checked = radio.value === jenis;
                });

                filterKategoriEdit(jenis);
                document.getElementById('editKategori').value = data.cat_id;
                document.getElementById('modalEditTransaksi').classList.add('show');
            });
    }

    function closeModalEdit(event) {
        if (event.target === document.getElementById('modalEditTransaksi')) {
            document.getElementById('modalEditTransaksi').classList.remove('show');
        }
    }

    function filterKategori(jenis) {
        const select  = document.getElementById('selectKategori');
        const options = select.querySelectorAll('option[data-type]');
        const type    = jenis === 'pemasukan' ? 'income' : 'expense';
        options.forEach(function(opt) {
            opt.style.display = opt.getAttribute('data-type') === type ? '' : 'none';
            if (opt.selected && opt.getAttribute('data-type') !== type) select.value = '';
        });
    }

    function filterKategoriEdit(jenis) {
        const select  = document.getElementById('editKategori');
        const options = select.querySelectorAll('option[data-type]');
        const type    = jenis === 'pemasukan' ? 'income' : 'expense';
        options.forEach(function(opt) {
            opt.style.display = opt.getAttribute('data-type') === type ? '' : 'none';
            if (opt.selected && opt.getAttribute('data-type') !== type) select.value = '';
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const btnHapus = document.getElementById('btnHapusTransaksi');
        if (btnHapus) {
            btnHapus.addEventListener('click', function() {
                if (confirm('Yakin mau hapus transaksi ini?')) {
                    document.getElementById('formHapusTransaksi').submit();
                }
            });
        }
    });
</script>

</html>