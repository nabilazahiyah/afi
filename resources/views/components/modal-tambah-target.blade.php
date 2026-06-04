<div class="modal-overlay" id="modalTambahTarget" onclick="closeModalTambahTarget(event)">
    <div class="modal-box">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Tambah Target Tabungan</h5>
            <button onclick="document.getElementById('modalTambahTarget').classList.remove('show')"
                    style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('target.store') }}" method="POST" id="formTambahTarget">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Target</label>
                <input type="text" name="goal_name" id="tambahGoalNama"
                       class="form-control modal-input" placeholder="cth. Liburan ke Bali">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nominal Target</label>
                <div class="d-flex align-items-center gap-2 modal-input" style="padding: 10px 16px;">
                    <span style="color:#aaa; font-size:14px;">Rp</span>
                    <input type="number" name="target_amount" id="tambahTargetAmount"
                           oninput="hitungRekomendasi()"
                           style="border:none; outline:none; background:transparent; width:100%; font-size:14px;"
                           placeholder="cth. 10.000.000">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tabungan Saat Ini</label>
                <div class="d-flex align-items-center gap-2 modal-input" style="padding: 10px 16px;">
                    <span style="color:#aaa; font-size:14px;">Rp</span>
                    <input type="number" name="current_amount" id="tambahCurrentAmount"
                           oninput="hitungRekomendasi()"
                           style="border:none; outline:none; background:transparent; width:100%; font-size:14px;"
                           placeholder="cth. 1.000.000">
                </div>
            </div>

            <div class="d-flex gap-3 mb-3">
                <div class="flex-fill">
                    <label class="form-label fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="start_saving_date" id="tambahStartDate"
                           class="form-control modal-input" oninput="hitungRekomendasi()">
                </div>
                <div class="flex-fill">
                    <label class="form-label fw-semibold">Tanggal Selesai</label>
                    <input type="date" name="target_date" id="tambahTargetDate"
                           class="form-control modal-input" oninput="hitungRekomendasi()">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Frekuensi Menabung</label>
                <div class="d-flex align-items-center gap-2">
                    <select name="saving_frequency" id="tambahFrequency"
                            class="form-select modal-input" onchange="hitungRekomendasi()">
                        @for($i = 1; $i <= 30; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                    <span style="font-size:14px; color:#888; white-space:nowrap;">kali/bulan</span>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Warna Target</label>
                <div class="d-flex flex-wrap gap-3">
                    @php
                        $colors = ['#4361ee','#f97316','#22c55e','#ef4444','#a855f7','#06b6d4','#ec4899','#eab308'];
                    @endphp
                    @foreach($colors as $i => $color)
                    <label class="color-option">
                        <input type="radio" name="color" value="{{ $color }}"
                               {{ $i === 0 ? 'checked' : '' }}
                               onchange="hitungRekomendasi()"
                               style="display:none;">
                        <span class="color-circle color-{{ $i }}"></span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Kotak Rekomendasi --}}
            <div id="boxRekomendasi" class="mb-4 p-3 rounded-3" style="background:#f0f4ff; display:none;">
                <p class="fw-semibold mb-1" style="font-size:13px;">Rekomendasi akan ditampilkan di sini:</p>
                <p class="mb-0" style="font-size:13px;" id="tekstRekomendasi"></p>
            </div>

            <button type="submit" class="btn w-100 fw-semibold"
                    style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding:12px;">
                Tambah Target
            </button>
        </form>
    </div>
</div>