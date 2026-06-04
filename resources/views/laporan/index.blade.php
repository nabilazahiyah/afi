<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - AFI</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/logo.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    .lap-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .lap-summary-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .lap-summary-label {
        font-size: 13px;
        color: #888;
        margin-bottom: 6px;
    }

    .lap-summary-amount {
        font-size: 1.4rem;
        font-weight: 700;
        margin: 0;
    }

    .lap-summary-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: white;
        flex-shrink: 0;
    }

    .lap-chart-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 16px;
    }

    .lap-chart-title {
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 20px;
        color: #333;
    }

    .filter-bar {
        background: #fff;
        border-radius: 16px;
        padding: 16px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }

    .filter-bar select {
        border: 1px solid #e0e0e0;
        border-radius: 10px;
        padding: 8px 14px;
        font-size: 14px;
        background: #f5f6fa;
        outline: none;
        cursor: pointer;
    }

    .filter-bar button {
        padding: 8px 20px;
        border-radius: 10px;
        border: none;
        background: var(--primary-main, #4361ee);
        color: white;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
    }

    .kat-bar-wrap {
        margin-bottom: 14px;
    }

    .kat-bar-header {
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .kat-bar-nama {
        font-weight: 500;
        color: #333;
    }

    .kat-bar-nominal {
        font-weight: 600;
        color: #333;
    }

    .kat-bar-track {
        height: 8px;
        background: #f0f0f0;
        border-radius: 99px;
        overflow: hidden;
    }

    .kat-bar-fill {
        height: 100%;
        background: var(--primary-main, #4361ee);
        border-radius: 99px;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<body>

    @include('components.sidebar')

    <div id="main-content">

        @include('components.header')

        <div class="container-fluid" style="padding: 24px;">

            {{-- Judul --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Laporan</h4>
                    <p style="color:#aaa; font-size:14px; margin:0;">Ringkasan keuangan kamu</p>
                </div>
            </div>

            {{-- Filter --}}
            <form method="GET" action="{{ route('laporan.index') }}">
                <div class="filter-bar">
                    <span style="font-size:14px; font-weight:600; color:#555;">Periode:</span>
                    <select name="bulan">
                        @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $namaBulan)
                        <option value="{{ $i + 1 }}" {{ $bulan == $i + 1 ? 'selected' : '' }}>
                            {{ $namaBulan }}
                        </option>
                        @endforeach
                    </select>
                    <select name="tahun">
                        @foreach($tahunList as $t)
                        <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    <button type="submit">Tampilkan</button>
                </div>
            </form>

            {{-- Summary --}}
            <div class="lap-summary-grid">
                <div class="lap-summary-card">
                    <div>
                        <p class="lap-summary-label">Total Pemasukan</p>
                        <p class="lap-summary-amount" style="color:#16a34a;">
                            Rp{{ number_format($totalPemasukan, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="lap-summary-icon" style="background:#dcfce7;">
                        <i class="bi bi-arrow-down-left" style="color:#16a34a;"></i>
                    </div>
                </div>

                <div class="lap-summary-card">
                    <div>
                        <p class="lap-summary-label">Total Pengeluaran</p>
                        <p class="lap-summary-amount" style="color:#dc2626;">
                            Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="lap-summary-icon" style="background:#fef2f2;">
                        <i class="bi bi-arrow-up-right" style="color:#dc2626;"></i>
                    </div>
                </div>

                <div class="lap-summary-card">
                    <div>
                        <p class="lap-summary-label">Total Saldo</p>
                        <p class="lap-summary-amount" style="color: var(--primary-main, #4361ee);">
                            Rp{{ number_format($totalSaldo, 0, ',', '.') }}
                        </p>
                    </div>
                    <div class="lap-summary-icon" style="background:#f0f4ff;">
                        <i class="bi bi-wallet2" style="color:var(--primary-main,#4361ee);"></i>
                    </div>
                </div>
            </div>

            <div class="lap-chart-card">
                <p class="lap-chart-title">Pemasukan vs Pengeluaran (per Bulan)</p>
                <canvas id="grafikBar" height="100" data-grafik='@json($grafikData)'></canvas>
            </div>

            <div class="lap-chart-card">
                <p class="lap-chart-title">Pengeluaran per Kategori</p>

                @php
                    $maxKat = $perKategori->max('total') ?: 1;
                @endphp

                @forelse($perKategori as $kat)
                @php
                    $persen = round(($kat['total'] / $maxKat) * 100);
                    $colors = ['#4361ee','#f97316','#22c55e','#ef4444','#a855f7','#06b6d4','#ec4899','#eab308'];
                    $warna  = $colors[$loop->index % count($colors)];
                @endphp
                <div class="kat-bar-wrap">
                    <div class="kat-bar-header">
                        <span class="kat-bar-nama">{{ $kat['nama'] }}</span>
                        <span class="kat-bar-nominal">Rp{{ number_format($kat['total'], 0, ',', '.') }}</span>
                    </div>
                    <div class="kat-bar-track">
                        <div class="kat-bar-fill" data-width="{{ $persen }}" data-color="{{ $warna }}"></div>
                    </div>
                </div>
                @empty
                <p style="text-align:center; color:#aaa; font-size:14px;">Tidak ada pengeluaran bulan ini</p>
                @endforelse
            </div>

        </div>
    </div>

    <script src="{{ asset('js/global.js') }}"></script>

</body>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.kat-bar-fill').forEach(function(bar) {
            bar.style.width           = bar.getAttribute('data-width') + '%';
            bar.style.backgroundColor = bar.getAttribute('data-color');
        });

        const canvasElement = document.getElementById('grafikBar');
        let grafikData = [];

        try {
            const rawData = canvasElement.getAttribute('data-grafik');
            console.log("Raw Data dari HTML:", rawData);
            
            grafikData = JSON.parse(rawData);
            console.log("Data Grafik Sukses Di-parse:", grafikData);
        } catch (error) {
            console.error("Gagal membaca data grafik:", error);
        }

        if (!grafikData || grafikData.length === 0) {
            console.warn("Peringatan: data grafik kosong!");
        }

        const labels      = grafikData.map(d => d.bulan || '');
        const pemasukan   = grafikData.map(d => d.pemasukan || 0);
        const pengeluaran = grafikData.map(d => d.pengeluaran || 0);
        const ctx = canvasElement.getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: pemasukan,
                        backgroundColor: '#22c55e',
                        borderRadius: 6,
                    },
                    {
                        label: 'Pengeluaran',
                        data: pengeluaran,
                        backgroundColor: '#ef4444',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return ctx.dataset.label + ': Rp' +
                                    ctx.raw.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: function(val) {
                                if (val >= 1000000) {
                                    return 'Rp' + (val / 1000000).toFixed(1) + 'jt';
                                }
                                return 'Rp' + val.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    });
</script>
</html>