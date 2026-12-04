
# ERD - Daftar Bahan Prioritas Craftory

## Relasi tabel

```mermaid
erDiagram
    USERS ||--o{ CRAFT_PROJECTS : owns
    CRAFT_PROJECTS ||--o{ PROJECT_MATERIALS : contains

    USERS {
        bigint id PK
    }

    CRAFT_PROJECTS {
        bigint id PK
        bigint user_id FK
    }

    PROJECT_MATERIALS {
        bigint id PK
        bigint craft_project_id FK
        varchar name
        timestamp created_at
        timestamp updated_at
    }
```

## Tabel project_materials

| Kolom | Tipe data | Constraint |
|---|---|---|
| id | BIGINT | Primary key |
| craft_project_id | BIGINT | Foreign key, not null |
| name | VARCHAR(100) | Not null |
| created_at | TIMESTAMP | Nullable |
| updated_at | TIMESTAMP | Nullable |

Tabel users dan craft_projects merupakan tabel yang sudah ada.
Diagram hanya menampilkan kolom yang berkaitan dengan fitur baru.

## Aturan relasi dan constraint

- Satu proyek dapat memiliki beberapa bahan prioritas.
- Setiap bahan wajib memiliki satu proyek.
- Foreign key craft_project_id mengacu pada craft_projects.id.
- Bahan ikut terhapus ketika proyek dihapus (cascade delete).
- Kombinasi craft_project_id dan name harus unik.
- Nama bahan tidak boleh kosong setelah spasi tepi dihapus.
- Maksimal lima bahan prioritas dalam satu proyek.

Foreign key, unique, not null, dan tipe kolom diterapkan melalui
migrasi database.

Validasi nama dan batas lima bahan diterapkan pada backend.
Penambahan bahan menggunakan transaksi dan penguncian baris proyek
agar permintaan bersamaan tidak melewati batas jumlah bahan.

Atribut materials pada tabel craft_projects tetap dipertahankan.
