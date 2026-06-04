   function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const main    = document.getElementById('main-content');
        sidebar.classList.toggle('sidebar-hidden');
        main.classList.toggle('main-expanded');
    }

    function toggleFab() {
        const options = document.getElementById('fabOptions');
        const main    = document.getElementById('fabMain');
        options.classList.toggle('show');
        main.classList.toggle('active');
    }

    function bukaModalDompet() {
        document.getElementById('modalDompet').classList.add('show');
        document.getElementById('fabOptions').classList.remove('show');
        document.getElementById('fabMain').classList.remove('active');
    }

    function closeModalDompet(event) {
        if (event.target === document.getElementById('modalDompet')) {
            document.getElementById('modalDompet').classList.remove('show');
        }
    }

    function bukaModalTransaksi() {
        document.getElementById('modalTransaksi').classList.add('show');
        document.getElementById('fabOptions').classList.remove('show');
        document.getElementById('fabMain').classList.remove('active');
        filterKategori('pemasukan');
    }

    function closeModalTransaksi(event) {
        if (event.target === document.getElementById('modalTransaksi')) {
            document.getElementById('modalTransaksi').classList.remove('show');
        }
    }

    function filterKategori(jenis) {
    const select  = document.getElementById('selectKategori');
    const options = select.querySelectorAll('option[data-type]');
    const type    = jenis === 'pemasukan' ? 'income' : 'expense';

    options.forEach(function(opt) {
        if (opt.getAttribute('data-type') === type) {
            opt.style.display = '';
        } else {
            opt.style.display = 'none';
            if (opt.selected) select.value = '';
        }
    });

    // Sembunyikan dropdown target kalau ganti jenis
    document.getElementById('targetDropdownWrap').style.display = 'none';
    document.getElementById('selectTarget').value = '';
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

    function bukaModalEdit(jenis, id) {
        fetch('/transaksi/' + jenis + '/' + id)
            .then(res => res.json())
            .then(data => {
                document.getElementById('formEditTransaksi').action  = '/transaksi/' + jenis + '/' + id;
                document.getElementById('formHapusTransaksi').action = '/transaksi/' + jenis + '/' + id;

                const nama = jenis === 'pemasukan' ? data.income_name : data.expense_name;
                document.getElementById('editNama').value      = nama;
                document.getElementById('editAmount').value    = data.amount;
                document.getElementById('editAccountId').value = data.account_id;

                document.querySelectorAll('#modalEditTransaksi input[name="jenis"]').forEach(function(radio) {
                    radio.checked = radio.value === jenis;
                });

                filterKategoriEdit(jenis);
                document.getElementById('editKategori').value = data.cat_id;
                document.getElementById('modalEditTransaksi').classList.add('show');
            });
    }

    function closeModalEdit(event) {
        if (event.target === document.getElementById('modalEditTransaksi')) {
            document.getElementById('modalEditTransaksi').classList.remove('show');
        }
    }

    function filterKategoriEdit(jenis) {
        const select  = document.getElementById('editKategori');
        const options = select.querySelectorAll('option[data-type]');
        const type    = jenis === 'pemasukan' ? 'income' : 'expense';
        options.forEach(function(opt) {
            if (opt.getAttribute('data-type') === type) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
                if (opt.selected) select.value = '';
            }
        });
    }

    document.addEventListener('click', function(e) {
        const fab = document.querySelector('.fab-container');
        if (fab && !fab.contains(e.target)) {
            document.getElementById('fabOptions').classList.remove('show');
            document.getElementById('fabMain').classList.remove('active');
        }
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Apply warna kartu
        document.querySelectorAll('.card-rekening').forEach(function(card) {
            const color = card.getAttribute('data-color');
            if (color) card.style.backgroundColor = color;
        });

        // Tombol hapus transaksi
        document.getElementById('btnHapusTransaksi').addEventListener('click', function() {
            if (confirm('Yakin mau hapus transaksi ini?')) {
                document.getElementById('formHapusTransaksi').submit();
            }
        });
    });

    function cekKategoriTarget(el) {
    const selectedText = el.options[el.selectedIndex].text;
    const wrap = document.getElementById('targetDropdownWrap');

    if (selectedText === 'Target Tabungan') {
        wrap.style.display = 'block';
    } else {
        wrap.style.display = 'none';
        document.getElementById('selectTarget').value = '';
        document.querySelector('#formTambahTransaksi input[name="nama"]').value = '';
    }
}

function isiNamaTransaksi() {
    const select = document.getElementById('selectTarget');
    const nama   = select.options[select.selectedIndex].getAttribute('data-nama');
    document.querySelector('input[name="nama"]').value = nama ?? '';
}