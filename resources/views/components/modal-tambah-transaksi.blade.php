<div class="modal-overlay" id="modalTransaksi" onclick="closeModalTransaksi(event)">
    <div class="modal-box">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Tambah Transaksi</h5>
            <button onclick="document.getElementById('modalTransaksi').classList.remove('show')"
                    style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('transaksi.store') }}" method="POST">
            <div class="mb-3">
                <label class="form-label fw-semibold">Jenis Transaksi</label>
                <div class="d-flex gap-3">
                    <label class="jenis-option" id="labelPemasukan">
                        <input type="radio" name="jenis" value="pemasukan"
                               onchange="filterKategori(this.value)" checked>
                        <span><i class="bi bi-arrow-down-left me-1"></i>Pemasukan</span>
                    </label>
                    <label class="jenis-option" id="labelPengeluaran">
                        <input type="radio" name="jenis" value="pengeluaran"
                               onchange="filterKategori(this.value)">
                        <span><i class="bi bi-arrow-up-right me-1"></i>Pengeluaran</span>
                    </label>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Pilih Dompet</label>
                <select name="account_id" class="form-select modal-input">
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
                <input type="text" name="nama" class="form-control modal-input"
                       placeholder="cth. Gaji Bulanan">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="cat_id" class="form-select modal-input" id="selectKategori" onchange="cekKategoriTarget(this)">
                    <option value="" disabled selected>Pilih Kategori</option>
                    @foreach($kategori as $kat)
                    <option value="{{ $kat->_id }}"
                            data-type="{{ $kat->type }}">
                        {{ $kat->category_name }}
                    </option>
                    @endforeach
                </select>
            </div>

            {{-- Setelah dropdown kategori --}}
<div class="mb-3" id="targetDropdownWrap" style="display:none;">
    <label class="form-label fw-semibold">Pilih Target</label>
    <select name="target_id" class="form-select modal-input" id="selectTarget"
            onchange="isiNamaTransaksi()">
        <option value="" disabled selected>Pilih Target</option>
        @foreach($wishlist as $goal)
        <option value="{{ $goal->_id }}" data-nama="{{ $goal->goal_name }}">
            {{ $goal->goal_name }}
        </option>
        @endforeach
    </select>
</div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Nominal</label>
                <div class="d-flex align-items-center gap-2 modal-input" style="padding: 10px 16px;">
                    <span style="color:#aaa; font-size:14px;">Rp</span>
                    <input type="number" name="amount"
                           style="border:none; outline:none; background:transparent; width:100%; font-size:14px;"
                           placeholder="cth. 500.000">
                </div>
            </div>

            <button type="submit" class="btn w-100 fw-semibold"
                    style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding:12px;">
                Simpan Transaksi
            </button>

        </form>
    </div>
</div>


