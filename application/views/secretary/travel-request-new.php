<style>
    .bg-repeater {
        transition: background-color 500ms ease;
    }

    .bg-repeater:hover {
        background-color: #f7faff;
    }
</style>
<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid p-5">
        <!--begin::Content container-->

        <div class="row mb-10">
            <div class="col-12 col-md-1"></div>
            <div class="col-12 col-md-10" id="wrapper">

                <form enctype="multipart/form-data">
                    <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3 mb-10">
                        <!--begin::Title-->
                        <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                            Formulir Pengajuan Perjalanan Dinas
                        </h1>
                        <!--end::Title-->
                        <!--begin::Breadcrumb-->
                        <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-muted">
                                <a href="<?= base_url('secretary/travel_request') ?>" class="text-gray-600 text-hover-primary">E-SPPD</a>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item">
                                <span class="bullet bg-gray-500 w-5px h-2px"></span>
                            </li>
                            <!--end::Item-->
                            <!--begin::Item-->
                            <li class="breadcrumb-item text-muted">
                                Formulir Pengajuan Perjalanan Dinas
                            </li>
                            <!--end::Item-->
                        </ul>
                        <!--end::Breadcrumb-->
                    </div>

                    <!-- Card 1: Informasi Pemohon -->
                    <div class="card mb-10">
                        <div class="card-header">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-900">Detail Pemohon</span>
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Nama Pemohon</label>
                                <div class="col-sm-9">
                                    <select name="requestor_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Pemohon">
                                        <option></option>
                                        <?php foreach ($employees as $employee): ?>
                                            <option value="<?= $employee['REF_ID'] ?>"><?= $employee['FULL_NAME'] . ' (' . $employee['REF_ID'] . ')' ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-3 col-form-label fw-bold">Jenis Perjalanan</label>
                                <div class="col-sm-9">
                                    <select name="travel_type" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Jenis Perjalanan">
                                        <option></option>
                                        <option value="dinas">Perjalanan Dinas Dalam Negeri</option>
                                        <option value="diklat">Perjalanan Dinas Dalam Rangka Pendidikan dan Pelatihan (Diklat)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Detail Perjalanan Dinas -->
                    <div class="card mb-10" id="kt_docs_repeater_advanced">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-900">Detail Perjalanan Dinas</span>
                                <span class="text-gray-500 mt-1 fw-semibold fs-6">Tambahkan satu atau lebih destinasi perjalanan</span>
                            </h3>
                            <div>
                                <button type="button" class="btn btn-light-primary btn-sm" data-repeater-create>
                                    <i class="ki-outline ki-plus-square fs-2"></i> Tambah Destinasi
                                </button>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <!--begin::Repeater-->
                            <div class="p-0">
                                <!--begin::Form group-->
                                <div class="form-group p-0">
                                    <div data-repeater-list="kt_docs_repeater_advanced" class="m-0 p-0">
                                        <div data-repeater-item class="m-0 bg-repeater">
                                            <div class="form-group row px-10 pt-5">
                                                <div class="col-12 col-lg-4 mb-5">
                                                    <div class="row">
                                                        <div class="mb-5 col-7 col-md-12">
                                                            <label class="form-label fw-bold">Kota Keberangkatan</label>
                                                            <select class="form-select form-select-solid" data-kt-repeater="select2" name="departure_city_code" data-placeholder="Pilih Kota Keberangkatan">
                                                                <option></option>
                                                                <?php foreach ($cities as $city): ?>
                                                                    <option value="<?= $city->CODE ?>"><?= $city->NAME ?></option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        <div class="mb-5 col-5 col-md-12">
                                                            <label class="form-label fw-bold">Tanggal Berangkat</label>
                                                            <input class="form-control form-control-solid" data-kt-repeater="datepicker" name="departure_date" placeholder="Pilih Tanggal Berangkat" />
                                                        </div>
                                                    </div>

                                                </div>
                                                <div class="col-12 col-lg-3 mb-5">
                                                    <label class="form-label fw-bold">Transportasi</label>
                                                    <select class="form-select form-select-solid" data-kt-repeater="select2" name="transport_type_id" data-placeholder="Pilih Transportasi">
                                                        <option></option>
                                                        <?php foreach ($transport_types as $transport_type): ?>
                                                            <option value="<?= $transport_type['ID'] ?>"><?= $transport_type['NAME'] ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-7 col-lg-4 mb-5">
                                                    <div class="mb-5">
                                                        <label class="form-label fw-bold">Kota Tujuan</label>
                                                        <select class="form-select form-select-solid" data-kt-repeater="select2" name="arrival_city_code" data-placeholder="Pilih Kota Keberangkatan">
                                                            <option></option>
                                                            <?php foreach ($cities as $city): ?>
                                                                <option value="<?= $city->CODE ?>"><?= $city->NAME ?></option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </div>
                                                    <div class="mb-5">
                                                        <label class="form-label fw-bold">Tanggal Pulang</label>
                                                        <input class="form-control form-control-solid" data-kt-repeater="datepicker" name="return_date" placeholder="Pilih Tanggal Berangkat" />
                                                    </div>
                                                </div>
                                                <div class="col-12 col-lg-1 mb-5">
                                                    <a href="javascript:;" data-repeater-delete class="btn btn-flex btn-light-danger mt-3 mt-md-9 w-100" data-bs-toggle="tooltip" data-bs-html="true" title="Hapus" data-bs-custom-class="tooltip-inverse">
                                                        <i class="ki-duotone ki-trash fs-3"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="separator separator-solid"></div>
                                        </div>
                                    </div>


                                </div>
                                <!--end::Form group-->
                            </div>
                            <!--end::Repeater-->
                        </div>
                        <div class="card-footer"></div>
                    </div>

                    <!-- Card 3: Lampiran -->
                    <div class="card mb-10">
                        <div class="card-header">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-900">Catatan</span>
                            </h3>
                        </div>
                        <div class="card-body">
                            <textarea class="form-control form-control-solid" name="note" rows="7" placeholder="Tambahkan catatan jika ada"></textarea>
                        </div>
                    </div>

                    <!-- Card 3: Lampiran -->
                    <div class="card mb-10">
                        <div class="card-header">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-900">Lampiran</span>
                            </h3>
                        </div>
                        <div class="card-body">
                            <!--begin::Dropzone-->
                            <div class="dropzone bg-body border border-dashed border-4 rounded-3" id="kt_dropzonejs_example_1">
                                <!--begin::Message-->
                                <div class="dz-message needsclick justify-content-center align-items-center py-10">
                                    <i class="ki-duotone ki-file-up fs-3x text-primary">
                                        <span class="path1"></span><span class="path2"></span>
                                    </i>

                                    <!--begin::Info-->
                                    <div class="ms-4">
                                        <h3 class="fs-5 fw-bold text-gray-900 mb-1">Tarik berkas disini atau klik untuk mengunggah</h3>
                                        <span class="fs-7 fw-semibold text-gray-500">Unggah sampai 10 berkas</span>
                                    </div>
                                    <!--end::Info-->
                                </div>
                            </div>
                            <!--end::Dropzone-->
                        </div>
                    </div>

                    <!-- Card 4: Persetujuan -->
                    <div class="card mb-10">
                        <div class="card-header">
                            <h3 class="card-title align-items-start flex-column">
                                <span class="card-label fw-bold text-gray-900">Persetujuan</span>
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 col-md-6">
                                    <label for="pre_approver" class="form-label fw-bold d-block mb-0">Pemberi Persetujuan Awal</label>
                                    <span class="form-text text-muted">Atasan yang berhak memberi persetujuan perjalanan dinas</span>
                                    <select class="form-select form-select-solid mt-5" data-control="select2" id="pre_approver" name="pre_approver" data-placeholder="Pilih Pemberi Persetujuan Awal">
                                        <option></option>
                                        <?php foreach ($employees as $employee): ?>
                                            <option value="<?= $employee['REF_ID'] ?>"><?= $employee['FULL_NAME'] . ' (' . $employee['REF_ID'] . ')' ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-6">
                                    <label for="post_approver" class="form-label fw-bold d-block mb-0">Pemberi Persetujuan Akhir</label>
                                    <span class="form-text text-muted">Atasan yang menyetujui pembayaran perjalanan dinas</span>
                                    <select class="form-select form-select-solid mt-5" data-control="select2" id="post_approver" name="post_approver" data-placeholder="Pilih Pemberi Persetujuan Akhir">
                                        <option></option>
                                        <?php foreach ($employees as $employee): ?>
                                            <option value="<?= $employee['REF_ID'] ?>"><?= $employee['FULL_NAME'] . ' (' . $employee['REF_ID'] . ')' ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="<?= base_url('secretary/travel_request') ?>" class="btn btn-light-secondary me-3">Batal</a>
                        <!-- <button type="submit" class="btn btn-light-primary me-3 btn-submit" data-type="draft">Simpan Draft</button> -->
                        <button type="submit" class="btn btn-primary btn-submit" data-type="submit">Ajukan Permintaan</button>
                    </div>
                </form>

            </div>
            <div class="col-12 col-md-1"></div>
        </div>

        <!--end::Content container-->
    </div>
    <!--end::Content-->
</div>

<!-- MODAL START -->
<!-- begin::modal filter start -->
<div class="modal fade" tabindex="-1" id="modal_cancel" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Alasan Pembatalan</h3>

                <!--begin::Close-->
                <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                </div>
                <!--end::Close-->
            </div>

            <div class="modal-body">
                <div class="mb-5">
                    <textarea rows="5" name="cancel_reason" id="cancel_reason" class="form-control form-control-solid" placeholder="Tuliskan Alasan Pembatalan"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </div>
</div>
<!-- end::modal filter end -->
<!-- MODAL END -->