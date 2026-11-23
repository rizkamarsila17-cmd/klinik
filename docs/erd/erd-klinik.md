erDiagram
    POLI ||--o{ USERS : memiliki
    POLI ||--o{ KUNJUNGAN : melayani
    PASIEN ||--o{ KUNJUNGAN : melakukan
    USERS o|--o{ KUNJUNGAN : dokter
    USERS o|--o{ B_OBAT : mencatat
    USERS o|--o{ STOK_LOG : aktivitas
    OBAT ||--o{ B_OBAT : batch
    OBAT ||--o{ RESEP_ITEM : diresepkan
    KUNJUNGAN ||--o{ RESEP_ITEM : resep
    KUNJUNGAN ||--o| STRUK : menghasilkan
    RESEP_ITEM ||--o{ RESEP_ITEMB : alokasi
    B_OBAT ||--o{ RESEP_ITEMB : digunakan
    B_OBAT ||--o{ STOK_LOG : riwayat

    POLI {
        bigint id_poli PK
        char kode
        varchar nama
        int biaya_konsultasi
    }
    USERS {
        bigint id_user PK
        varchar username
        varchar role
        bigint id_poli FK
    }
    PASIEN {
        bigint id_pasien PK
        varchar no_RM UK
        char nik UK
        varchar nama
        date tgl_lahir
    }
    OBAT {
        bigint id_obat PK
        varchar kode UK
        varchar nama
        varchar satuan
        int harga_jual
    }
    B_OBAT {
        bigint id_batch PK
        bigint id_obat FK
        varchar no_batch UK
        date tgl_kadaluarsa
        int stok_sisa
        bigint dicatat_oleh FK
    }
    KUNJUNGAN {
        bigint id_kunjungan PK
        bigint id_pasien FK
        bigint id_poli FK
        bigint id_dokter FK
        date tanggal
        int no_urut
        varchar status
        text diagnosis
        text keluhan
    }
    RESEP_ITEM {
        bigint id_resepitem PK
        bigint id_kunjungan FK
        bigint id_obat FK
        int jumlah
        varchar aturan_pakai
        varchar status_serah
        int harga_satuan
    }
    RESEP_ITEMB {
        bigint id_resepitem_b PK
        bigint id_resepitem FK
        bigint id_batch FK
        int jumlah
    }
    STRUK {
        bigint id_struk PK
        bigint id_kunjungan FK
        int total_konsultasi
        int total_obat
        int total_bayar
        varchar no_struk
    }
    STOK_LOG {
        bigint id_stok_log PK
        bigint id_batch FK
        bigint id_user FK
        varchar tipe
        int jumlah
    }
    PERSONAL_ACCESS_TOKENS {
        bigint id PK
        bigint tokenable_id
        varchar tokenable_type
        varchar name
        varchar token
    }
