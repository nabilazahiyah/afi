<div class="modal-overlay" id="modalEditDompet" onclick="closeModalEditDompet(event)">
    <div class="modal-box">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Edit Dompet</h5>
            <button onclick="document.getElementById('modalEditDompet').classList.remove('show')"
                    style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form id="formEditDompet" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Dompet</label>
                <input type="text" name="account_name" id="editDompetNama"
                       class="form-control modal-input" placeholder="cth. Jajan">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Rekening/e-Wallet</label>
                <select name="wallet_name" class="form-select modal-input" id="editDompetWallet">
                    <option value="" disabled selected>Pilih Rekening/e-Wallet</option>
                    <optgroup label="e-Wallet">
                        <option>Gopay</option>
                        <option>OVO</option>
                        <option>DANA</option>
                        <option>ShopeePay</option>
                        <option>LinkAja</option>
                    </optgroup>
                    <optgroup label="Bank Digital">
                        <option>Seabank</option>
                        <option>Jago</option>
                        <option>Jenius</option>
                        <option>Blu BCA</option>
                    </optgroup>
                    <optgroup label="Bank Konvensional">
                        <option>BCA</option>
                        <option>BNI</option>
                        <option>BRI</option>
                        <option>Mandiri</option>
                        <option>CIMB Niaga</option>
                        <option>Permata</option>
                        <option>BSI</option>
                        <option>BTN</option>
                    </optgroup>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Warna Dompet</label>
                <div class="d-flex flex-wrap gap-3" id="editColorPicker">
                    @php
                        $colors = [
                            '#4361ee', '#f97316', '#22c55e', '#ef4444',
                            '#a855f7', '#06b6d4', '#ec4899', '#eab308',
                            '#14b8a6', '#6366f1',
                        ];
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

            <div class="d-flex gap-2">
                <button type="button" id="btnHapusDompet"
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

        <form id="formHapusDompet" method="POST" style="display:none;">
            @csrf
            @method('DELETE')
        </form>

    </div>
</div>