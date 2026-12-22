# Panduan Admin MTKT (Fasa 2)

Semua kandungan portal diubah melalui `http://localhost/mtkt-fasa2/admin/login.php`. Jangan edit `includes/data.php` untuk tambah atau ubah berita/program — fail itu kini membaca MySQL dan **tiada lagi array demo**.

1. **Program:** Tambah/ubah tajuk, slug, kategori, tarikh, masa, lokasi, ringkasan, penerangan, gambar, status Terbit. Program pada Homepage dan halaman Program bersumber daripada table yang sama.
2. **Berita:** Tambah/ubah artikel, gambar, tarikh dan status Terbit. Homepage memaparkan berita yang terkini.
3. **Galeri:** Upload gambar dengan tajuk, kategori dan penerangan alternatif. Hanya imej yang diluluskan untuk umum.
4. **Direktori:** Pautan dalaman hanya ke halaman portal yang disenaraikan; pautan luaran mesti HTTPS.
5. **FAQ:** Tambah dan edit soalan/jawapan, ubah susunan melalui angka `sort_order`.
6. **Jawatan organisasi:** Hanya nama jawatan, kumpulan dan tanggungjawab. Susunan pertama = kotak kepimpinan utama, kedua = kotak timbalan, selebihnya di grid portfolio.
7. **Tetapan Website:** Hero, korporat, visi, misi, e-mel, Instagram, footer dan teks pengumuman.

**Draf** bermaksud bukan paparan awam. **Terbit** bermaksud akan muncul apabila halaman dimuatkan semula. Rekod dipadam akan hilang daripada MySQL; imej upload lama tidak dipadam secara automatik.

Maklumat penuh dalam `README.md`.
