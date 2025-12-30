                  <div class="d-flex flex-column flex-column-fluid">
                     <!--begin::Toolbar-->
                     <div id="kt_app_toolbar" class="py-3 py-lg-6 " 
                        >
                        <!--begin::Toolbar container-->
                        <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack ">
                           <!--begin::Page title-->
                           <div  class="page-title d-flex flex-column justify-content-center flex-wrap me-3 ">
                              <!--begin::Title-->
                              <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                                 Pegawai
                              </h1>
                              <!--end::Title-->
                              <!--begin::Breadcrumb-->
                              <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                                 <!--begin::Item-->
                                 <li class="breadcrumb-item text-muted">
                                    <a href="#" class="text-gray-600 text-hover-primary">E-SPPD</a>                                        
                                 </li>
                                 <!--end::Item-->
                                 <!--begin::Item-->
                                 <li class="breadcrumb-item">
                                    <span class="bullet bg-gray-500 w-5px h-2px"></span>
                                 </li>
                                 <!--end::Item-->
                                 <!--begin::Item-->
                                 <li class="breadcrumb-item text-muted">
                                    Pegawai                                         
                                 </li>
                                 <!--end::Item-->
                              </ul>
                              <!--end::Breadcrumb-->
                           </div>
                           <!--end::Page title-->
                           <!--begin::Actions-->
                           <div class="d-flex align-items-center gap-2 gap-lg-3">
                            <button class="btn btn-sm btn-flex btn-secondary fw-bold" data-bs-toggle="modal" data-bs-target="#modal_filter">
                                    <i class="ki-outline ki-filter fs-6 text-muted me-1"></i> Filter
                                </button>
                           </div>
                           <!--end::Actions-->
                        </div>
                        <!--end::Toolbar container-->
                     </div>
                     <!--end::Toolbar-->                                        
                     <!--begin::Content-->
                     <div id="kt_app_content" class="app-content flex-column-fluid p-5">
                        <!--begin::Content container-->

                        <!--begin::Card-->
									<div class="card">
										<!--begin::Card header-->
										<div class="card-header border-0 pt-6">
											<!--begin::Search-->
												<div class="d-flex align-items-center position-relative my-1 w-100">
													<i class="ki-outline ki-magnifier fs-3 position-absolute ms-5"></i>
													<input type="text" data-kt-user-table-filter="search" class="form-control form-control-solid ps-13" placeholder="Cari Pegawai" />
												</div>
											<!--end::Search-->
										</div>
										<!--end::Card header-->
										<!--begin::Card body-->
										<div class="card-body py-4">
											<!--begin::Table-->
											<table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_users">
												<thead>
													<tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
														<th class="min-w-125px">Nama Lengkap</th>
														<th class="min-w-125px">Divisi & Jabatan</th>
														<th class="min-w-125px">E-SPPD</th>
														<th class="min-w-125px">Last Sync</th>
														<th class="text-end min-w-100px"></th>
													</tr>
												</thead>
												<tbody class="text-gray-600 fw-semibold">
                                                    <?php if(isset($employees) && !empty($employees)): ?>
                                                        <?php foreach($employees as $employee): ?>
                                                            <tr>
                                                                <td class="d-flex align-items-center">
                                                                    <!--begin:: Avatar -->
                                                                    <div class="symbol symbol-circle symbol-50px overflow-hidden me-3">
                                                                        <a href="<?= base_url('employee/detail/'.$employee['id']) ?>">
                                                                            <?php if($employee['avatar']['type'] == 'image'): ?>
                                                                                <div class="symbol-label">
                                                                                    <img src="<?= base_url($employee['avatar']['value']) ?>" alt="<?= $employee['name'] ?>" class="w-100" />
                                                                                </div>
                                                                            <?php else: ?>
                                                                                <div class="symbol-label fs-3 <?= $employee['avatar']['class'] ?>">
                                                                                    <?= $employee['avatar']['value'] ?>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                        </a>
                                                                    </div>
                                                                    <!--end::Avatar-->
                                                                    <!--begin::User details-->
                                                                    <div class="d-flex flex-column">
                                                                        <a href="<?= base_url('employee/detail/'.$employee['id']) ?>" class="text-gray-800 text-hover-primary mb-1 fw-bold"><?= $employee['name'] ?></a>
                                                                        <span><?= $employee['nip'] ?></span>
                                                                    </div>
                                                                    <!--begin::User details-->
                                                                </td>
                                                                <td>
                                                                    <span class="fw-bold d-block"><?= $employee['position'] ?></span>
                                                                    <span class="text-muted"><?= $employee['division'] ?></span>
                                                                </td>
                                                                <td><?= $employee['travel_request_count'] ?></td>
                                                                <td><?= $employee['last_sync'] ?></td>
                                                                <td class="text-end">
                                                                    <button class="btn btn-light-success btn-sm"><i class="ki-outline ki-arrows-circle"></i> Sync</button>
                                                                    <a href="<?= base_url('employee/detail/'.$employee['id']) ?>" class="btn btn-light-primary btn-sm"><i class="ki-outline ki-eye"></i> Lihat Detail</a>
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