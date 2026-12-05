# RuangBaca — Katalog Toko Buku Independen & Ulasan Buku

Project website untuk tugas akhir Desain Web. Dibuat dengan PHP, HTML5, CSS3, dan JavaScript.

## Fitur
- Beranda dan katalog buku.
- Pencarian judul/penulis serta filter kategori.
- Halaman detail buku dan kutipan ulasan.
- Rating bintang (data contoh).
- Wishlist berbasis PHP Session.
- Form kontak dengan validasi dasar (demo, belum mengirim email).
- Dark mode (preferensi disimpan di LocalStorage).
- Layout responsif untuk desktop dan ponsel.

## Struktur folder
```text
ruangbaca-project/
├── index.php
├── katalog.php
├── detail.php
├── wishlist.php
├── tentang.php
├── includes/
│   ├── data.php
│   ├── header.php
│   ├── footer.php
│   └── book-card.php
└── assets/
    ├── css/style.css
    └── js/main.js
```

## Menjalankan di komputer
1. Install XAMPP.
2. Salin folder `ruangbaca-project` ke dalam folder `htdocs`.
3. Jalankan Apache dari XAMPP Control Panel.
4. Buka `http://localhost/ruangbaca-project/`.

Tidak memerlukan database untuk versi demo ini. Wishlist menggunakan PHP Session. Data buku masih berupa data contoh di `includes/data.php`.

## Upload ke GitHub
Upload seluruh isi folder ini ke repository. Pastikan struktur folder `includes` dan `assets` tetap sama.
