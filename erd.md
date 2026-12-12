# Entity Relationship Diagram

ERD berikut merepresentasikan struktur database aplikasi konseling BP berdasarkan seluruh migrasi Laravel yang sudah dijalankan.

```mermaid
erDiagram
    GURU_BP ||--o{ CATATAN_KONSELING : "mencatat"
    SISWA o|--o{ CATATAN_KONSELING : "memiliki"
    KONTAK_SISWA_WALAS o|--o{ CATATAN_KONSELING : "memiliki"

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
        string asal_kelas "DB column: Asal Kelas"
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
        string no_hp_siswa "nullable"
        string no_hp_orang_tua
        string nis "nullable"
        timestamp created_at
        timestamp updated_at
    }

    RUJUKAN_WALAS {
        bigint id PK
        bigint id_walas FK
        bigint id_daftar_siswa_walas FK "nullable"
        string no_wa "nullable"
        string no_hp_siswa "nullable"
        string no_hp_orang_tua "nullable"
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
        timestamp selesai_pada "nullable"
        timestamp created_at
        timestamp updated_at
    }

    CATATAN_KONSELING {
        bigint id PK
        bigint id_guru_bp FK
        bigint id_siswa FK "nullable"
        bigint id_daftar_siswa_walas FK "nullable"
        bigint id_jadwal_konseling FK "nullable, unique"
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
- Daftar siswa wali kelas menyimpan nomor HP siswa dan orang tua secara terpisah beserta NIS. Rujukan menyimpan snapshot kedua nomor HP agar tersedia di inbox Guru BP.
- Status konseling pada daftar siswa diturunkan dari keberadaan catatan konseling yang terhubung ke siswa roster.
- Rujukan wali kelas sekarang terhubung ke `table_kontak_walas`; perubahan relasi ini menjadikan `id_siswa` pada rujukan lama tidak lagi digunakan.
- Siswa dapat membuat booking konseling mandiri.
- Booking mandiri atau rujukan wali kelas dapat memiliki satu jadwal konseling.
- Guru BP dapat menangani jadwal konseling serta membuat catatan konseling untuk siswa. Jadwal mencatat waktu selesai pada `selesai_pada`.
- `sessions.user_id` berupa string dan menyimpan ID akun berformat `role:id`; kolom ini tidak memiliki foreign key ke tabel `users`.
- `table_kontak_walas.id_walas` dipakai sebagai referensi logis, tetapi saat ini tidak memiliki foreign key fisik.
- Penghapusan wali kelas menghapus rujukannya (`CASCADE`); penghapusan data roster mengosongkan `id_daftar_siswa_walas` pada rujukan (`SET NULL`).
- Penghapusan booking atau rujukan menghapus jadwal terkait (`CASCADE`), sedangkan penghapusan Guru BP mengosongkan `id_guru_bp` pada jadwal (`SET NULL`).
- Penghapusan Guru BP atau akun siswa menghapus catatan konseling/booking terkait (`CASCADE`). Relasi catatan ke roster dan jadwal tidak menghapus catatan secara otomatis.
- Nama tabel fisik saat ini: `users`, `table__guru_bp`, `table__walas`, `table__siswa`, `table_kontak_walas`, `table__rujukan__walas`, `table__book__mandiri`, `table_jadwal_konseling`, `table__catatan__konseling`, `sessions`, dan `password_reset_tokens`.
