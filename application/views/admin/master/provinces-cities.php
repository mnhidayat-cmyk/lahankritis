<style>
    #kt_table_provinces_info{
        padding: 2.5rem!important;
    }
</style>
<div class="d-flex flex-column flex-column-fluid">
    <!--begin::Toolbar-->
    <div id="kt_app_toolbar" class="py-3 py-lg-6 " >
        <!--begin::Toolbar container-->
        <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack ">
            <!--begin::Page title-->
            <div  class="page-title d-flex flex-column justify-content-center flex-wrap me-3 ">
                <!--begin::Title-->
                <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                    Kota & Kabupaten di Provinsi <?= $province->NAME; ?>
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
                        Kota & Provinsi                                   
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="breadcrumb-item">
                        <span class="bullet bg-gray-500 w-5px h-2px"></span>
                    </li>
                    <!--end::Item-->
                    <!--begin::Item-->
                    <li class="breadcrumb-item text-muted">
                        Provinsi <?= $province->NAME; ?>                                 
                    </li>
                    <!--end::Item-->
                </ul>
                <!--end::Breadcrumb-->
            </div>
            <!--end::Page title-->
            <!--begin::Actions-->
            <div class="d-flex align-items-center gap-2 gap-lg-3">
                <!--begin::Button-->
                <a href="<?= base_url('master/provinces'); ?>" class="btn btn-secondary btn-sm">
                    <i class="ki-duotone ki-black-left"></i>
                    Kembali
                </a>
                <!--end::Button-->
                <!--begin::Button-->
                <button class="btn btn-primary btn-sm">
                    <i class="ki-outline ki-plus fs-3"></i>
                    Tambah Kota/Kabupaten
                </button>
                <!--end::Button-->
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
									<input type="text" data-kt-user-table-filter="search" class="form-control form-control-solid ps-13" placeholder="Cari Kota/Kabupaten" />
								</div>
								<!--end::Search-->
							</div>
							<!--end::Card header-->
						    <!--begin::Card body-->
							<div class="card-body py-4 p-0">
								<!--begin::Table-->
								<table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_provinces">
									<thead class="table-light">
										<tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                            <th class="ps-10">Kode</th>
											<th>Nama Kota/Kabupaten</th>
											<th></th>
										</tr>
									</thead>
									<tbody class="text-gray-600 fw-semibold">
                                    <?php if(isset($cities) && !empty($cities)): ?>
                                        <?php foreach($cities as $city): ?>
                                        <tr>
                                            <td class="ps-10"><?= $city->CODE ?></td>
                                            <td class="fw-bold">
                                                 <?= $city->NAME ?>
                                            </td>
                                            <td class="text-end pe-10">
                                                <a href="javascript:void(0);" class="btn btn-sm btn-icon btn-light-primary" data-bs-toggle="tooltip" data-bs-html="true" title="Edit">
                                                    <i class="ki-duotone ki-pencil fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </a>
                                                <a href="javascript:void(0);" class="btn btn-sm btn-icon btn-light-danger" data-bs-toggle="tooltip" data-bs-html="true" title="Hapus">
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