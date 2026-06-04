<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengeluaran Rutin - AFI</title>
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

    .rutin-summary {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .rutin-summary-label {
        font-size: 13px;
        color: #888;
        margin-bottom: 6px;
    }

    .rutin-summary-amount {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--primary-main, #4361ee);
        margin: 0;
    }

    .rutin-summary-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: var(--primary-main, #4361ee);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }

    .rutin-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .rutin-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        border: 1px solid #f0f0f0;
    }

    .rutin-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 16px;
    }

    .rutin-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
    }

    .rutin-card-actions {
        display: flex;
        gap: 8px;
    }

    .rutin-action-btn {
        background: none;
        border: none;
        cursor: pointer;
        font-size: 16px;
        padding: 2px;
    }

    .rutin-card-nama {
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 4px;
        color: #333;
    }

    .rutin-card-kategori {
        font-size: 13px;
        color: #aaa;
        margin-bottom: 16px;
    }

    .rutin-card-row {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .rutin-card-row span:first-child {
        color: #888;
    }

    .rutin-card-row span:last-child {
        font-weight: 600;
        color: #333;
    }

    .rutin-card-footer {
        border-top: 1px solid #f0f0f0;
        margin-top: 14px;
        padding-top: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #888;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body>

    @include('components.sidebar')

    <div id="main-content">

        @include('components.header')

        <div class="container-fluid" style="padding: 24px;">

            {{-- Judul --}}
            <div class="d-flex justify-content-between align-items-start mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Pengeluaran Rutin</h4>
                    <p style="color:#aaa; font-size:14px; margin:0;">Kelola pengeluaran berulang Anda</p>
                </div>
                <button class="btn fw-semibold d-flex align-items-center gap-2"
                        onclick="bukaModalTambahRutin()"
                        style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding: 10px 20px;">
                    <i class="bi bi-plus"></i> Tambah Pengeluaran
                </button>
            </div>

            {{-- Summary --}}
            <div class="rutin-summary">
                <div>
                    <p class="rutin-summary-label">Total Pengeluaran Bulanan</p>
                    <p class="rutin-summary-amount">Rp{{ number_format($totalBulanan, 0, ',', '.') }}</p>
                </div>
                <div class="rutin-summary-icon">
                    <i class="bi bi-arrow-repeat"></i>
                </div>
            </div>

            {{-- Grid Item Rutin --}}
            <div class="rutin-grid">
                @forelse($items as $item)
                @php
                    $namaKategori = $item->kategori->category_name ?? '-';
                    $now          = \Carbon\Carbon::now();
                    $dueDate      = \Carbon\Carbon::create($now->year, $now->month, $item->due_day);
                    if ($dueDate->isPast()) {
                        $dueDate = $dueDate->addMonth();
                    }
                    $dueDateStr = $dueDate->format('d M Y');
                    $frekuensi  = match($item->frequency) {
                        'Monthly'  => 'Bulanan',
                        'Weekly'   => 'Mingguan',
                        'Yearly'   => 'Tahunan',
                        'Daily'    => 'Harian',
                        default    => $item->frequency,
                    };
                @endphp

                <div class="rutin-card">
                    <div class="rutin-card-header">
                        <div class="rutin-icon" data-color="{{ $item->color ?? '#4361ee' }}">
                            {{ $item->icon ?? '💰' }}
                        </div>
                        <div class="rutin-card-actions">
                            <button class="rutin-action-btn"
                                    onclick="bukaModalEditRutin('{{ $item->_id }}')"
                                    style="color:#aaa;">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <button class="rutin-action-btn"
                                    onclick="hapusRutin('{{ $item->_id }}')"
                                    style="color:#ef4444;">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </div>
                    </div>

                    <p class="rutin-card-nama">{{ $item->item_name }}</p>
                    <p class="rutin-card-kategori">{{ $namaKategori }}</p>

                    <div class="rutin-card-row">
                        <span>Nominal</span>
                        <span>Rp{{ number_format($item->amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="rutin-card-row">
                        <span>Frekuensi</span>
                        <span>{{ $frekuensi }}</span>
                    </div>

                    <div class="rutin-card-footer">
                        <i class="bi bi-calendar3"></i>
                        <span>Jatuh tempo: {{ $dueDateStr }}</span>
                    </div>
                </div>

                @empty
                <div style="grid-column: span 2; text-align:center; padding:40px; color:#aaa;">
                    Belum ada pengeluaran rutin
                </div>
                @endforelse
            </div>

        </div>
    </div>

    @include('components.modal-tambah-rutin')
    @include('components.modal-edit-rutin')

    <script src="{{ asset('js/global.js') }}"></script>

</body>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.rutin-icon').forEach(function(el) {
            el.style.backgroundColor = el.getAttribute('data-color');
        });
    });

    function hapusRutin(id) {
        if (confirm('Yakin mau hapus item rutin ini?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '/pengeluaran-rutin/' + id;
            form.innerHTML = `
                <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]').content}">
                <input type="hidden" name="_method" value="DELETE">
            `;
            document.body.appendChild(form);
            form.submit();
        }
    }

    function bukaModalTambahRutin() {
        document.getElementById('modalTambahRutin').classList.add('show');
    }

    function closeModalTambahRutin(event) {
        if (event.target === document.getElementById('modalTambahRutin')) {
            document.getElementById('modalTambahRutin').classList.remove('show');
        }
    }

    function bukaModalEditRutin(id) {
        fetch('/pengeluaran-rutin/' + id)
            .then(res => res.json())
            .then(data => {
                document.getElementById('formEditRutin').action = '/pengeluaran-rutin/' + id;
                document.getElementById('editRutinNama').value      = data.item_name;
                document.getElementById('editRutinAmount').value    = data.amount;
                document.getElementById('editRutinFrequency').value = data.frequency;
                document.getElementById('editRutinStartDate').value = data.start_date;
                document.getElementById('editRutinEndDate').value   = data.end_date;
                document.getElementById('editRutinDueDay').value    = data.due_day;
                document.getElementById('editRutinKategori').value  = data.cat_id;
                document.getElementById('editRutinIcon').value      = data.icon;

                document.querySelectorAll('#editColorPicker input[name="color"]').forEach(function(radio) {
                    radio.checked = radio.value === data.color;
                });

                document.getElementById('editRutinIconPreview').textContent = data.icon;
                document.getElementById('modalEditRutin').classList.add('show');
            });
    }

    function closeModalEditRutin(event) {
        if (event.target === document.getElementById('modalEditRutin')) {
            document.getElementById('modalEditRutin').classList.remove('show');
        }
    }
</script>

</html>