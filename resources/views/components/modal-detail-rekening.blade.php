<div class="modal-overlay" id="modalRekening" onclick="closeModalRekening(event)">
    <div class="modal-box">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <h5 class="fw-bold mb-0" id="modalRekeningNama">-</h5>
                <p class="mb-0" style="font-size:13px; color:#aaa;" id="modalRekeningBank">-</p>
            </div>
            <button onclick="document.getElementById('modalRekening').classList.remove('show')"
                    style="background:none; border:none; font-size:20px; cursor:pointer; color:#888;">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="mb-4 p-3 rounded-3" id="modalRekeningCard"
             style="color:white;">
            <p class="mb-1" style="font-size:13px; opacity:0.85;">Total Saldo</p>
            <h3 class="fw-bold mb-0" id="modalRekeningBalance">Rp0</h3>
        </div>

        <h6 class="fw-semibold mb-3">Riwayat Transaksi</h6>
        <div id="modalRekeningList">
            <p style="color:#aaa; text-align:center; font-size:14px;">Memuat...</p>
        </div>

    </div>
</div>