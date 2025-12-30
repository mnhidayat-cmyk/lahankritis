<div class="d-flex flex-column flex-column-fluid position-relative">
    <div id="map" class="m-0 h-100"></div>
    <div class="position-absolute p-5" style="z-index: 2; right: 0;max-width: 70%">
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
            </div>
        </div>
    </div>

    <!-- Info Overlay Panel (shows when clicking polygon) -->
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
                    <!-- Kategori / Tipe -->
                    <div class="mb-4">
                        <span id="overlay-type-label" class="text-muted fs-7">Kategori</span>
                        <div id="overlay-type" class="fw-bold fs-6">-</div>
                    </div>

                    <!-- Luas -->
                    <div class="mb-4">
                        <span class="text-muted fs-7">Luas Area</span>
                        <div id="overlay-luas" class="fw-bold text-gray-900 fs-6">0 m² / 0 ha</div>
                    </div>

                    <!-- Info Tambahan (DN / Jumlah Batang) -->
                    <div class="mb-4">
                        <span id="overlay-info-label" class="text-muted fs-7">Info Tambahan</span>
                        <div id="overlay-info" class="fw-bold text-gray-900 fs-6">-</div>
                    </div>

                    <!-- Koordinat -->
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
                        <span id="overlay-chart-label" class="text-muted fs-7 d-block mb-2">Luas Area (ha)</span>
                        <div id="overlay-chart" class="bg-light rounded" style="height: 120px; position: relative;">
                            <div id="overlay-chart-bar" class="position-absolute bottom-0 start-50 translate-middle-x" style="width: 80px; background: linear-gradient(to top, #f1416c 0%, #fd7e14 100%); border-radius: 5px 5px 0 0; height: 50%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="map-overlay" class="position-absolute p-5 d-none" style="z-index: 2;height: 100%;width: 30%">
        <div class="card w-100 h-100">
            <div id="map-overlay-body" class="card-body p-5 overflow-y-auto">
                <div class="d-flex align-items-center mb-10">
                    <!--begin::Symbol-->
                    <div class="symbol symbol-60px symbol-md-35px me-3">
                        <div class="symbol-label bg-light-primary">
                            <i class="ki-duotone ki-filter-search text-primary" style="font-size: 1.5rem;">
                                <span class="path1"></span>
                                <span class="path2"></span>
                                <span class="path3"></span>
                            </i>
                        </div>
                    </div>
                    <!--end::Symbol-->
                    <!--begin::Title-->
                    <div>
                        <div class="fs-3 text-gray-900 fw-bold">Hasil Pencarian</div>
                    </div>
                    <!--end::Title-->
                </div>
                <!--begin::Accordion-->
                <div class="accordion accordion-icon-toggle" id="kt_accordion_pemanfaatan">
                    <!--begin::Item-->
                    <div class="mb-5">
                        <!--begin::Header-->
                        <div class="accordion-header py-3 d-flex" data-bs-toggle="collapse" data-bs-target="#kt_accordion_2_item_1">
                            <span class="accordion-icon">
                                <i class="ki-duotone ki-arrow-right fs-4"><span class="path1"></span><span class="path2"></span></i>
                            </span>
                            <h3 class="fs-4 fw-semibold mb-0 ms-4">Titik Pemanfaatan (2)</h3>
                        </div>
                        <!--end::Header-->

                        <!--begin::Body-->
                        <div id="kt_accordion_2_item_1" class="fs-6 collapse show ps-10" data-bs-parent="#kt_accordion_2">
                            <!--begin::Item-->
                            <div class="d-flex flex-stack">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-30px me-4">
                                    <div class="symbol-label fs-4 fw-semibold bg-danger text-inverse-danger">P1</div>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Section-->
                                <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                    <!--begin:Author-->
                                    <div class="flex-grow-1 me-2">
                                        <a href="pages/user-profile/overview.html" class="text-gray-800 text-hover-primary fs-6 fw-bold">
                                            Perusahaan 1
                                        </a>
                                    </div>
                                    <!--end:Author-->
                                </div>
                                <!--end::Section-->
                            </div>
                            <!--end::Item-->
                            <!--begin::Separator-->
                            <div class="separator separator-dashed my-3 me-5"></div>
                            <!--end::Separator-->
                            <!--begin::Item-->
                            <div class="d-flex flex-stack">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-30px me-4">
                                    <div class="symbol-label fs-4 fw-semibold bg-danger text-inverse-danger">P1</div>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Section-->
                                <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                    <!--begin:Author-->
                                    <div class="flex-grow-1 me-2">
                                        <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">
                                            Perusahaan 2
                                        </a>
                                    </div>
                                    <!--end:Author-->
                                </div>
                                <!--end::Section-->
                            </div>
                            <!--end::Item-->
                        </div>
                        <!--end::Body-->
                    </div>
                    <!--end::Item-->
                </div>
                <!--end::Accordion-->
                <!--begin::Accordion-->
                <div class="accordion accordion-icon-toggle" id="kt_accordion_ruas">
                    <!--begin::Item-->
                    <div class="mb-5">
                        <!--begin::Header-->
                        <div class="accordion-header py-3 d-flex" data-bs-toggle="collapse" data-bs-target="#kt_accordion_2_item_2">
                            <span class="accordion-icon">
                                <i class="ki-duotone ki-arrow-right fs-4"><span class="path1"></span><span class="path2"></span></i>
                            </span>
                            <h3 class="fs-4 fw-semibold mb-0 ms-4">Ruas Sungai (5)</h3>
                        </div>
                        <!--end::Header-->

                        <!--begin::Body-->
                        <div id="kt_accordion_2_item_2" class="collapse show fs-6 ps-10" data-bs-parent="#kt_accordion_2">
                            <!--begin::Item-->
                            <div class="d-flex flex-stack">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-30px me-4">
                                    <div class="symbol-label fs-4 fw-semibold bg-danger text-inverse-danger">B1</div>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Section-->
                                <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                    <!--begin:Author-->
                                    <div class="flex-grow-1 me-2">
                                        <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">
                                            Ruas Brantas 1
                                        </a>
                                    </div>
                                    <!--end:Author-->
                                </div>
                                <!--end::Section-->
                            </div>
                            <!--end::Item-->
                            <!--begin::Separator-->
                            <div class="separator separator-dashed my-3 me-5"></div>
                            <!--end::Separator-->
                            <!--begin::Item-->
                            <div class="d-flex flex-stack">
                                <!--begin::Symbol-->
                                <div class="symbol symbol-30px me-4">
                                    <div class="symbol-label fs-4 fw-semibold bg-danger text-inverse-danger">B2</div>
                                </div>
                                <!--end::Symbol-->
                                <!--begin::Section-->
                                <div class="d-flex align-items-center flex-row-fluid flex-wrap">
                                    <!--begin:Author-->
                                    <div class="flex-grow-1 me-2">
                                        <a href="#" class="text-gray-800 text-hover-primary fs-6 fw-bold">
                                            Ruas Brantas 2
                                        </a>
                                    </div>
                                    <!--end:Author-->
                                </div>
                                <!--end::Section-->
                            </div>
                            <!--end::Item-->
                        </div>
                        <!--end::Body-->
                    </div>
                    <!--end::Item-->
                </div>
                <!--end::Accordion-->
            </div>
        </div>
    </div>

