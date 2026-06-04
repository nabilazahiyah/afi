<div class="modal-overlay" id="modalDompet" onclick="closeModalDompet(event)">
    <div class="modal-box">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Tambah Dompet</h5>
            <button onclick="document.getElementById('modalDompet').classList.remove('show')"
                    style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <form action="{{ route('rekening.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Dompet</label>
                <input type="text" name="account_name" class="form-control modal-input"
                       placeholder="cth. Jajan">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Rekening/e-Wallet</label>
                <select name="wallet_name" class="form-select modal-input">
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

            <div class="mb-3">
                <label class="form-label fw-semibold">Jumlah Saldo</label>
                <div class="d-flex align-items-center gap-2 modal-input" style="padding: 10px 16px;">
                    <span style="color:#aaa; font-size:14px;">Rp</span>
                    <input type="number" name="balance" style="border:none; outline:none; background:transparent; width:100%; font-size:14px;"
                           placeholder="cth. 1,000,000">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Warna Dompet</label>
                <div class="d-flex flex-wrap gap-3">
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
                    {{ $i === 0 ? 'checked' : '' }}
                    style="display:none;">
                    <span class="color-circle color-{{ $i }}"></span>
                </label>
                @endforeach
            </div>
        </div>

            <button type="submit" class="btn w-100 fw-semibold"
                    style="background: var(--primary-main, #4361ee); color:white; border-radius:12px; padding:12px;">
                Simpan Dompet
            </button>
        </form>

    </div>
</div>