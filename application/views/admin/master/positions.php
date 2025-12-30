<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="py-3 py-lg-6 ">
        <!--begin::Toolbar container-->
        <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack ">
            <!--begin::Page title-->
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3 ">
                <!--begin::Title-->
                <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                    Divisi & Jabatan
                </h1>
                <!--end::Title-->
                <!--begin::Breadcrumb-->
                <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                    <!--begin::Item-->
                    <li class="breadcrumb-item text-muted">
                        <a href="#" class="text-gray-600 text-hover-primary">Master Data</a>
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-500 w-5px h-2px"></span>
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="breadcrumb-item text-muted">
                        Divisi & Jabatan
                    </li>
                    <!--end::Item-->
                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Page title-->
            <!--begin::Actions-->
            <div class="d-flex align-items-center gap-2 gap-lg-3">
                <a href="javascript:void(0)" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal_create_position">
                    <i class="ki-outline ki-plus fs-2"></i>
                    Tambah Divisi & Jabatan
                </a>
            </div>
            <!--end::Actions-->
        </div>
        <!--end::Toolbar container-->
    </div>
    <!--end::Toolbar-->
    <!--begin::Content-->
    <div id="kt_app_content" class="app-content flex-column-fluid p-5">
        <!--begin::Content container-->
        <div class="row">
            <div class="col-12 col-md-1"></div>
            <div class="col-12 col-md-10">
                <!--begin::Card-->
                <div class="card">
                    <!--begin::Card header-->
                    <div class="card-header border-0 pt-6">
                        <!--begin::Search-->
                        <div class="d-flex align-items-center position-relative my-1 w-100">
                            <i class="ki-outline ki-magnifier fs-3 position-absolute ms-5"></i>
                            <input type="text" data-kt-user-table-filter="search" class="form-control form-control-solid ps-13" placeholder="Cari Divisi/Jabatan" />
                        </div>
                        <!--end::Search-->
                    </div>
                    <!--end::Card header-->
                    <!--begin::Card body-->
                    <div class="card-body py-4">
                        <!--begin::Table-->
                        <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_positions">
                            <thead>
                                <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                    <th>Nama Divisi/Jabatan</th>
                                    <th>Jumlah Pegawai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 fw-semibold">
                                <?php if (isset($position) && !empty($position)): ?>
                                    <?php foreach ($position as $pos): ?>
                                        <tr>
                                            <td class="d-flex align-items-center fw-bold">
                                                <?php $lvl = isset($pos['POSITION_LEVEL']) ? (int)$pos['POSITION_LEVEL'] : 1;
                                                $indent = max(0, $lvl - 1) * 20; ?>
                                                <div class="d-inline-block" style="padding-left: <?= $indent ?>px;">
                                                    <?php if (!empty($pos['PARENT_ID'])): ?><span class="me-2">↳</span><?php endif; ?>
                                                    <span><?= $pos['NAME'] ?></span>
                                                    <?php if (!empty($pos['PATH_NAME'])): ?><div class="text-muted fw-normal fs-7"><?= $pos['PATH_NAME'] ?></div><?php endif; ?>
                                                </div>
                                            </td>
                                            <td>99</td>
                                            <td>
                                                <a href="javascript:void(0);" class="btn btn-sm btn-icon btn-light-primary" data-bs-toggle="tooltip" data-bs-html="true" title="Edit">
                                                    <i class="ki-duotone ki-pencil fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </a>
                                                <a href="javascript:void(0);" class="btn btn-sm btn-icon btn-light-danger btn-delete" data-bs-toggle="tooltip" data-bs-html="true" title="Hapus" data-id="<?= $pos['ID'] ?>">
                                                    <i class="ki-duotone ki-trash fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                        <span class="path4"></span>
                                                        <span class="path5"></span>
                                                    </i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <!--end::Table-->
                    </div>
                    <!--end::Card body-->
                </div>
                <!--end::Card-->
            </div>
            <div class="col-12 col-md-1"></div>
        </div>


    </div>
</div>

<!-- MODAL START -->
<!-- begin::modal filter start -->
<div class="modal fade" tabindex="-1" id="modal_create_position" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <form>
                <div class="modal-header">
                    <h3 class="modal-title">Tambah Jabatan</h3>

                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                    <!--end::Close-->
                </div>
                <div class="modal-body">
                    <div class="mb-5">
                        <label class="form-label fw-bold">Nama Jabatan</label>
                        <input type="text" id="position_name" name="position_name" class="form-control form-control-solid" placeholder="Masukkan Nama Jabatan" />
                    </div>
                    <div class="mb-5">
                        <label for="position_grade" class="form-label fw-bold">Atasan Langsung</label>
                        <select class="form-select form-select-solid" data-control="select2" data-placeholder="Select an option" data-dropdown-parent="#modal_create_position" name="parent_id" data-allow-clear="true">
                            <option></option>
                            <?php if (isset($position) && !empty($position)): ?>
                                <?php foreach ($position as $pos): ?>
                                    <?php $lvl = isset($pos['POSITION_LEVEL']) ? (int)$pos['POSITION_LEVEL'] : 1;
                                    $pad = str_repeat('&nbsp;', max(0, $lvl - 1) * 4);
                                    $prefix = !empty($pos['PARENT_ID']) ? '↳ ' : ''; ?>
                                    <option value="<?= $pos['ID'] ?>" data-level="<?= $lvl ?>"><?= $pad . $prefix . $pos['NAME'] ?></option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary btn-sm">
                        Tambah
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end::modal filter end -->
<!-- MODAL END -->