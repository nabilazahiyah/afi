function bukaModalDompet() {
    document.getElementById('modalDompet').classList.add('show');
}

function closeModalDompet(event) {
    if (event.target === document.getElementById('modalDompet')) {
        document.getElementById('modalDompet').classList.remove('show');
    }
}

function bukaModalRekening(id) {
    document.getElementById('modalRekening').classList.add('show');
    document.getElementById('modalRekeningList').innerHTML = '<p style="color:#aaa; text-align:center;">Memuat...</p>';

    fetch('/rekening/' + id + '/transaksi')
        .then(res => res.json())
        .then(data => {
            const rek = data.rekening;
            const trx = data.transaksi;

            document.getElementById('modalRekeningNama').textContent    = rek.account_name;
            document.getElementById('modalRekeningBank').textContent    = rek.wallet_name;
            document.getElementById('modalRekeningBalance').textContent = 'Rp' + Number(rek.balance).toLocaleString('id-ID');
            document.getElementById('modalRekeningCard').style.backgroundColor = rek.color ?? '#4361ee';

            if (trx.length === 0) {
                document.getElementById('modalRekeningList').innerHTML =
                    '<p style="color:#aaa; text-align:center; font-size:14px;">Belum ada transaksi</p>';
                return;
            }

            let html = '';
            trx.forEach(function(t, i) {
                const isPemasukan  = t.tipe === 'pemasukan';
                const nama         = isPemasukan ? t.income_name : t.expense_name;
                const kategori     = t.kategori ? t.kategori.category_name : '-';
                const tanggal      = new Date(t.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
                const nominal      = 'Rp' + Number(t.amount).toLocaleString('id-ID');
                const prefix       = isPemasukan ? '+' : '-';
                const warnaNominal = isPemasukan ? '#16a34a' : '#dc2626';
                const warnaBg      = isPemasukan ? '#ecfdf5' : '#fef2f2';
                const iconClass    = isPemasukan ? 'bi-arrow-down-left' : 'bi-arrow-up-right';
                const warnaIcon    = isPemasukan ? '#16a34a' : '#dc2626';
                const divider      = i < trx.length - 1 ? '<hr style="border-color:#f5f5f5; margin:8px 0;">' : '';

                html += `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="trx-icon-wrap" style="background:${warnaBg};">
                            <i class="bi ${iconClass}" style="color:${warnaIcon}; font-size:18px;"></i>
                        </div>
                        <div>
                            <p class="mb-0 fw-semibold" style="font-size:14px;">${nama}</p>
                            <p class="mb-0" style="font-size:12px; color:#aaa;">${kategori} · ${tanggal}</p>
                        </div>
                    </div>
                    <span class="fw-bold" style="font-size:14px; color:${warnaNominal};">
                        ${prefix}${nominal}
                    </span>
                </div>
                ${divider}`;
            });

            document.getElementById('modalRekeningList').innerHTML = html;
        })
        .catch(function() {
            document.getElementById('modalRekeningList').innerHTML =
                '<p style="color:#aaa; text-align:center;">Gagal memuat transaksi</p>';
        });
}

function closeModalRekening(event) {
    if (event.target === document.getElementById('modalRekening')) {
        document.getElementById('modalRekening').classList.remove('show');
    }
}

function bukaModalEditDompet(id) {
    fetch('/rekening/' + id + '/edit')
        .then(res => res.json())
        .then(data => {
            document.getElementById('formEditDompet').action  = '/rekening/' + id;
            document.getElementById('formHapusDompet').action = '/rekening/' + id;

            document.getElementById('editDompetNama').value   = data.account_name;
            document.getElementById('editDompetWallet').value = data.wallet_name;

            // Set warna yang aktif
            document.querySelectorAll('#editColorPicker input[name="color"]').forEach(function(radio) {
                radio.checked = radio.value === data.color;
            });

            document.getElementById('modalEditDompet').classList.add('show');
        });
}

function closeModalEditDompet(event) {
    if (event.target === document.getElementById('modalEditDompet')) {
        document.getElementById('modalEditDompet').classList.remove('show');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const btnHapus = document.getElementById('btnHapusDompet');
    if (btnHapus) {
        btnHapus.addEventListener('click', function() {
            if (confirm('Yakin mau hapus dompet ini?')) {
                document.getElementById('formHapusDompet').submit();
            }
        });
    }
});

function bukaModalTambahTarget() {
    document.getElementById('modalTambahTarget').classList.add('show');
}

function closeModalTambahTarget(event) {
    if (event.target === document.getElementById('modalTambahTarget')) {
        document.getElementById('modalTambahTarget').classList.remove('show');
    }
}

function hitungRekomendasi() {
    const target    = parseInt(document.getElementById('tambahTargetAmount')?.value) || 0;
    const current   = parseInt(document.getElementById('tambahCurrentAmount')?.value) || 0;
    const startDate = document.getElementById('tambahStartDate')?.value;
    const endDate   = document.getElementById('tambahTargetDate')?.value;
    const freq      = parseInt(document.getElementById('tambahFrequency')?.value) || 1;
    const box       = document.getElementById('boxRekomendasi');
    const teks      = document.getElementById('tekstRekomendasi');

    if (!target || !startDate || !endDate) { box.style.display = 'none'; return; }

    const start  = new Date(startDate);
    const end    = new Date(endDate);
    const months = Math.max(1, Math.round((end - start) / (1000 * 60 * 60 * 24 * 30)));
    const total  = months * freq;
    const recommended = total > 0 ? Math.ceil((target - current) / total) : 0;

    if (recommended <= 0) { box.style.display = 'none'; return; }

    const startStr = start.toLocaleDateString('id-ID', { day: 'numeric', month: 'numeric', year: 'numeric' });
    const endStr   = end.toLocaleDateString('id-ID', { day: 'numeric', month: 'numeric', year: 'numeric' });
    const recStr   = 'Rp' + recommended.toLocaleString('id-ID');

    teks.innerHTML = `Kamu harus menabung <strong style="color:var(--primary-main)">${recStr}</strong> selama <strong>${freq}x/bulan</strong> mulai tanggal ${startStr} sampai ${endStr}`;
    box.style.display = 'block';
}

function hapusTarget(id) {
    if (confirm('Yakin mau hapus target ini?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/target/' + id;
        form.innerHTML = `
            <input type="hidden" name="_token" value="${document.querySelector('meta[name=csrf-token]')?.content || ''}">
            <input type="hidden" name="_method" value="DELETE">
        `;
        document.body.appendChild(form);
        form.submit();
    }
}

function bukaModalEditTarget(id) {
    fetch('/target/' + id)
        .then(res => res.json())
        .then(data => {
            document.getElementById('formEditTarget').action = '/target/' + id;
            document.getElementById('editGoalNama').value          = data.goal_name;
            document.getElementById('editTargetAmount').value      = data.target_amount;
            document.getElementById('editCurrentAmount').value     = data.current_amount;
            document.getElementById('editStartDate').value         = data.start_saving_date;
            document.getElementById('editTargetDate').value        = data.target_date;
            document.getElementById('editFrequency').value         = data.saving_frequency;

            document.querySelectorAll('#modalEditTarget input[name="color"]').forEach(function(radio) {
                radio.checked = radio.value === data.color;
            });

            document.getElementById('modalEditTarget').classList.add('show');
        });
}

function closeModalEditTarget(event) {
    if (event.target === document.getElementById('modalEditTarget')) {
        document.getElementById('modalEditTarget').classList.remove('show');
    }
}

// Apply warna progress bar dan icon target
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.progress-bar-fill').forEach(function(bar) {
        bar.style.width = bar.getAttribute('data-width') + '%';
        bar.style.backgroundColor = bar.getAttribute('data-color');
    });

    document.querySelectorAll('.target-icon').forEach(function(icon) {
        icon.style.backgroundColor = icon.getAttribute('data-color');
    });
});

