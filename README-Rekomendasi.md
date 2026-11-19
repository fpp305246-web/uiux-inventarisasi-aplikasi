# Prototype UI/UX Aplikasi Inventarisasi

## Isi folder
- `index.html`: halaman prototipe dashboard inventaris aplikasi.
- `style.css`: styling responsif untuk sidebar, search, filtering, grouping, dan list view.

## Cara membuka
1. Ekstrak ZIP.
2. Buka `index.html` menggunakan browser (Chrome, Edge, Firefox).
3. File CSS sudah terhubung melalui `style.css`.

## Komponen yang ditampilkan
- Sidebar vertikal dengan grup menu dan submenu yang dapat dibuka/tutup menggunakan elemen `details`.
- Search bar dengan placeholder yang menjelaskan cakupan pencarian.
- Filter aktif berbentuk chip, panel filter lanjutan, pilihan field/operator/nilai, dan aksi penerapan.
- Grouping berdasarkan status, header grup, jumlah item, serta contoh grup yang diciutkan.
- List view dengan checkbox, kolom data, indikator sorting, dan pagination.

## Catatan prototipe
Ini adalah prototipe antarmuka berbasis HTML dan CSS. Angka, nama aplikasi, status, dan isi tabel merupakan data contoh untuk memperlihatkan rancangan UI, bukan data aktual sistem. Kontrol visual seperti tombol filter, sorting, pagination, dan aksi tabel belum terhubung ke backend atau logika JavaScript. Elemen `details` pada grup Master Data dapat dibuka/tutup secara native oleh browser.

## Rekomendasi UI/UX
1. Gunakan sidebar vertikal yang konsisten dengan menu dikelompokkan berdasarkan fungsi: Menu Utama, Pengelolaan Data, dan Administrasi.
2. Sediakan search global pada halaman daftar aplikasi dengan placeholder yang menyebut field yang dapat dicari (nama aplikasi, klien, PIC, teknologi).
3. Tampilkan filter aktif sebagai chip yang dapat dihapus satu per satu, serta aksi "Hapus semua".
4. Filter lanjutan sebaiknya menyediakan field, operator, nilai, dan pilihan logika AND/OR. Label logika harus eksplisit agar pengguna memahami apakah semua atau salah satu kondisi harus cocok.
5. Grouping sebaiknya menggunakan field yang relevan, menampilkan nama grup dan jumlah record, serta mendukung expand/collapse.
6. Sorting ditempatkan pada header kolom yang dapat diurutkan, dengan indikator arah naik/turun. Sediakan juga menu "Urutkan" untuk pengguna yang ingin memilih beberapa kriteria.
7. Pertahankan konsistensi jarak, warna, bentuk tombol, label status, dan feedback pada seluruh halaman.
8. Pada implementasi produksi, tambahkan empty state yang informatif, loading state, validasi filter, akses keyboard, dan responsive behavior.
9. Batasi akses ke informasi sensitif seperti tautan server sesuai role pengguna.

## Batasan hasil eksplorasi Odoo
Eksplorasi langsung menunjukkan menu navigasi Odoo berbentuk horizontal dengan dropdown dan kelompok menu. Search menyediakan saran berbasis field. Filtering menyediakan filter bawaan dan filter kustom dengan pilihan logika cocokkan semua / cocokkan apapun. Grouping dapat diterapkan berdasarkan field dan beberapa grouping berurutan. Pengamatan sorting langsung belum berhasil diverifikasi karena daftar Penerimaan dan Pengiriman yang diuji kosong serta kontrol sorting tidak ditemukan pada tampilan yang diamati. Karena itu, rancangan sorting di prototipe merupakan rekomendasi desain, bukan klaim hasil observasi Odoo.
