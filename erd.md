# Entity Relationship Diagram

ERD berikut merepresentasikan struktur database aplikasi konseling BP berdasarkan seluruh migrasi Laravel yang sudah dijalankan.

```mermaid
erDiagram
    USERS ||--o{ SESSIONS : "memiliki"

    GURU_BP ||--o{ CATATAN_KONSELING : "mencatat"
    SISWA ||--o{ CATATAN_KONSELING : "memiliki"

    SISWA ||--o{ BOOK_MANDIRI : "mengajukan"
    BOOK_MANDIRI ||--o| JADWAL_KONSELING : "memiliki"

    WALAS ||--o{ KONTAK_SISWA_WALAS : "mengelola"
    WALAS ||--o{ RUJUKAN_WALAS : "mengirim"
    KONTAK_SISWA_WALAS o|--o{ RUJUKAN_WALAS : "menjadi siswa rujukan"
    RUJUKAN_WALAS ||--o| JADWAL_KONSELING : "memiliki"

    GURU_BP o|--o{ JADWAL_KONSELING : "menangani"

    USERS {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at "nullable"
        string password
        string remember_token "nullable"
        string role "nullable"
        timestamp created_at
        timestamp updated_at
    }

    SESSIONS {
        string id PK
        string user_id "nullable"
        string ip_address "nullable"
        text user_agent "nullable"
        longtext payload
        integer last_activity
    }

    GURU_BP {
        bigint id PK
        string nama_lengkap
        string email UK
        string password
        string tingkat "nullable"
        string no_wa "nullable"
        string remember_token "nullable"
        timestamp email_verified_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    WALAS {
        bigint id PK
        string nama_lengkap
        string email UK
        string password
        string kelas_yang_diwalikelasi
        string remember_token "nullable"
        timestamp email_verified_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    SISWA {
        bigint id PK
        string nama_lengkap
        string email UK
        string password
        string asal_kelas
        string no_wa "nullable"
        string remember_token "nullable"
        timestamp email_verified_at "nullable"
        timestamp created_at
        timestamp updated_at
    }

    KONTAK_SISWA_WALAS {
        bigint id PK
        bigint id_walas FK
        string nama_siswa
        string kelas
        string no_hp
        string email "nullable"
        timestamp created_at
        timestamp updated_at
    }

    RUJUKAN_WALAS {
        bigint id PK
        bigint id_walas FK
        bigint id_daftar_siswa_walas FK "nullable"
        string no_wa "nullable"
        text alasan
        string status
        string nama_walas_pengirim "nullable"
        string kelas_walas_pengirim "nullable"
        timestamp created_at
        timestamp updated_at
    }

    BOOK_MANDIRI {
        bigint id PK
        bigint id_siswa FK
        string kategori "nullable"
        string no_wa "nullable"
        text alasan
        enum status "pending, approved, rejected"
        timestamp created_at
        timestamp updated_at
    }

    JADWAL_KONSELING {
        bigint id PK
        bigint id_book_mandiri FK "nullable, unique"
        bigint id_rujukan_walas FK "nullable, unique"
        bigint id_guru_bp FK "nullable"
        datetime jadwal_diajukan "nullable"
        datetime jadwal_konseling "nullable"
        timestamp created_at
        timestamp updated_at
    }

    CATATAN_KONSELING {
        bigint id PK
        bigint id_guru_bp FK
        bigint id_siswa FK
        text catatan
        enum tingkat_masalah "rendah, sedang, tinggi"
        text tindak_lanjut "nullable"
        timestamp created_at
        timestamp updated_at
    }

    PASSWORD_RESET_TOKENS {
        string email PK
        string token
        timestamp created_at "nullable"
    }
```

## Aturan Relasi Utama

- Wali kelas mengelola daftar kontak siswa dan dapat membuat rujukan untuk siswa dalam daftar tersebut.
- Rujukan wali kelas sekarang terhubung ke `table_kontak_walas`; perubahan relasi ini menjadikan `id_siswa` pada rujukan lama tidak lagi digunakan.
- Siswa dapat membuat booking konseling mandiri.
- Booking mandiri atau rujukan wali kelas dapat memiliki satu jadwal konseling.
- Guru BP dapat menangani jadwal konseling serta membuat catatan konseling untuk siswa.
- Foreign key pada entitas transaksi menggunakan aksi hapus `CASCADE`, sedangkan relasi jadwal ke guru BP menggunakan `NULL ON DELETE`.
- Kolom `id_daftar_siswa_walas` bersifat nullable dengan `NULL ON DELETE` agar rujukan dapat tetap tersimpan jika data daftar siswa wali kelas dihapus.
