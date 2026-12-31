# Enhanced Entity-Relationship Diagram (EERD) — TICKETIN

Dokumen ini memodelkan arsitektur **Enhanced ERD (EERD)** untuk sistem **TICKETIN** yang mencakup entitas inti, integrasi BLOB Multimedia (`media_event`), spesialisasi/generalisasi pengguna, entitas lemah (*weak entity*), atribut turunan (*derived*), serta tabel audit trail (`log_histori` dan `log_akses`).

---

## 1. Diagram EERD (Mermaid)

```mermaid
erDiagram
    PENGGUNA {
        int id_pengguna PK
        varchar nama
        varchar email UK
        varchar password
        enum role "Discriminator: user | admin | ticket_manager"
    }

    ADMIN_SUBTYPE {
        int id_pengguna PK,FK
        varchar kewenangan "Full System Access & User Management"
    }

    TICKET_MANAGER_SUBTYPE {
        int id_pengguna PK,FK
        varchar kewenangan "Event, Tiket, Kuota & Monitoring Pesanan"
    }

    USER_PELANGGAN_SUBTYPE {
        int id_pengguna PK,FK
        varchar kewenangan "Pemesanan, Pembayaran & Riwayat Pribadi"
    }

    EVENT {
        int id_event PK
        varchar nama_event
        date tanggal_event
    }

    MEDIA_EVENT {
        int id_media PK
        int id_event FK
        varchar mime_type "video/mp4 | audio/mpeg"
        longblob data_media
    }

    TIKET {
        int id_tiket PK
        int id_event FK
        varchar nama_tiket
        decimal harga
        int kuota
    }

    PEMESANAN {
        int id_pemesanan PK
        int id_pengguna FK
        int id_tiket FK
        datetime tanggal_pesan
        int jumlah
        varchar kode_booking UK
        decimal total_bayar "Derived: jumlah * harga"
    }

    PEMBAYARAN {
        int id_pembayaran PK
        int id_pemesanan FK,UK
        varchar metode "QRIS | E-Wallet | Transfer Bank"
        varchar status "Berhasil | Belum Dibayar"
        datetime tanggal_bayar
    }

    LOG_HISTORI {
        int id_log PK
        varchar tabel
        varchar aksi "INSERT | UPDATE | DELETE"
        int id_data
        text data_lama "Composite: id_event|nama_tiket|harga|kuota"
        text data_baru "Composite: id_event|nama_tiket|harga|kuota"
        datetime waktu
    }

    LOG_AKSES {
        int id_akses PK
        int id_pengguna FK
        varchar aktivitas
        varchar keterangan
        varchar ip_address
        datetime waktu
    }

    PENGGUNA ||--|| ADMIN_SUBTYPE : "ISA {Disjoint, Total}"
    PENGGUNA ||--|| TICKET_MANAGER_SUBTYPE : "ISA {Disjoint, Total}"
    PENGGUNA ||--|| USER_PELANGGAN_SUBTYPE : "ISA {Disjoint, Total}"

    EVENT ||--o{ TIKET : "memiliki (1:N)"
    EVENT ||--o{ MEDIA_EVENT : "memiliki media (1:N, Weak)"
    PENGGUNA ||--o{ PEMESANAN : "melakukan (1:N)"
    TIKET ||--o{ PEMESANAN : "dipesan pada (1:N)"
    PEMESANAN ||--o| PEMBAYARAN : "dibayar melalui (1:0..1, Weak)"
    PENGGUNA ||--o{ LOG_AKSES : "mencatat aktivitas (1:N)"
    TIKET ||--o{ LOG_HISTORI : "audit trigger (1:N)"
```

---

## 2. Konsep EERD yang Diterapkan

### A. Generalisasi & Spesialisasi (`PENGGUNA`)
- **Supertype**: `PENGGUNA` (`id_pengguna`, `nama`, `email`, `password`, `role`).
- **Constraint Spesialisasi**: **Disjoint (`d`)** dan **Total Participation** dengan atribut diskriminator `role` (`'admin'`, `'ticket_manager'`, `'user'`), diimplementasikan menggunakan strategi *Single Table Inheritance* pada tabel `pengguna` agar tetap ringkas dan optimal untuk query autentikasi.
- **Subtypes**:
  1. `ADMIN`: Akses penuh seluruh modul termasuk manajemen pengguna, hapus event/tiket, dan upload BLOB media.
  2. `TICKET_MANAGER`: Akses operasional manajemen event, jenis tiket, harga, kuota, dan pemantauan pemesanan (*read-only*).
  3. `USER_PELANGGAN`: Akses publik, pemesanan tiket, pembayaran, dan riwayat pesanan pribadi.

### B. Weak Entity (Entitas Lemah)
1. **`MEDIA_EVENT`**: Keberadaannya bergantung penuh pada `EVENT` (`FK id_event REFERENCES event(id_event) ON DELETE CASCADE`). Jika event dihapus, seluruh data biner BLOB miliknya otomatis terhapus.
2. **`PEMBAYARAN`**: Bergantung pada `PEMESANAN` (`FK id_pemesanan UNIQUE`) dengan relasi `1 : 0..1`.

### C. Associative Entity
- **`PEMESANAN`**: Mengubah relasi `M:N` antara `PENGGUNA` dan `TIKET` menjadi `1:N` dan `N:1`, menyimpan atribut transaksi (`tanggal_pesan`, `jumlah`, `kode_booking`, `total_bayar`).

### D. Atribut Composite, Multivalue, dan Derived
1. **Derived Attribute**:
   - `pemesanan.total_bayar`: Dihitung dari `pemesanan.jumlah * tiket.harga`.
   - `v_report_event.tiket_terjual`, `pendapatan`, `rata_rata`: Dihitung secara dinamis oleh Virtual View tanpa duplikasi data.
2. **Composite Attribute**:
   - `log_histori.data_lama` & `data_baru`: Menyimpan gabungan terstruktur `id_event|nama_tiket|harga|kuota` dari trigger tabel `tiket`.
3. **Multivalue Concept**:
   - Satu `EVENT` dapat memiliki lebih dari satu `MEDIA_EVENT` (MP4/MP3) maupun variasi `TIKET` (Regular, VIP, dll.).

---

## 3. Tabel Kardinalitas & Integritas Relasi

| Relasi | Kardinalitas | Foreign Key & Aksi Referensial |
| :--- | :--- | :--- |
| `EVENT` → `TIKET` | `1 : N` | `fk_tiket_event (id_event)` `ON UPDATE CASCADE` |
| `EVENT` → `MEDIA_EVENT` | `1 : N` | `media_event_ibfk_1 (id_event)` `ON DELETE CASCADE` |
| `PENGGUNA` → `PEMESANAN` | `1 : N` | `fk_pemesanan_pengguna (id_pengguna)` `ON UPDATE CASCADE` |
| `TIKET` → `PEMESANAN` | `1 : N` | `fk_pemesanan_tiket (id_tiket)` `ON UPDATE CASCADE` |
| `PEMESANAN` → `PEMBAYARAN` | `1 : 0..1` | `fk_pembayaran_pemesanan (id_pemesanan)` `UNIQUE`, `ON UPDATE CASCADE` |
| `PENGGUNA` → `LOG_AKSES` | `1 : N` | `fk_log_akses_pengguna (id_pengguna)` `ON DELETE SET NULL ON UPDATE CASCADE` |
