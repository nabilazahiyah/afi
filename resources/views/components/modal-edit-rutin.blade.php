@php
    $colors = ['#4361ee','#f97316','#22c55e','#ef4444','#a855f7','#06b6d4','#ec4899','#eab308'];
@endphp
<div class="modal-overlay" id="modalEditRutin" onclick="closeModalEditRutin(event)">
    <div class="modal-box">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Edit Pengeluaran Rutin</h5>
            <button onclick="document.getElementById('modalEditRutin').classList.remove('show')"
                    style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="formEditRutin" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Item</label>
                <input type="text" name="item_name" id="editRutinNama"
                       class="form-control modal-input" placeholder="cth. Netflix">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="cat_id" class="form-select modal-input" id="editRutinKategori">
                    <option value="" disabled selected>Pilih Kategori</option>
                    @foreach($kategori as $kat)
                    <option value="{{ $kat->_id }}">{{ $kat->category_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nominal</label>
                <div class="d-flex align-items-center gap-2 modal-input" style="padding: 10px 16px;">
                    <span style="color:#aaa; font-size:14px;">Rp</span>
                    <input type="number" name="amount" id="editRutinAmount"
                           style="border:none; outline:none; background:transparent; width:100%; font-size:14px;"
                           placeholder="cth. 186.000">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Frekuensi</label>
                <select name="frequency" class="form-select modal-input" id="editRutinFrequency">
                    <option value="Daily">Harian</option>
                    <option value="Weekly">Mingguan</option>
                    <option value="Monthly">Bulanan</option>
                    <option value="Yearly">Tahunan</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tanggal Jatuh Tempo (hari ke-)</label>
                <input type="number" name="due_day" id="editRutinDueDay"
                       class="form-control modal-input" min="1" max="31">
            </div>

            <div class="d-flex gap-3 mb-3">
                <div class="flex-fill">
                    <label class="form-label fw-semibold">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="editRutinStartDate"
                           class="form-control modal-input">
                </div>
                <div class="flex-fill">
                    <label class="form-label fw-semibold">Tanggal Selesai</label>
                    <input type="date" name="end_date" id="editRutinEndDate"
                           class="form-control modal-input">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Ikon</label>
                <div class="d-flex align-items-center gap-3">
                    <input type="text" name="icon" id="editRutinIcon"
                           class="form-control modal-input"
                           oninput="document.getElementById('editRutinIconPreview').textContent = this.value"
                           style="max-width: 120px;">
                    <span id="editRutinIconPreview" style="font-size:36px;">💰</span>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Warna</label>
                <div class="d-flex flex-wrap gap-3" id="editColorPicker">
                    @foreach($colors as $i => $color)
                    <label class="color-option">
                        <input type="radio" name="color" value="{{ $color }}"
                               style="display:none;">
                        <span class="color-circle color-{{ $i }}"></span>
                    </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn w-100 fw-semibold"
                    style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding:12px;">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>