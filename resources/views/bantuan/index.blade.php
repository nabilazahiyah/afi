<!DOCTYPE html>
<html lang="en">
<head>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bantuan & Dukungan - AFI</title>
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
    }

    .help-header-section {
        text-align: center;
        padding: 40px 0 24px 0;
    }

    .help-title {
        font-size: 2rem;
        font-weight: 800;
        color: #0f172a;
    }

    .help-subtitle {
        color: #64748b;
        font-size: 15px;
    }

    .search-container {
        max-width: 600px;
        margin: 0 auto 40px auto;
        position: relative;
    }

    .search-container input {
        width: 100%;
        padding: 14px 20px 14px 45px;
        border: none;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        font-size: 14px;
        outline: none;
    }

    .search-container i {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .contact-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
        height: 100%;
    }

    .contact-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 16px;
    }

    .faq-card {
        background: #fff;
        border-radius: 16px;
        padding: 24px;
        margin-top: 24px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.02);
    }

    .accordion-item {
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        margin-bottom: 12px;
        overflow: hidden;
    }

    .accordion-button:not(.collapsed) {
        background-color: #f8fafc;
        color: #4361ee;
        box-shadow: none;
    }

    .accordion-button {
        font-weight: 600;
        font-size: 14px;
        padding: 18px;
    }

    .operasional-card {
        background: #4361ee;
        color: white;
        border-radius: 16px;
        padding: 24px;
        margin-top: 24px;
    }
</style>

<body>

    @include('components.sidebar')

    <div id="main-content" style="flex: 1;">
        @include('components.header')

        <div class="container" style="max-width: 900px; padding: 24px;">
            
            {{-- Header Text --}}
            <div class="help-header-section">
                <h2 class="help-title">Bantuan & Dukungan</h2>
                <p class="help-subtitle">Kami siap membantu Anda. Cari jawaban atau hubungi kami langsung.</p>
            </div>

            {{-- FAQ Section --}}
            <div class="faq-card">
                <h5 class="fw-bold mb-4" style="font-size: 18px;">Pertanyaan Umum (FAQ)</h5>
                
                <div class="accordion" id="accordionFaq">
    @foreach($faqs as $index => $faq)
    <div class="accordion-item faq-item">
        <h2 class="accordion-header" id="heading-{{ $index }}">
            <button class="accordion-button {{ $index == 0 ? '' : 'collapsed' }}" 
                    type="button" 
                    data-bs-toggle="collapse" 
                    data-bs-target="#faq-{{ $index }}" 
                    aria-expanded="{{ $index == 0 ? 'true' : 'false' }}" 
                    aria-controls="faq-{{ $index }}">
                {{ $faq['pertanyaan'] }}
            </button>
        </h2>
        
        <div id="faq-{{ $index }}" 
             class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" 
             aria-labelledby="heading-{{ $index }}" 
             data-bs-parent="#accordionFaq">
            <div class="accordion-body" style="font-size: 14px; color: #475569; line-height: 1.6;">
                {{ $faq['jawaban'] }}
            </div>
        </div>
    </div>
    @endforeach
</div>
            </div>

            {{-- Jam Operasional --}}
            <div class="operasional-card">
                <h5 class="fw-bold mb-3" style="font-size: 16px;">Jam Operasional</h5>
                <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 14px; opacity: 0.9;">
                    <span>Senin - Jumat</span>
                    <span class="fw-bold">08:00 - 20:00</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mb-2" style="font-size: 14px; opacity: 0.9;">
                    <span>Sabtu</span>
                    <span class="fw-bold">09:00 - 17:00</span>
                </div>
                <div class="d-flex justify-content-between align-items-center" style="font-size: 14px; opacity: 0.9;">
                    <span>Minggu</span>
                    <span class="fw-bold">Tutup</span>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    {{-- Fitur Real-time Search FAQ --}}
    {{-- Ganti script pencarian paling bawah dengan ini --}}
<script>
    document.getElementById('faqSearch').addEventListener('input', function() {
        let filter = this.value.toLowerCase();
        let faqItems = document.querySelectorAll('.faq-item');

        faqItems.forEach(function(item) {
            // Ambil teks hanya dari tombol pertanyaan (bukan dari seluruh card termasuk jawaban)
            let buttonText = item.querySelector('.accordion-button').innerText.toLowerCase();
            
            if (buttonText.includes(filter)) {
                item.style.setProperty('display', '', 'important');
            } else {
                item.style.setProperty('display', 'none', 'important');
                
                // Opsional: Tutup accordion otomatis jika item tersebut disembunyikan saat mengetik
                let collapseElement = item.querySelector('.accordion-collapse');
                if (collapseElement.classList.contains('show')) {
                    collapseElement.classList.remove('show');
                    item.querySelector('.accordion-button').classList.add('collapsed');
                }
            }
        });
    });

    document.querySelectorAll('.accordion-button').forEach(btn => {
    btn.addEventListener('click', () => {
        console.log('clicked');
    });
});

document.querySelectorAll('.accordion-collapse').forEach(el => {
    el.addEventListener('shown.bs.collapse', () => {
        console.log('opened');
    });

    el.addEventListener('hidden.bs.collapse', () => {
        console.log('closed');
    });
});
</script>
</body>
</html>