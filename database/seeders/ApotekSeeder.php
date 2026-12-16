<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApotekSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('peran')->insert([
            ['id_peran' => 1, 'nama_peran' => 'pemilik', 'keterangan' => 'Pemilik apotek / manajemen'],
            ['id_peran' => 2, 'nama_peran' => 'apoteker', 'keterangan' => 'Mengawasi dan menyetujui data obat'],
            ['id_peran' => 3, 'nama_peran' => 'gudang', 'keterangan' => 'Penerimaan, penyimpanan, pengeluaran obat'],
            ['id_peran' => 4, 'nama_peran' => 'pembelian', 'keterangan' => 'Pengadaan obat dan data pemasok'],
            ['id_peran' => 5, 'nama_peran' => 'kasir', 'keterangan' => 'Mencatat penjualan'],
            ['id_peran' => 6, 'nama_peran' => 'teknis', 'keterangan' => 'Administrator, pengembang, penguji'],
        ]);

        DB::table('lokasi_penyimpanan')->insert([
            ['id_lokasi' => 1, 'kode_lokasi' => 'RAK-A1', 'nama_lokasi' => 'Rak A1', 'keterangan' => 'Obat bebas'],
            ['id_lokasi' => 2, 'kode_lokasi' => 'RAK-B1', 'nama_lokasi' => 'Rak B1', 'keterangan' => 'Obat keras'],
        ]);

        DB::table('obat')->insert([
            ['id_obat' => 1, 'kode_obat' => 'OBT001', 'nama_obat' => 'Paracetamol 500mg', 'jenis_obat' => 'Tablet', 'satuan' => 'strip', 'deskripsi' => 'Pereda demam dan nyeri', 'harga_beli' => 3000.00, 'harga_jual' => 4500.00, 'stok_minimum' => 20],
            ['id_obat' => 2, 'kode_obat' => 'OBT002', 'nama_obat' => 'Amoxicillin 500mg', 'jenis_obat' => 'Kapsul', 'satuan' => 'strip', 'deskripsi' => 'Antibiotik', 'harga_beli' => 6000.00, 'harga_jual' => 9000.00, 'stok_minimum' => 15],
            ['id_obat' => 3, 'kode_obat' => 'OBT003', 'nama_obat' => 'OBH Sirup 100ml', 'jenis_obat' => 'Sirup', 'satuan' => 'botol', 'deskripsi' => 'Obat batuk', 'harga_beli' => 8000.00, 'harga_jual' => 12000.00, 'stok_minimum' => 10],
        ]);

        DB::table('pemasok')->insert([
            ['id_pemasok' => 1, 'nama_pemasok' => 'PT Sehat Farma', 'alamat' => 'Jl. Raya Bekasi No. 1', 'telepon' => '0211234567', 'email' => 'sales@sehatfarma.test'],
        ]);

        DB::table('pengujian_hak_akses')->insert([
            ['id_uji' => 1, 'akun_atau_peran' => 'kasir_apotek', 'objek_pengujian' => 'obat (harga_beli)', 'tindakan' => 'SELECT harga_beli', 'hasil_diharapkan' => 'ditolak', 'hasil_aktual' => 'ditolak', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 12:04:28'],
            ['id_uji' => 2, 'akun_atau_peran' => 'kasir_apotek', 'objek_pengujian' => 'obat (harga_jual)', 'tindakan' => 'SELECT nama_obat, harga_jual', 'hasil_diharapkan' => 'diizinkan', 'hasil_aktual' => 'diizinkan', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 16:06:17'],
            ['id_uji' => 3, 'akun_atau_peran' => 'kasir_apotek', 'objek_pengujian' => 'obat_keluar', 'tindakan' => 'INSERT', 'hasil_diharapkan' => 'diizinkan', 'hasil_aktual' => 'diizinkan', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 16:06:17'],
            ['id_uji' => 4, 'akun_atau_peran' => 'kasir_apotek', 'objek_pengujian' => 'batch_obat', 'tindakan' => 'UPDATE jumlah_stok', 'hasil_diharapkan' => 'ditolak', 'hasil_aktual' => 'ditolak', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 16:06:17'],
            ['id_uji' => 5, 'akun_atau_peran' => 'kasir_apotek', 'objek_pengujian' => 'obat_masuk', 'tindakan' => 'SELECT', 'hasil_diharapkan' => 'ditolak', 'hasil_aktual' => 'ditolak', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 16:06:17'],
            ['id_uji' => 6, 'akun_atau_peran' => 'kasir_apotek', 'objek_pengujian' => 'pengguna', 'tindakan' => 'SELECT', 'hasil_diharapkan' => 'ditolak', 'hasil_aktual' => 'ditolak', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 16:06:17'],
            ['id_uji' => 7, 'akun_atau_peran' => 'pemilik_apotek', 'objek_pengujian' => 'obat_keluar', 'tindakan' => 'SELECT', 'hasil_diharapkan' => 'diizinkan', 'hasil_aktual' => 'diizinkan', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 16:06:17'],
            ['id_uji' => 8, 'akun_atau_peran' => 'pemilik_apotek', 'objek_pengujian' => 'obat_keluar', 'tindakan' => 'INSERT', 'hasil_diharapkan' => 'ditolak', 'hasil_aktual' => 'ditolak', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 16:06:17'],
            ['id_uji' => 9, 'akun_atau_peran' => 'apoteker_apotek', 'objek_pengujian' => 'obat', 'tindakan' => 'UPDATE', 'hasil_diharapkan' => 'diizinkan', 'hasil_aktual' => 'diizinkan', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 17:10:08'],
            ['id_uji' => 10, 'akun_atau_peran' => 'apoteker_apotek', 'objek_pengujian' => 'koreksi_stok', 'tindakan' => 'UPDATE status', 'hasil_diharapkan' => 'diizinkan', 'hasil_aktual' => 'diizinkan', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 17:10:08'],
            ['id_uji' => 11, 'akun_atau_peran' => 'apoteker_apotek', 'objek_pengujian' => 'obat_keluar', 'tindakan' => 'INSERT', 'hasil_diharapkan' => 'ditolak', 'hasil_aktual' => 'ditolak', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 17:10:08'],
            ['id_uji' => 12, 'akun_atau_peran' => 'gudang_apotek', 'objek_pengujian' => 'koreksi_stok', 'tindakan' => 'INSERT', 'hasil_diharapkan' => 'diizinkan', 'hasil_aktual' => 'diizinkan', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 16:06:17'],
            ['id_uji' => 13, 'akun_atau_peran' => 'gudang_apotek', 'objek_pengujian' => 'obat_masuk', 'tindakan' => 'DELETE', 'hasil_diharapkan' => 'ditolak', 'hasil_aktual' => 'ditolak', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 16:06:17'],
            ['id_uji' => 14, 'akun_atau_peran' => 'gudang_apotek', 'objek_pengujian' => 'pengguna', 'tindakan' => 'SELECT', 'hasil_diharapkan' => 'ditolak', 'hasil_aktual' => 'ditolak', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 17:10:08'],
            ['id_uji' => 15, 'akun_atau_peran' => 'beli_apotek', 'objek_pengujian' => 'pemasok', 'tindakan' => 'UPDATE', 'hasil_diharapkan' => 'diizinkan', 'hasil_aktual' => 'diizinkan', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 17:10:08'],
            ['id_uji' => 16, 'akun_atau_peran' => 'beli_apotek', 'objek_pengujian' => 'obat_keluar', 'tindakan' => 'SELECT', 'hasil_diharapkan' => 'ditolak', 'hasil_aktual' => 'ditolak', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 17:10:08'],
            ['id_uji' => 17, 'akun_atau_peran' => 'penguji_apotek', 'objek_pengujian' => 'pengujian_hak_akses', 'tindakan' => 'UPDATE', 'hasil_diharapkan' => 'diizinkan', 'hasil_aktual' => 'diizinkan', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 16:39:43'],
            ['id_uji' => 18, 'akun_atau_peran' => 'penguji_apotek', 'objek_pengujian' => 'obat', 'tindakan' => 'SELECT', 'hasil_diharapkan' => 'ditolak', 'hasil_aktual' => 'ditolak', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 17:10:08'],
            ['id_uji' => 19, 'akun_atau_peran' => 'backup_apotek', 'objek_pengujian' => 'db_apotek', 'tindakan' => 'SELECT (dump)', 'hasil_diharapkan' => 'diizinkan', 'hasil_aktual' => 'diizinkan', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 17:10:08'],
            ['id_uji' => 20, 'akun_atau_peran' => 'backup_apotek', 'objek_pengujian' => 'obat', 'tindakan' => 'DELETE', 'hasil_diharapkan' => 'ditolak', 'hasil_aktual' => 'ditolak', 'status_pengujian' => 'sesuai', 'tanggal_uji' => '2026-11-07 17:10:08'],
        ]);

        DB::table('pengguna')->insert([
            ['id_pengguna' => 1, 'nama_pengguna' => 'Pak Pemilik', 'username' => 'pemilik01', 'password_hash' => '0ea5f90d0fc3ab86945595205171dcb4577324290e62a75101d2452d4945fcd1', 'salt' => '031f686a1c399e8d80baf5cb4dee3e25', 'id_peran' => 1, 'status_akun' => 'aktif', 'created_at' => '2026-11-07 04:03:51'],
            ['id_pengguna' => 2, 'nama_pengguna' => 'Apt. Sari', 'username' => 'apoteker01', 'password_hash' => '53ee0aa95f0d3124a4a6f002d275aa35d0b736e694125497748c3211d74940dc', 'salt' => '675e972974bd03405fd3dfbf0af23128', 'id_peran' => 2, 'status_akun' => 'aktif', 'created_at' => '2026-11-07 04:03:51'],
            ['id_pengguna' => 3, 'nama_pengguna' => 'Andi Gudang', 'username' => 'gudang01', 'password_hash' => 'de145c7a051caab49fd2018a83cdb9cf615c78baf69f95c779647f8d974034b0', 'salt' => 'ce1981006d6ab913c75f4a5ab6df0da2', 'id_peran' => 3, 'status_akun' => 'aktif', 'created_at' => '2026-11-07 04:03:51'],
            ['id_pengguna' => 4, 'nama_pengguna' => 'Dewi Pembelian', 'username' => 'beli01', 'password_hash' => '15e8044517bd92ab417e1e2197d82820ed3a2d4e1ff1e6f57f48484305d7da48', 'salt' => '238037fce74a85c26b927cca54f2e339', 'id_peran' => 4, 'status_akun' => 'aktif', 'created_at' => '2026-11-07 04:03:51'],
            ['id_pengguna' => 5, 'nama_pengguna' => 'Budi Kasir', 'username' => 'kasir01', 'password_hash' => 'e6aba99fb97461aa06ebd597441e3ee850ba8982856ae136027f2b714a3cc703', 'salt' => '031588ed36a8b35f00763d14170e2ccf', 'id_peran' => 5, 'status_akun' => 'aktif', 'created_at' => '2026-11-07 04:03:51'],
            ['id_pengguna' => 6, 'nama_pengguna' => 'Tim Teknis', 'username' => 'teknis01', 'password_hash' => 'df0bdfd3053422b20067d8135866e4dc9672890f3d2e6d80e06f6b0f93b39983', 'salt' => '0d5e96d6f090f44bc363db6f95636195', 'id_peran' => 6, 'status_akun' => 'aktif', 'created_at' => '2026-11-07 04:03:51'],
        ]);

        DB::table('izin_akses')->insert([
            ['id_izin' => 1, 'id_peran' => 1, 'objek' => 'laporan_persediaan', 'tindakan' => 'SELECT', 'catatan' => 'hanya baca'],
            ['id_izin' => 2, 'id_peran' => 1, 'objek' => 'laporan_penerimaan', 'tindakan' => 'SELECT', 'catatan' => 'hanya baca'],
            ['id_izin' => 3, 'id_peran' => 1, 'objek' => 'laporan_penjualan', 'tindakan' => 'SELECT', 'catatan' => 'hanya baca'],
            ['id_izin' => 4, 'id_peran' => 2, 'objek' => 'obat', 'tindakan' => 'SELECT', 'catatan' => 'kelola informasi obat'],
            ['id_izin' => 5, 'id_peran' => 2, 'objek' => 'obat', 'tindakan' => 'INSERT', 'catatan' => 'kelola informasi obat'],
            ['id_izin' => 6, 'id_peran' => 2, 'objek' => 'obat', 'tindakan' => 'UPDATE', 'catatan' => 'kelola informasi obat'],
            ['id_izin' => 7, 'id_peran' => 2, 'objek' => 'koreksi_stok', 'tindakan' => 'UPDATE', 'catatan' => 'setujui atau tolak koreksi'],
            ['id_izin' => 8, 'id_peran' => 3, 'objek' => 'obat_masuk', 'tindakan' => 'INSERT', 'catatan' => 'catat penerimaan'],
            ['id_izin' => 9, 'id_peran' => 3, 'objek' => 'detail_obat_masuk', 'tindakan' => 'INSERT', 'catatan' => 'catat penerimaan'],
            ['id_izin' => 10, 'id_peran' => 3, 'objek' => 'obat_keluar', 'tindakan' => 'INSERT', 'catatan' => 'catat pengeluaran'],
            ['id_izin' => 11, 'id_peran' => 3, 'objek' => 'detail_obat_keluar', 'tindakan' => 'INSERT', 'catatan' => 'catat pengeluaran'],
            ['id_izin' => 12, 'id_peran' => 3, 'objek' => 'koreksi_stok', 'tindakan' => 'INSERT', 'catatan' => 'ajukan penyesuaian stok'],
            ['id_izin' => 13, 'id_peran' => 3, 'objek' => 'batch_obat', 'tindakan' => 'SELECT', 'catatan' => 'lihat persediaan'],
            ['id_izin' => 14, 'id_peran' => 4, 'objek' => 'pemasok', 'tindakan' => 'INSERT', 'catatan' => 'kelola pemasok'],
            ['id_izin' => 15, 'id_peran' => 4, 'objek' => 'pemasok', 'tindakan' => 'UPDATE', 'catatan' => 'kelola pemasok'],
            ['id_izin' => 16, 'id_peran' => 4, 'objek' => 'obat_masuk', 'tindakan' => 'SELECT', 'catatan' => 'lihat data pembelian'],
            ['id_izin' => 17, 'id_peran' => 4, 'objek' => 'detail_obat_masuk', 'tindakan' => 'SELECT', 'catatan' => 'lihat data pembelian'],
            ['id_izin' => 18, 'id_peran' => 5, 'objek' => 'obat_keluar', 'tindakan' => 'INSERT', 'catatan' => 'catat penjualan'],
            ['id_izin' => 19, 'id_peran' => 5, 'objek' => 'detail_obat_keluar', 'tindakan' => 'INSERT', 'catatan' => 'catat penjualan'],
            ['id_izin' => 20, 'id_peran' => 5, 'objek' => 'obat', 'tindakan' => 'SELECT', 'catatan' => 'info obat terbatas'],
            ['id_izin' => 21, 'id_peran' => 6, 'objek' => 'pengguna', 'tindakan' => 'ALL', 'catatan' => 'manajemen pengguna'],
            ['id_izin' => 22, 'id_peran' => 6, 'objek' => 'peran', 'tindakan' => 'ALL', 'catatan' => 'manajemen peran'],
            ['id_izin' => 23, 'id_peran' => 6, 'objek' => 'izin_akses', 'tindakan' => 'ALL', 'catatan' => 'manajemen hak akses'],
            ['id_izin' => 24, 'id_peran' => 6, 'objek' => 'pengujian_hak_akses', 'tindakan' => 'ALL', 'catatan' => 'pengujian hak akses'],
            ['id_izin' => 25, 'id_peran' => 6, 'objek' => 'konfigurasi_sistem', 'tindakan' => 'ALL', 'catatan' => 'konfigurasi sistem'],
            ['id_izin' => 26, 'id_peran' => 3, 'objek' => 'lokasi_penyimpanan', 'tindakan' => 'SELECT', 'catatan' => 'lihat lokasi penyimpanan'],
            ['id_izin' => 27, 'id_peran' => 3, 'objek' => 'lokasi_penyimpanan', 'tindakan' => 'INSERT', 'catatan' => 'tambah lokasi penyimpanan'],
            ['id_izin' => 28, 'id_peran' => 3, 'objek' => 'lokasi_penyimpanan', 'tindakan' => 'UPDATE', 'catatan' => 'ubah lokasi penyimpanan'],
            ['id_izin' => 29, 'id_peran' => 4, 'objek' => 'pemasok', 'tindakan' => 'SELECT', 'catatan' => 'lihat data pemasok'],
            ['id_izin' => 30, 'id_peran' => 3, 'objek' => 'obat', 'tindakan' => 'SELECT', 'catatan' => 'pilih obat untuk penerimaan'],
            ['id_izin' => 31, 'id_peran' => 3, 'objek' => 'pemasok', 'tindakan' => 'SELECT', 'catatan' => 'pilih pemasok untuk penerimaan'],
            ['id_izin' => 32, 'id_peran' => 3, 'objek' => 'batch_obat', 'tindakan' => 'INSERT', 'catatan' => 'buat batch melalui penerimaan'],
            ['id_izin' => 33, 'id_peran' => 6, 'objek' => 'log_aktivitas', 'tindakan' => 'SELECT', 'catatan' => 'baca audit aktivitas'],
        ]);

        DB::table('batch_obat')->insert([
            ['id_batch' => 1, 'nomor_batch' => 'B2501', 'id_obat' => 1, 'tanggal_kedaluwarsa' => '2027-12-31', 'id_lokasi' => 1, 'jumlah_stok' => 0],
            ['id_batch' => 2, 'nomor_batch' => 'B2502', 'id_obat' => 2, 'tanggal_kedaluwarsa' => '2027-06-30', 'id_lokasi' => 2, 'jumlah_stok' => 0],
            ['id_batch' => 3, 'nomor_batch' => 'B2503', 'id_obat' => 3, 'tanggal_kedaluwarsa' => '2027-09-30', 'id_lokasi' => 1, 'jumlah_stok' => 0],
        ]);

        DB::table('obat_masuk')->insert([
            ['id_masuk' => 1, 'no_transaksi' => 'IN-0001', 'tanggal' => '2026-11-07 11:03:51', 'id_pemasok' => 1, 'id_pengguna' => 3],
        ]);

        DB::table('detail_obat_masuk')->insert([
            ['id_detail_masuk' => 1, 'id_masuk' => 1, 'id_batch' => 1, 'jumlah' => 100, 'harga_beli' => 3000.00],
            ['id_detail_masuk' => 2, 'id_masuk' => 1, 'id_batch' => 2, 'jumlah' => 50, 'harga_beli' => 6000.00],
            ['id_detail_masuk' => 3, 'id_masuk' => 1, 'id_batch' => 3, 'jumlah' => 40, 'harga_beli' => 8000.00],
        ]);

        DB::table('obat_keluar')->insert([
            ['id_keluar' => 1, 'no_transaksi' => 'OUT-0001', 'tanggal' => '2026-11-07 11:03:51', 'tujuan_pengeluaran' => 'penjualan', 'id_pengguna' => 5],
            ['id_keluar' => 2, 'no_transaksi' => 'OUT-0002', 'tanggal' => '2026-11-07 11:42:01', 'tujuan_pengeluaran' => 'penjualan', 'id_pengguna' => 5],
        ]);

        DB::table('detail_obat_keluar')->insert([
            ['id_detail_keluar' => 1, 'id_keluar' => 1, 'id_batch' => 1, 'jumlah' => 5, 'harga_jual' => 4500.00],
            ['id_detail_keluar' => 2, 'id_keluar' => 2, 'id_batch' => 1, 'jumlah' => 2, 'harga_jual' => 4500.00],
        ]);

        DB::table('koreksi_stok')->insert([
            ['id_koreksi' => 1, 'id_batch' => 1, 'jumlah_baru' => 90, 'alasan' => 'Selisih hitung fisik', 'diajukan_oleh' => 3, 'tgl_pengajuan' => '2026-11-07 12:02:55', 'status' => 'diajukan', 'disetujui_oleh' => null, 'tgl_persetujuan' => null],
        ]);

        DB::table('koreksi_stok')->where('id_koreksi', 1)->update([
            'status' => 'ditolak',
            'disetujui_oleh' => 2,
            'tgl_persetujuan' => '2026-11-07 16:12:42',
        ]);
    }
}