function hitungRekomendasiEdit() {
    const target    = parseInt(document.getElementById('editTargetAmount')?.value) || 0;
    const current   = parseInt(document.getElementById('editCurrentAmount')?.value) || 0;
    const startDate = document.getElementById('editStartDate')?.value;
    const endDate   = document.getElementById('editTargetDate')?.value;
    const freq      = parseInt(document.getElementById('editFrequency')?.value) || 1;
    const box       = document.getElementById('boxRekomendasiEdit');
    const teks      = document.getElementById('tekstRekomendasiEdit');

    if (!target || !startDate || !endDate) { box.style.display = 'none'; return; }

    const start  = new Date(startDate);
    const end    = new Date(endDate);
    const months = Math.max(1, Math.round((end - start) / (1000 * 60 * 60 * 24 * 30)));
    const total  = months * freq;
    const recommended = total > 0 ? Math.ceil((target - current) / total) : 0;

    if (recommended <= 0) { box.style.display = 'none'; return; }

    const startStr = start.toLocaleDateString('id-ID', { day: 'numeric', month: 'numeric', year: 'numeric' });
    const endStr   = end.toLocaleDateString('id-ID', { day: 'numeric', month: 'numeric', year: 'numeric' });
    const recStr   = 'Rp' + recommended.toLocaleString('id-ID');

    teks.innerHTML = `Kamu harus menabung <strong style="color:var(--primary-main)">${recStr}</strong> selama <strong>${freq}x/bulan</strong> mulai tanggal ${startStr} sampai ${endStr}`;
    box.style.display = 'block';
}

