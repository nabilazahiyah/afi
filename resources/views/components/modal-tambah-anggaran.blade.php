<div class="modal-overlay" id="modalTambahAnggaran" onclick="closeModalTambahAnggaran(event)">
    <div class="modal-box">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Tambah Anggaran</h5>
            <button onclick="document.getElementById('modalTambahAnggaran').classList.remove('show')"
                    style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('anggaran.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="cat_id" class="form-select modal-input">
                    <option value="" disabled selected>Pilih Kategori</option>
                    @foreach($kategori as $kat)
                    <option value="{{ $kat->_id }}">{{ $kat->category_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Anggaran</label>
                <div class="d-flex align-items-center gap-2 modal-input" style="padding: 10px 16px;">
                    <span style="color:#aaa; font-size:14px;">Rp</span>
                    <input type="number" name="jumlah"
                           style="border:none; outline:none; background:transparent; width:100%; font-size:14px;"
                           placeholder="cth. 500.000">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Frekuensi</label>
                <div class="d-flex align-items-center gap-2">
                    <input type="number" name="frekuensi_angka" min="1"
                           class="form-control modal-input" placeholder="cth. 1"
                           style="max-width: 100px;">
                    <select name="frekuensi_satuan" class="form-select modal-input">
                        <option value="hari">Hari</option>
                        <option value="minggu">Minggu</option>
                        <option value="bulan" selected>Bulan</option>
                        <option value="tahun">Tahun</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Ikon</label>
                <div class="d-flex align-items-center gap-3">
                    <input type="text" name="icon" id="tambahAnggaranIcon"
                           class="form-control modal-input" placeholder="cth. 🍔"
                           oninput="document.getElementById('tambahAnggaranIconPreview').textContent = this.value"
                           style="max-width: 120px;">
                    <span id="tambahAnggaranIconPreview" style="font-size:36px;">💰</span>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Warna</label>
                <div class="d-flex flex-wrap gap-3">
                    @php
                        $colors = ['#4361ee','#f97316','#22c55e','#ef4444','#a855f7','#06b6d4','#ec4899','#eab308'];
                    @endphp
                    @foreach($colors as $i => $color)
                    <label class="color-option">
                        <input type="radio" name="color" value="{{ $color }}"
                               {{ $i === 0 ? 'checked' : '' }}
                               style="display:none;">
                        <span class="color-circle color-{{ $i }}"></span>
                    </label>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn w-100 fw-semibold"
                    style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding:12px;">
                Simpan Anggaran
            </button>
        </form>
    </div>
</div>