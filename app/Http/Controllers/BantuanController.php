<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BantuanController extends Controller
{
    public function index()
    {
        // Data FAQ disimpan di array agar mudah ditambah/dikurangi nanti
        $faqs = [
            [
                'pertanyaan' => 'Bagaimana cara menambahkan dompet baru?',
                'jawaban' => 'Untuk menambahkan dompet baru, buka menu Dompet dari sidebar, lalu klik tombol "Tambah Dompet". Isi informasi seperti nama dompet, rekening/e-wallet, saldo awal, dan pilih warna dompet. Klik "Tambah Dompet" untuk menyimpan.'
            ],
            [
                'pertanyaan' => 'Bagaimana cara membuat target tabungan?',
                'jawaban' => 'Buka menu Dompet, scroll ke bagian target, dan klik "Tambah Target". Masukkan nama target (misal: Liburan ke Bali), nominal target, tanggal mulai dan selesai, serta frekuensi menabung. Sistem akan memberikan rekomendasi jumlah yang perlu ditabung.'
            ],
            [
                'pertanyaan' => 'Bagaimana cara mengatur anggaran bulanan?',
                'jawaban' => 'Buka menu Anggaran & Anggaran dari sidebar. Anda akan melihat 8 kategori pengeluaran default. Klik ikon edit pada setiap kategori untuk mengatur limit anggaran. Progress bar akan menampilkan persentase penggunaan anggaran Anda.'
            ],
            [
                'pertanyaan' => 'Apakah data saya aman?',
                'jawaban' => 'Ya, semua data Anda dienkripsi dan disimpan dengan aman. Kami menggunakan enkripsi end-to-end dan tidak pernah membagikan data pribadi Anda kepada pihak ketiga tanpa izin.'
            ],
            [
                'pertanyaan' => 'Bagaimana cara menghapus transaksi yang salah?',
                'jawaban' => 'Buka menu Transaksi, cari transaksi yang ingin dihapus, lalu klik pada transaksi tersebut. Akan muncul detail transaksi dengan opsi "Hapus Transaksi" di bagian bawah.'
            ],
            [
                'pertanyaan' => 'Apakah bisa menggunakan aplikasi offline?',
                'jawaban' => 'Saat ini aplikasi memerlukan koneksi internet untuk sinkronisasi data. Namun, Anda dapat melihat data yang sudah tersimpan secara offline. Perubahan akan disinkronkan saat koneksi tersedia kembali.'
            ]
        ];

        return view('bantuan.index', compact('faqs'));
    }
}