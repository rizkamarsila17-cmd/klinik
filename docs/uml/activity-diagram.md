flowchart TD
    A([Mulai]) --> B[Pasien datang ke klinik]
    B --> C[Petugas mendaftarkan pasien]
    C --> D[Pasien memilih poli]
    D --> E[Sistem membuat nomor antrian]
    E --> F[Pasien menunggu panggilan]
    F --> G[Dokter memanggil pasien]
    G --> H[Dokter memeriksa pasien]
    H --> I{Perlu obat?}
    I -- Ya --> J[Dokter membuat resep]
    I -- Tidak --> M[Proses pembayaran]
    J --> K[Petugas farmasi memproses resep]
    K --> L{Stok dan harga tersedia?}
    L -- Ya --> N[Obat diserahkan]
    L -- Tidak --> O[Obat ditandai beli luar]
    N --> M
    O --> M
    M --> P{Jenis pasien BPJS?}
    P -- Ya --> Q[Biaya konsultasi 0]
    P -- Tidak --> R[Hitung biaya konsultasi]
    Q --> S[Hitung total pembayaran]
    R --> S
    S --> T[Sistem membuat struk]
    T --> U([Selesai])
