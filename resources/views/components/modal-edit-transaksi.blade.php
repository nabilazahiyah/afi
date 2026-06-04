<div class="modal-overlay" id="modalEditTransaksi" onclick="closeModalEdit(event)">
    <div class="modal-box">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Edit Transaksi</h5>
            <button onclick="document.getElementById('modalEditTransaksi').classList.remove('show')"
                    style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="formEditTransaksi" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Jenis Transaksi</label>
                <div class="d-flex gap-3">
                    <label class="jenis-option">
                        <input type="radio" name="jenis" value="pemasukan"
                               onchange="filterKategoriEdit(this.value)">
                        <span><i class="bi bi-arrow-down-left me-1"></i>Pemasukan</span>
                    </label>
                    <label class="jenis-option">
                        <input type="radio" name="jenis" value="pengeluaran"
                               onchange="filterKategoriEdit(this.value)">
                        <span><i class="bi bi-arrow-up-right me-1"></i>Pengeluaran</span>
                    </label>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Dompet</label>
                <select name="account_id" class="form-select modal-input" id="editAccountId">
                    <option value="" disabled selected>Pilih Dompet</option>
                    @foreach($rekening as $rek)
                    <option value="{{ $rek->_id }}">
                        {{ $rek->wallet_name }} - {{ $rek->account_name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Transaksi</label>
                <input type="text" name="nama" id="editNama"
                       class="form-control modal-input" placeholder="cth. Gaji Bulanan">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="cat_id" class="form-select modal-input" id="editKategori">
                    <option value="" disabled selected>Pilih Kategori</option>
                    $dd($kategori)
                    @foreach($kategori as $kat)
                    <option value="{{ $kat->_id }}" data-type="{{ $kat->type }}">
                        {{ $kat->category_name }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Nominal</label>
                <div class="d-flex align-items-center gap-2 modal-input" style="padding: 10px 16px;">
                    <span style="color:#aaa; font-size:14px;">Rp</span>
                    <input type="number" name="amount" id="editAmount"
                           style="border:none; outline:none; background:transparent; width:100%; font-size:14px;"
                           placeholder="cth. 500.000">
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="button" id="btnHapusTransaksi"
                        class="btn w-50 fw-semibold"
                        style="background:#fef2f2; color:#dc2626; border-radius:12px; padding:12px;">
                    <i class="bi bi-trash me-1"></i>Hapus
                </button>
                <button type="submit" class="btn w-50 fw-semibold"
                        style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding:12px;">
                    Simpan
                </button>
            </div>

        </form>

        <form id="formHapusTransaksi" method="POST" style="display:none;">
            @csrf
            @method('DELETE')
        </form>

    </div>
</div>