function toggleNotifPanel() {
    const panel = document.getElementById('notifPanel');
    const isOpen = panel.style.display === 'block';

    if (!isOpen) {
        panel.style.display = 'block';
        muatNotifikasi();
    } else {
        panel.style.display = 'none';
    }
}

function muatNotifikasi() {
    document.getElementById('notifList').innerHTML =
        '<p style="text-align:center; color:#aaa; padding:20px; font-size:14px;">Memuat...</p>';

    fetch('/notifikasi')
        .then(res => res.json())
        .then(data => {
            const count = data.length;
            document.getElementById('notifCount').textContent =
                count > 0 ? `${count} notifikasi` : 'Tidak ada notifikasi';

            if (count === 0) {
                document.getElementById('notifList').innerHTML =
                    '<p style="text-align:center; color:#aaa; padding:32px; font-size:14px;">Tidak ada notifikasi</p>';
                return;
            }

            const warna = {
                danger:  { bg: '#fef2f2', icon: '#ef4444' },
                warning: { bg: '#fffbeb', icon: '#f59e0b' },
                success: { bg: '#ecfdf5', icon: '#16a34a' },
                info:    { bg: '#eff6ff', icon: '#4361ee' },
            };

            let html = '';
            data.forEach(function(n) {
                const w = warna[n.tipe] || warna.info;
                html += `
                <div style="padding: 12px 20px; border-bottom: 1px solid #f9f9f9;">
                    <div style="display:flex; align-items:flex-start; gap:12px;">
                        <div style="
                            width:38px; height:38px; border-radius:10px;
                            background:${w.bg};
                            display:flex; align-items:center; justify-content:center;
                            flex-shrink:0;
                        ">
                            <i class="bi ${n.icon}" style="color:${w.icon}; font-size:16px;"></i>
                        </div>
                        <div style="flex:1;">
                            <p style="font-weight:600; font-size:14px; margin:0 0 2px 0;">${n.judul}</p>
                            <p style="font-size:13px; color:#666; margin:0 0 4px 0;">${n.pesan}</p>
                        </div>
                    </div>
                </div>`;
            });

            document.getElementById('notifList').innerHTML = html;
        })
        .catch(function() {
            document.getElementById('notifList').innerHTML =
                '<p style="text-align:center; color:#aaa; padding:20px;">Gagal memuat notifikasi</p>';
        });
}

document.addEventListener('click', function(e) {
    const panel  = document.getElementById('notifPanel');
    const btn    = document.getElementById('btnNotif');
    if (panel && btn && !panel.contains(e.target) && !btn.contains(e.target)) {
        panel.style.display = 'none';
    }
});

document.addEventListener('DOMContentLoaded', function() {
    cekNotifikasi();
});

function cekNotifikasi() {
    fetch('/notifikasi')
        .then(res => res.json())
        .then(data => {
            const dot = document.getElementById('notifDot');
            if (dot) {
                dot.style.display = data.length > 0 ? 'block' : 'none';
            }
        })
        .catch(function() {});
}