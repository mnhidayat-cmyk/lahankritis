<div class="d-flex flex-column flex-column-fluid position-relative">
    <div id="map" class="m-0 h-100"></div>

    <!-- Top Right Controls -->
    <div class="position-absolute p-5" style="z-index: 2; right: 0; max-width: 70%">
        <div class="w-100">
            <div class="card-body d-flex align-items-center">
                <div id="selected_ws_badge" class="bg-body p-2 rounded d-flex align-items-center shadow-lg fw-bold">
                    <i class="ki-outline ki-geolocation fs-2 me-2 text-gray-900"></i>
                    Wilayah: <strong class="ms-1" id="selected_ws_name">Belum dipilih</strong>
                </div>

                <button class="btn btn-info btn-sm ms-3" data-bs-toggle="modal" data-bs-target="#modal_wilayah_sungai" onclick="loadWatershedData()">
                    <i class="ki-outline ki-geolocation fs-2"></i>
                    Pilih Wilayah
                </button>

                <button class="btn btn-success btn-sm ms-2" id="btn_save_polygon" disabled>
                    <i class="ki-outline ki-check-circle fs-2"></i>
                    Simpan Polygon
                </button>
            </div>
        </div>
    </div>

    <!-- Info Overlay Panel (shows when clicking existing polygon) -->
    <div id="info-overlay" class="position-absolute p-4 d-none" style="z-index: 3; height: 100%; width: 380px; left: 0; top: 0;">
        <div class="card w-100 h-100 shadow-lg">
            <div class="card-body p-0 overflow-y-auto">
                <!-- Header with close button -->
                <div class="d-flex justify-content-between align-items-start p-4 pb-0">
                    <div class="d-flex align-items-center">
                        <div class="symbol symbol-50px me-3">
                            <div id="overlay-symbol" class="symbol-label fs-3 fw-bold bg-danger text-white">LK</div>
                        </div>
                        <div>
                            <h4 id="overlay-title" class="fw-bold mb-0 text-gray-900">Nama Area</h4>
                            <span id="overlay-subtitle" class="text-muted fs-7">Lahan Kritis</span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-icon btn-active-light-primary" onclick="closeInfoOverlay()">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </button>
                </div>

                <!-- Content -->
                <div class="p-4">
                    <!-- Kategori -->
                    <div class="mb-4">
                        <span class="text-muted fs-7">Kategori Kekritisan</span>
                        <div id="overlay-kategori" class="fw-bold fs-6">-</div>
                    </div>

                    <!-- Luas -->
                    <div class="mb-4">
                        <span class="text-muted fs-7">Luas Area</span>
                        <div id="overlay-luas" class="fw-bold text-gray-900 fs-6">0 m² / 0 ha</div>
                    </div>

                    <!-- DN -->
                    <div class="mb-4">
                        <span id="overlay-dn-label" class="text-muted fs-7">DN / Info Tambahan</span>
                        <div id="overlay-dn" class="fw-bold text-gray-900 fs-6">-</div>
                    </div>

                    <!-- Lokasi -->
                    <div class="mb-4">
                        <span class="text-muted fs-7">Koordinat</span>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">Latitude</small>
                                <div id="overlay-lat" class="fw-bold text-gray-900 fs-7">-</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Longitude</small>
                                <div id="overlay-lng" class="fw-bold text-gray-900 fs-7">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Separator -->
                    <div class="separator separator-dashed my-4"></div>

                    <!-- Chart -->
                    <div class="mb-4">
                        <span class="text-muted fs-7 d-block mb-2">Luas Lahan Kritis (ha)</span>
                        <div id="overlay-chart" class="bg-light rounded" style="height: 120px; position: relative;">
                            <div id="overlay-chart-bar" class="position-absolute bottom-0 start-50 translate-middle-x" style="width: 80px; background: linear-gradient(to top, #f1416c 0%, #fd7e14 100%); border-radius: 5px 5px 0 0; height: 50%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Left Side Panel - Form Input -->
    <div id="form-panel" class="position-absolute p-4 d-none" style="z-index: 4; left: 0; top: 80px; width: 350px;">
        <div class="card shadow-lg">
            <div class="card-header bg-primary">
                <h5 class="card-title text-white mb-0">
                    <i class="ki-outline ki-pencil me-2"></i>
                    Input Data Lahan Kritis
                </h5>
            </div>
            <div class="card-body">
                <form id="form_lahan_kritis">
                    <input type="hidden" id="ws_id" name="ws_id" value="">
                    <input type="hidden" id="geometry" name="geometry" value="">

                    <div class="mb-4">
                        <label class="form-label fw-bold required">Nama Lahan Kritis</label>
                        <input type="text" class="form-control form-control-solid" id="nama_lahan_kritis" name="nama_lahan_kritis" placeholder="Masukkan nama lahan kritis" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea class="form-control form-control-solid" id="deskripsi" name="deskripsi" rows="3" placeholder="Deskripsi lahan kritis"></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Luas (Hektar)</label>
                        <input type="number" class="form-control form-control-solid" id="luas_hektar" name="luas_hektar" step="0.01" readonly>
                        <small class="text-muted">Dihitung otomatis dari polygon</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Kategori Kekritisan</label>
                        <select class="form-select form-select-solid" id="kategori_id" name="kategori_id">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="1">Sangat Kritis</option>
                            <option value="2">Kritis</option>
                            <option value="3">Agak Kritis</option>
                            <option value="4">Potensial Kritis</option>
                            <option value="5">Tidak Kritis</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Jenis Vegetasi</label>
                        <select class="form-select form-select-solid" id="vegetasi_id" name="vegetasi_id">
                            <option value="">-- Pilih Vegetasi --</option>
                            <option value="1">Hutan</option>
                            <option value="2">Semak Belukar</option>
                            <option value="3">Padang Rumput</option>
                            <option value="4">Lahan Pertanian</option>
                            <option value="5">Lahan Kosong</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Tahun Survei</label>
                        <input type="number" class="form-control form-control-solid" id="tahun_survei" name="tahun_survei" value="<?= date('Y') ?>" min="2000" max="<?= date('Y') ?>">
                    </div>

                    <div class="separator separator-dashed my-5"></div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-light" id="btn_cancel">
                            <i class="ki-outline ki-cross"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-primary" id="btn_submit">
                            <i class="ki-outline ki-check"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Draw Instructions -->
    <div id="draw-instructions" class="position-absolute p-3" style="z-index: 2; bottom: 30px; left: 50%; transform: translateX(-50%);">
        <div class="bg-body rounded shadow-lg p-3 text-center">
            <i class="ki-outline ki-information-5 fs-3 text-primary me-2"></i>
            <span class="fw-bold">Petunjuk:</span> Gunakan tool <strong>polygon</strong> di sebelah kiri untuk menggambar area lahan kritis
        </div>
    </div>
</div>

<!-- MODAL SELECT WILAYAH SUNGAI -->
<div class="modal fade" tabindex="-1" id="modal_wilayah_sungai" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light-primary">
                <div class="d-flex align-items-center">
                    <div class="symbol symbol-50px symbol-md-40px me-3">
                        <div class="symbol-label bg-primary">
                            <i class="ki-duotone ki-geolocation text-white" style="font-size: 1.5rem;">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </div>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold">Pilih Wilayah Sungai</h5>
                        <p class="text-muted small mb-0">Pilih wilayah sungai untuk input data lahan kritis</p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <!-- Loading Spinner -->
                <div id="watershed_loading" class="text-center py-10">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mt-3">Memuat data wilayah sungai...</p>
                </div>

                <!-- Watershed Cards Container -->
                <div id="watershed_container" class="row g-4 d-none">
                    <!-- Will be populated by JavaScript -->
                </div>

                <!-- Error Message -->
                <div id="watershed_error" class="alert alert-danger d-none" role="alert">
                    <i class="ki-duotone ki-information-5 me-2"></i>
                    <span id="error_message">Gagal memuat data wilayah sungai</span>
                </div>
            </div>

            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>