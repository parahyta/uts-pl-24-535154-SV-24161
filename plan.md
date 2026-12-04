
# Implementation Plan - Daftar Bahan Prioritas Craftory

## Step 1 - Dokumentasi dan perencanaan

Pekerjaan:
- Membuat PRD.md, erd.md, openapi.yaml, dan plan.md.

Kriteria selesai:
- PRD memiliki empat bagian dan acceptance criteria yang dapat diuji.
- ERD menjelaskan tabel, relasi, dan constraint.
- OpenAPI mendefinisikan endpoint, autentikasi, dan response.
- Belum ada perubahan kode implementasi fitur.

Commit:
docs: define project materials feature and implementation plan

## Step 2 - Struktur database

Pekerjaan:
- Membuat migrasi tabel project_materials.
- Menambahkan foreign key, unique constraint, dan cascade delete.

Kriteria selesai:
- Migrasi dapat dijalankan pada database SQLite testing.
- Tabel dan constraint sesuai dengan erd.md.
- Belum ada endpoint fitur yang diimplementasikan.

Commit:
feat(db): add project materials table

## Step 3 - Feature test (RED)

Pekerjaan:
- Membuat ProjectMaterialApiTest.php.
- Menulis pengujian berdasarkan acceptance criteria pada PRD.
- Menguji penolakan bahan keenam dengan lima bahan yang sudah
  disiapkan melalui database testing.

Kriteria selesai:
- Feature test berhasil dijalankan menggunakan php artisan test.
- Pengujian AC-02 gagal karena endpoint belum diimplementasikan.
- Kegagalan bukan disebabkan oleh kesalahan konfigurasi database.
- Tes disimpan dalam commit sebelum kode backend fitur dibuat.

Commit:
test: define project material acceptance criteria

## Step 4 - Implementasi backend (GREEN)

Pekerjaan:
- Membuat model ProjectMaterial dan relasi priorityMaterials.
- Membuat controller dan route GET serta POST.
- Menerapkan autentikasi, kepemilikan proyek, validasi nama,
  pencegahan duplikasi, dan batas maksimal lima bahan.

Kriteria selesai:
- Endpoint sesuai dengan openapi.yaml.
- Seluruh feature test bahan prioritas berhasil.
- File tes dari Step 3 tidak diubah untuk membuat tes berhasil.
- Pengujian backend yang sebelumnya tersedia tetap berhasil.

Commit:
feat(api): implement project materials endpoints

## Step 5 - Implementasi frontend dan pengujian

Pekerjaan:
- Menambahkan pemanggilan API bahan prioritas.
- Menampilkan daftar bahan dan form pada halaman detail proyek.
- Menampilkan jumlah bahan dan pesan kesalahan dari API.
- Menjalankan aplikasi menggunakan Docker Compose.

Kriteria selesai:
- Frontend berhasil menampilkan daftar dan menambahkan bahan.
- Daftar bahan tetap tersedia setelah halaman dimuat ulang.
- Penambahan bahan keenam ditolak dan jumlahnya tetap lima.
- Frontend berhasil di-build.
- Fitur proyek yang sebelumnya tersedia tetap dapat digunakan.

Commit:
feat(frontend): integrate project materials interface
