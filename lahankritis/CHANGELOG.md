# Changelog - Aplikasi Peta Lahan Kritis

## [1.1.0] - 2025-11-24

### 🎉 WS Selector Modal Update

#### Added
- ✨ Modal popup untuk pemilihan WS di setiap halaman
- ✨ Tombol WS selector yang menampilkan WS aktif
- ✨ Navigasi langsung antar WS tanpa kembali ke halaman pilihan
- ✨ Loading animation saat perpindahan WS
- ✨ Visual indicator untuk WS yang sedang aktif
- ✨ Close modal dengan ESC key atau click outside
- 📄 File baru: `css/ws-selector.css`
- 📄 File baru: `js/ws-selector-modal.js`
- 📚 Dokumentasi: `UPDATE-WS-SELECTOR.md`

#### Changed
- 🔄 Mengganti tombol "Pilih WS Lain" dengan tombol WS selector
- 🔄 UX improvement: 1 klik untuk pindah WS (sebelumnya 2 klik)
- 🔄 Visual design: Modal popup lebih modern dan intuitif
- 🔄 Semua 5 file WS HTML menggunakan modal selector

#### Removed
- ❌ Link ke halaman `pilih-ws.html` dari setiap halaman WS
- ❌ Dependency pada `css/back-button.css` (diganti dengan `ws-selector.css`)

#### Technical
- 📦 Auto-detection WS aktif berdasarkan filename
- 📦 Vanilla JavaScript (no external dependencies)
- 📦 Hardware accelerated CSS animations
- 📦 Responsive grid layout (3 kolom desktop, 1 kolom mobile)

---

## [1.0.0] - 2025-11-24

### 🎉 Initial Multi-WS Release

#### Added
- ✨ Halaman pemilihan WS (`pilih-ws.html`) dengan UI modern
- ✨ Support untuk 5 Wilayah Sungai:
  - WS Bengawan Solo (fitur lengkap)
  - WS Brantas
  - WS Djratun Seluna
  - WS Serayu Bogowonto
  - WS Toba Asahan
- ✨ Tombol navigasi "Pilih WS Lain" di setiap halaman
- ✨ Auto-redirect dari index.html ke pilih-ws.html
- ✨ CSS custom untuk back button (`css/back-button.css`)
- 📚 Dokumentasi lengkap:
  - README.md (dokumentasi teknis)
  - PANDUAN.md (user guide)
  - QUICK-START.md (panduan cepat)
  - RINGKASAN-PERUBAHAN.md (changelog detail)

#### Changed
- 🔄 Struktur aplikasi dari single-WS menjadi multi-WS
- 🔄 Index.html sekarang redirect ke halaman pilihan
- 🔄 Setiap WS memiliki localStorage key unik
- 🔄 Map initial view disesuaikan per WS

#### Fixed
- 🐛 Konflik localStorage antar WS
- 🐛 Layer references sesuai dengan data masing-masing WS

#### Technical
- 📦 File terpisah per WS untuk kemudahan maintenance
- 📦 Backup file original (`index-original-solo.html`)
- 📦 Development files preserved (`ws-loader.js`, `layer-config.js`)

---

## Planned for Future Releases

### [1.1.0] - Planned
- [ ] Download data sebagai CSV
- [ ] Print map functionality
- [ ] Share current view via URL parameters
- [ ] Bookmark favorite locations

### [1.2.0] - Planned
- [ ] Comparison mode (compare 2 WS side by side)
- [ ] Historical data visualization
- [ ] Time-series analysis

### [2.0.0] - Planned
- [ ] Backend integration
- [ ] User authentication
- [ ] Admin panel untuk update data
- [ ] Real-time data sync
- [ ] Progressive Web App (PWA)

---

## Version History

| Version | Date | Changes | Status |
|---------|------|---------|--------|
| 1.1.0 | 2025-11-24 | WS selector modal | ✅ Released |
| 1.0.0 | 2025-11-24 | Initial multi-WS release | ✅ Released |
| 0.9.0 | Before | Single WS (Bengawan Solo) | 🔄 Deprecated |

---

## Notes

- All dates in YYYY-MM-DD format
- Semantic versioning: MAJOR.MINOR.PATCH
- Keep this file updated with every release

## Contributors

- Development: GitHub Copilot & Team
- Data: Tim GIS
- Testing: Internal Team

---

*For detailed technical changes, see RINGKASAN-PERUBAHAN.md*
