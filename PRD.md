
# PRD - Daftar Bahan Prioritas Craftory

## Masalah

Pengguna Craftory membutuhkan cara untuk mencatat bahan utama
yang diperlukan dalam setiap proyek kerajinan. Informasi bahan
yang sudah tersedia pada proyek belum memiliki daftar terpisah
dengan batas jumlah dan validasi duplikasi.

Fitur daftar bahan prioritas memungkinkan pengguna menyimpan
maksimal lima bahan utama pada setiap proyek.

## Penggunanya siapa

Pengguna Craftory yang sudah login dan memiliki proyek kerajinan
yang ingin dikerjakan.

## Out of scope

- Pengelolaan stok, harga, dan jumlah bahan.
- Master inventaris bahan yang digunakan bersama antarproyek.
- Mengubah atau menghapus bahan secara individual.
- Berbagi daftar bahan dengan pengguna lain.
- Mengubah atau memindahkan data dari atribut materials yang sudah ada.

## Acceptance criteria

- AC-01: Pemilik proyek dapat menambahkan bahan dengan nama valid.
  API mengembalikan HTTP 201 dan bahan tersimpan pada proyek tersebut.
- AC-02: Penambahan bahan keenam pada proyek yang sudah memiliki
  lima bahan berbeda ditolak dengan HTTP 422. Jumlah bahan tetap lima.
- AC-03: Nama bahan wajib diisi dan memiliki panjang 1-100 karakter
  setelah spasi di awal dan akhir dihapus. Input tidak valid ditolak
  dengan HTTP 422.
- AC-04: Nama bahan yang sama persis setelah spasi tepi dihapus
  tidak boleh disimpan dua kali pada proyek yang sama.
  Permintaan duplikat ditolak dengan HTTP 409.
  Nama yang sama boleh digunakan pada proyek berbeda.
- AC-05: Pengguna tidak dapat melihat atau menambahkan bahan pada
  proyek milik pengguna lain. API mengembalikan HTTP 404.
- AC-06: Pemilik proyek dapat melihat daftar bahan melalui frontend.
  API mengembalikan HTTP 200 dengan daftar berdasarkan urutan ID
  terkecil ke terbesar. Daftar tetap tersedia setelah halaman dimuat ulang.
- AC-07: Permintaan tanpa autentikasi ditolak dengan HTTP 401.
