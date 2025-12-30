# Panduan Penggunaan Aplikasi Peta Lahan Kritis

## Cara Memulai

### 1. Akses Aplikasi
Buka file `pilih-ws.html` di browser Anda. Halaman ini akan menampilkan pilihan Wilayah Sungai yang tersedia.

### 2. Pilih Wilayah Sungai
Klik pada salah satu card WS untuk membuka peta:
- **WS Bengawan Solo** - Data paling lengkap dengan fitur konservasi
- **WS Brantas** - Jawa Timur
- **WS Djratun Seluna** - Jawa Tengah
- **WS Serayu Bogowonto** - Jawa Tengah
- **WS Toba Asahan** - Sumatera Utara

### 3. Navigasi Peta

#### Kontrol Peta
- **Zoom In/Out**: Gunakan tombol + dan - di kiri atas, atau scroll mouse
- **Pan**: Klik dan drag untuk menggeser peta
- **Locate**: Klik tombol lokasi untuk menemukan posisi Anda (jika GPS aktif)

#### Layer Control
Panel di kanan atas menampilkan layer yang tersedia:
- **Base Maps**: Pilih antara OpenStreetMap atau Google Satellite
- **Layer Data**: Aktifkan/nonaktifkan layer sesuai kebutuhan
  - Aliran Sungai
  - Data Lahan Kritis (dengan legenda warna)
  - Batas WS
  - Real Solo / Roadmap Konservasi (khusus Bengawan Solo)

#### Tools
- **Search (🔍)**: Cari lokasi berdasarkan nama tempat
- **Measure (📏)**: Ukur jarak dan luas area
- **Locate (📍)**: Temukan lokasi Anda

### 4. Melihat Informasi Detail

#### Klik pada Area Kritis
1. Klik pada area berwarna di peta
2. Panel kiri akan menampilkan:
   - Kategori kekritisan
   - Nilai DN (Digital Number)
   - Luas area dalam m² dan hektar
   - Koordinat lokasi
   - Chart visualisasi

#### Kategori Lahan Kritis
| Kategori | Warna | Rentang DN |
|----------|-------|------------|
| Tidak Kritis | 🟩 Hijau Muda | 20-66 |
| Potensial Kritis | 🟧 Pink Muda | 67-113 |
| Agak Kritis | 🟨 Merah Muda | 114-160 |
| Kritis | 🟥 Merah | 161-207 |
| Sangat Kritis | 🟫 Merah Tua | 208-255 |

### 5. Fitur Khusus WS Bengawan Solo

#### Real Solo (Area Konservasi Existing)
- Icon pohon 🌳 menandai lokasi konservasi yang sudah ada
- Klik pada icon atau area hijau untuk melihat detail:
  - Nama lokasi
  - Luas area
  - Jumlah batang pohon
  - Perbandingan dengan lahan kritis terkait

#### Roadmap Konservasi
- Area usulan konservasi masa depan
- Menampilkan kode area dan luas yang direncanakan
- Jenis vegetasi yang diusulkan

### 6. Kembali ke Halaman Pilihan
Klik tombol **"🏠 Pilih WS Lain"** di pojok kanan atas untuk kembali ke halaman pemilihan WS.

## Tips Penggunaan

1. **Performa Optimal**: 
   - Gunakan Chrome atau Firefox untuk performa terbaik
   - Nonaktifkan layer yang tidak diperlukan untuk loading lebih cepat

2. **Zoom untuk Detail**:
   - Zoom in untuk melihat detail area kritis
   - Pada zoom tinggi, basemap otomatis berganti ke Google Satellite

3. **Export Data**:
   - Screenshot untuk dokumentasi
   - Gunakan tool measure untuk mendapatkan data kuantitatif

4. **Mobile**:
   - Aplikasi responsive dan bisa diakses di smartphone
   - Gunakan gesture pinch untuk zoom di mobile

## Troubleshooting

**Masalah**: Peta tidak muncul
- **Solusi**: Pastikan koneksi internet aktif (untuk basemaps)
- Refresh halaman (F5)

**Masalah**: Layer tidak tampil
- **Solusi**: Periksa apakah layer sudah diaktifkan di Layer Control
- Pastikan file data (.js) ada di folder data/

**Masalah**: Loading lambat
- **Solusi**: 
  - Nonaktifkan layer yang tidak diperlukan
  - Gunakan OpenStreetMap sebagai basemap (lebih ringan)
  - Zoom in ke area spesifik daripada melihat seluruh WS

## Informasi Teknis

- **Format Data**: GeoJSON (dalam file .js)
- **Sistem Koordinat**: WGS84 (EPSG:4326)
- **Sumber Data**: 
  - Batas WS: Kementerian PUPR
  - Lahan Kritis: Hasil analisis GIS
  - Sungai: HydroRIVERS

## Kontak Support

Untuk bantuan teknis atau pertanyaan:
- Email: [email tim GIS]
- Internal: Hubungi tim GIS

---
*Aplikasi Peta Lahan Kritis Multi-WS v1.0*
