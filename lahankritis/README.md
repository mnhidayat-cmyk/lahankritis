# Aplikasi Peta Lahan Kritis Multi-Wilayah Sungai

## Deskripsi
Aplikasi web GIS untuk visualisasi dan analisis lahan kritis di berbagai Wilayah Sungai (WS) di Indonesia.

## Wilayah Sungai yang Tersedia

### 1. WS Bengawan Solo
- **File**: `bengawan-solo.html`
- **Wilayah**: Jawa Tengah & Jawa Timur
- **Fitur Lengkap**: 
  - Peta lahan kritis
  - Data lokasi Real Solo (konservasi existing)
  - Waduk Gajah Mungkur
  - Roadmap usulan konservasi
  - Aliran sungai
  - Batas WS

### 2. WS Brantas
- **File**: `brantas.html`
- **Wilayah**: Jawa Timur
- **Fitur**:
  - Peta lahan kritis
  - Aliran sungai Brantas
  - Batas WS Brantas

### 3. WS Djratun Seluna
- **File**: `djratun.html`
- **Wilayah**: Jawa Tengah
- **Fitur**:
  - Peta lahan kritis
  - Aliran sungai
  - Batas WS

### 4. WS Serayu Bogowonto
- **File**: `serayu.html`
- **Wilayah**: Jawa Tengah
- **Fitur**:
  - Peta lahan kritis
  - Aliran sungai
  - Batas WS

### 5. WS Toba Asahan
- **File**: `toba.html`
- **Wilayah**: Sumatera Utara
- **Fitur**:
  - Peta lahan kritis
  - Aliran sungai
  - Batas WS

## Cara Menggunakan

### Metode 1: Akses Langsung ke WS (Recommended)
1. Buka salah satu file WS di browser:
   - Bengawan Solo: `bengawan-solo.html`
   - Brantas: `brantas.html`
   - Djratun Seluna: `djratun.html`
   - Serayu Bogowonto: `serayu.html`
   - Toba Asahan: `toba.html`

2. Klik tombol WS selector di pojok kanan atas (menampilkan nama WS aktif)
3. Modal popup akan muncul dengan 5 pilihan WS
4. Klik WS yang ingin ditampilkan
5. Pindah antar WS dengan 1 klik!

### Metode 2: Menggunakan Halaman Pemilihan
1. Buka file `pilih-ws.html` di browser
2. Pilih Wilayah Sungai yang ingin ditampilkan
3. Aplikasi akan menampilkan peta untuk WS yang dipilih

## Struktur File

```
lahan-kritis/
├── pilih-ws.html           # Halaman pemilihan WS (landing page)
├── bengawan-solo.html      # Peta WS Bengawan Solo (versi lengkap original)
├── brantas.html            # Peta WS Brantas
├── djratun.html            # Peta WS Djratun Seluna
├── serayu.html             # Peta WS Serayu Bogowonto
├── toba.html               # Peta WS Toba Asahan
├── index.html              # File asli (Bengawan Solo)
├── css/                    # Stylesheets
│   ├── ws-selector.css     # WS selector modal styling (v1.1)
│   └── back-button.css     # Deprecated - use ws-selector.css
├── js/                     # JavaScript libraries
│   ├── ws-selector-modal.js # WS selector modal logic (v1.1)
│   ├── ws-loader.js        # Dynamic WS loader (tidak digunakan saat ini)
│   └── layer-config.js     # Layer configuration (tidak digunakan saat ini)
└── data/                   # Data GeoJSON untuk setiap WS
    ├── BatasBS_14.js       # Batas WS Bengawan Solo
    ├── SoloKritis_16.js    # Data kritis Bengawan Solo
    ├── Brantas_19.js       # Batas WS Brantas
    ├── BrantasKritis_21.js # Data kritis Brantas
    ├── BatasJratun_6.js    # Batas WS Djratun
    ├── JratunKritis_8.js   # Data kritis Djratun
    ├── ...                 # Data WS lainnya
```

## Fitur Aplikasi

### 1. WS Selector Modal (v1.1 - NEW!)
- Tombol selector di pojok kanan atas setiap halaman
- Popup modal untuk memilih WS
- Navigasi langsung antar WS dengan 1 klik
- Visual indicator untuk WS yang sedang aktif
- Responsive design untuk semua device

### 2. Visualisasi Lahan Kritis
- Peta tematik dengan 5 kategori kekritisan:
  - Tidak Kritis (hijau muda)
  - Potensial Kritis (pink muda)
  - Agak Kritis (merah muda)
  - Kritis (merah)
  - Sangat Kritis (merah tua)

### 2. Layer Control
- Base maps: OpenStreetMap dan Google Satellite
- Toggle visibility untuk setiap layer
- Automatic zoom ke layer saat diaktifkan

### 3. Info Panel
- Klik pada area untuk melihat detail:
  - Kategori kekritisan
  - Luas area (m² dan ha)
  - Koordinat
  - Chart visualisasi

### 4. Tools
- Search/Geocoding: Cari lokasi
- Measure: Ukur jarak dan luas
- Zoom controls
- Location finder

## Teknologi yang Digunakan

- **Leaflet.js**: Library mapping
- **Bootstrap 5**: UI framework
- **Chart.js**: Visualisasi grafik
- **Turf.js**: Analisis spasial
- **QGIS2Web**: Export dari QGIS

## Update dan Pengembangan

### Penambahan WS Baru
Untuk menambahkan Wilayah Sungai baru:
1. Export data dari QGIS (GeoJSON)
2. Copy salah satu file HTML (misal brantas.html)
3. Ubah referensi data dan nama layer
4. Update halaman pilih-ws.html untuk menambahkan pilihan baru

### Data Sources
Data lahan kritis bersumber dari:
- Batas WS: Kementerian PUPR
- Lahan Kritis: Analisis GIS
- Sungai: HydroRIVERS dataset

## Catatan Pengembangan

- File `index.html` adalah versi asli untuk WS Bengawan Solo (paling lengkap)
- File `bengawan-solo.html` adalah copy dari index.html untuk konsistensi naming
- File `ws-loader.js` dan `layer-config.js` adalah attempt untuk dynamic loading (tidak digunakan karena kompleksitas kode)
- Pendekatan akhir: File HTML terpisah per WS untuk kemudahan maintenance

## Browser Support
- Chrome (Recommended)
- Firefox
- Edge
- Safari

## Lisensi
Internal use only - Data dari berbagai sumber pemerintah

## Kontak
Untuk informasi lebih lanjut, hubungi tim GIS.
