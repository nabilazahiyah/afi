<div class="modal-overlay" id="modalEditTarget" onclick="closeModalEditTarget(event)">
    <div class="modal-box">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Edit Target Tabungan</h5>
            <button onclick="document.getElementById('modalEditTarget').classList.remove('show')"
                    style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="formEditTarget" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Target</label>
                <input type="text" name="goal_name" id="editGoalNama"
                       class="form-control modal-input" placeholder="cth. Liburan ke Bali">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nominal Target</label>
                <div class="d-flex align-items-center gap-2 modal-input" style="padding: 10px 16px;">
                    <span style="color:#aaa; font-size:14px;">Rp</span>
                    <input type="number" name="target_amount" id="editTargetAmount"
                           oninput="hitungRekomendasiEdit()"
                           style="border:none; outline:none; background:transparent; width:100%; font-size:14px;"
                           placeholder="cth. 10.000.000">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tabungan Saat Ini</label>
                <div class="d-flex align-items-center gap-2 modal-input" style="padding: 10px 16px;">
                    <span style="color:#aaa; font-size:14px;">Rp</span>
                    <input type="number" name="current_amount" id="editCurrentAmount"
                           oninput="hitungRekomendasiEdit()"
                           style="border:none; outline:none; background:transparent; width:100%; font-size:14px;"
                           placeholder="cth. 1.000.000">
                </div>
            </div>

            <div class="d-flex gap-3 mb-3">
                <div class="flex-fill">
                    <label class="form-label fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="start_saving_date" id="editStartDate"
                           class="form-control modal-input" oninput="hitungRekomendasiEdit()">
                </div>
                <div class="flex-fill">
                    <label class="form-label fw-semibold">Tanggal Selesai</label>
                    <input type="date" name="target_date" id="editTargetDate"
                           class="form-control modal-input" oninput="hitungRekomendasiEdit()">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Frekuensi Menabung</label>
                <div class="d-flex align-items-center gap-2">
                    <select name="saving_frequency" id="editFrequency"
                            class="form-select modal-input" onchange="hitungRekomendasiEdit()">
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
                               style="display:none;">
                        <span class="color-circle color-{{ $i }}"></span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Kotak Rekomendasi --}}
            <div id="boxRekomendasiEdit" class="mb-4 p-3 rounded-3" style="background:#f0f4ff; display:none;">
                <p class="fw-semibold mb-1" style="font-size:13px;">Rekomendasi:</p>
                <p class="mb-0" style="font-size:13px;" id="tekstRekomendasiEdit"></p>
            </div>

            <button type="submit" class="btn w-100 fw-semibold"
                    style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding:12px;">
                Simpan Perubahan
            </button>
        </form>

    </div>
</div>