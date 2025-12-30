<style>
    #kt_table_groups_info {
        padding: 2.5rem !important;
    }
</style>
<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="py-3 py-lg-6 ">
        <!--begin::Toolbar container-->
        <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack ">
            <!--begin::Page title-->
            <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3 ">
                <!--begin::Title-->
                <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                    Update Kelompok Pegawai
                </h1>
                <!--end::Title-->
                <!--begin::Breadcrumb-->
                <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                    <!--begin::Item-->
                    <li class="breadcrumb-item text-muted">
                        Master Data
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-500 w-5px h-2px"></span>
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="breadcrumb-item text-muted">
                        <a href="<?= base_url('master/groups') ?>">
                            Kelompok Pegawai
                        </a>
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-500 w-5px h-2px"></span>
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="breadcrumb-item text-muted">
                        Update Kelompok Pegawai
                    </li>
                    <!--end::Item-->
                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Page title-->
            <!--begin::Actions-->
            <div class="d-flex align-items-center gap-2 gap-lg-3">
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
            <div class="col-12 col-md-2"></div>
            <div class="col-12 col-md-8">
                <!--begin::Card-->
                <div class="card">
                    <div class="card-body">
                        <form>
                            <div class="mb-5">
                                <label for="group_name" class="form-label fw-bold required">Nama Kelompok Pegawai</label>
                                <input type="text" class="form-control form-control-solid" id="group_name" name="group_name" placeholder="Masukkan Nama Kelompok Pegawai" value="<?= $group->NAME ?>">
                            </div>
                            <div class="mb-10">
                                <label for="group_employee" class="form-label fw-bold">Anggota Kelompok</label>
                                <div class="border border-2 p-10 rounded" style="max-height: 300px; overflow-y: auto;">
                                    <?php
                                    foreach ($positions as $pos) {
                                        $lvl = isset($pos['POSITION_LEVEL']) ? (int)$pos['POSITION_LEVEL'] : 1;
                                        $indent = max(0, $lvl - 1) * 10;
                                        $pos_name = isset($pos['NAME']) ? $pos['NAME'] : 'Nama Posisi';
                                        $pos_id = isset($pos['ID']) ? $pos['ID'] : 0;
                                        $pos_group_id = isset($pos['GROUP_ID']) ? $pos['GROUP_ID'] : null;
                                        $group_id = isset($group->ID) ? $group->ID : null;
                                        $is_same_group = ($pos_group_id && $group_id && strtolower($pos_group_id) === strtolower($group_id));
                                        $is_assigned_elsewhere = ($pos_group_id !== null && !$is_same_group);
                                        $checked = $is_same_group ? 'checked' : '';
                                        $disabled = $is_assigned_elsewhere ? 'disabled' : '';
                                        $pos_var_name = $is_assigned_elsewhere ? 'position_selected[]' : 'position[]';
                                        $pos_text_color = $is_assigned_elsewhere ? 'form-check-label' : '';
                                        $pos_disabled_notif = $is_assigned_elsewhere ? '<small class="text-danger">(Kelompok ' . $pos['GROUP_NAME'] . ')</small>' : '';
                                        echo '<div class="form-check form-check-custom form-check-solid mb-3 ps-' . $indent . '">';
                                        echo '<input class="form-check-input" type="checkbox" value="' . $pos_id . '" name="' . $pos_var_name . '" ' . $checked . ' ' . $disabled . '/>';
                                        echo '<label class="ms-2 ' . $pos_text_color . ' fw-bold" for="flexCheckChecked">';
                                        echo $pos_name . ' ' . $pos_disabled_notif;
                                        echo '</label>';
                                        echo '</div>';
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="mb-5 d-flex justify-content-end">
                                <input type="hidden" name="id" value="<?= $group->ID ?>">
                                <button type="submit" class="btn btn-primary">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
                <!--end::Card-->
            </div>
            <div class="col-12 col-md-2"></div>
        </div>


    </div>
</div>

<!-- MODAL START -->
<!-- begin::modal filter start -->
<div class="modal fade" tabindex="-1" id="modal_filter" data-bs-backdrop="static">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="form_filter_employee" method="get" action="<?= base_url('admin/employee'); ?>" class="form">
                <div class="modal-header">
                    <h3 class="modal-title">Filter</h3>

                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                    <!--end::Close-->
                </div>
                <div class="modal-body">
                    <div class="mb-5">
                        <label class="form-label fw-bold">Divisi / Posisi</label>
                        <select id="filter_division_position" name="division_position[]" class="form-select form-select-solid" multiple="multiple" data-selected='<?= json_encode($this->input->get("division_position") ?? []); ?>' data-allow-clear="true">
                        </select>
                    </div>
                    <div class="mb-5">
                        <label class="form-label fw-bold">Grade</label>
                        <select class="form-select form-select-solid" multiple data-control="select2" data-placeholder="Pilih Status Pengajuan" data-allow-clear="true">
                            <option value="1">Divisi Sumber Daya Manusia</option>
                            <option value="2">Divisi Teknik Informatika</option>
                            <option value="3">Divisi Produksi</option>
                            <option value="4">Divisi Pemasaran</option>
                            <option value="5">Divisi Keuangan</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" id="btn_reset_filter" class="btn btn-light">
                        Reset
                    </button>
                    <button type="submit" class="btn btn-primary">
                        Apply Filter
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end::modal filter end -->
<!-- MODAL END -->