</div>

<!-- begin::MODAL -->
<!-- begin::modal filter start -->
<div class="modal fade" tabindex="-1" id="modal_filter" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <div class="d-flex justify-content-between">
                    <div class="d-flex align-items-center mb-10">
                        <!--begin::Symbol-->
                        <div class="symbol symbol-60px symbol-md-50px me-3">
                            <div class="symbol-label bg-light-primary">
                                <i class="ki-duotone ki-filter-search text-primary" style="font-size: 2.5rem;">
                                    <span class="path1"></span>
                                    <span class="path2"></span>
                                    <span class="path3"></span>
                                </i>
                            </div>
                        </div>
                        <!--end::Symbol-->
                        <!--begin::Title-->
                        <div>
                            <div class="fs-3 text-gray-900 fw-bold">Pencarian & Filter</div>
                            <div class="fs-6 text-muted">Temukan data di peta</div>
                        </div>
                        <!--end::Title-->
                    </div>
                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                    <!--end::Close-->
                </div>
                <div class="mb-5">
                    <label class="form-label fw-bold">Kata Kunci</label>
                    <input type="text" class="form-control form-control-solid" placeholder="Cari Pemanfaat, Ruas Sungai">
                </div>
                <div class="mb-5">
                    <label class="form-label fw-bold">Jenis Objek</label>
                    <select class="form-select form-select-solid" multiple data-control="select2" data-placeholder="Pilih Jenis Objek" data-allow-clear="true">
                        <option value="1">Ruas Sungai</option>
                        <option value="2">Pemanfaat</option>
                    </select>
                </div>
                <div class="mb-5">
                    <label class="form-label fw-bold">Jenis Pemanfaatan</label>
                    <select class="form-select form-select-solid" multiple data-control="select2" data-placeholder="Pilih Jenis Pemanfaatan" data-allow-clear="true">
                        <option value="1">Industri</option>
                        <option value="2">Pertanian</option>
                        <option value="3">Perikanan</option>
                    </select>
                </div>
                <div class="mb-5">
                    <label class="form-label fw-bold">Status Izin</label>
                    <select class="form-select form-select-solid" multiple data-control="select2" data-placeholder="Pilih Status Pengajuan" data-allow-clear="true">
                        <option value="1">Memiliki Izin</option>
                        <option value="2">Kadaluarsa</option>
                        <option value="3">Proses Pengajuan</option>
                    </select>
                </div>
                <div class="mb-5">
                    <label class="form-label fw-bold">Wilayah Sungai</label>
                    <select class="form-select form-select-solid" multiple data-control="select2" data-placeholder="Pilih Wilayah Sungai" data-allow-clear="true">
                        <option value="1">Brantas</option>
                        <option value="2">Bengawan Solo</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light">Reset</button>
                <button type="button" class="btn btn-primary">Terapkan</button>
            </div>
        </div>
    </div>
</div>
<!-- end::modal filter end -->

<!-- start:MODAL SELECT WILAYAH SUNGAI -->
<div class="modal fade" tabindex="-1" id="modal_wilayah_sungai" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-light-primary">
                <div class="d-flex align-items-center">
                    <!--begin::Symbol-->
                    <div class="symbol symbol-50px symbol-md-40px me-3">
                        <div class="symbol-label bg-primary">
                            <i class="ki-duotone ki-geolocation text-white" style="font-size: 1.5rem;">
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                        </div>
                    </div>
                    <!--end::Symbol-->
                    <!--begin::Title-->
                    <div>
                        <h5 class="modal-title fw-bold">Pilih Wilayah Sungai</h5>
                        <p class="text-muted small mb-0">Klik untuk menampilkan batas dan informasi wilayah sungai</p>
                    </div>
                    <!--end::Title-->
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
<!-- end:MODAL SELECT WILAYAH SUNGAI -->

<!-- end::MODAL -->