                  <div class="d-flex flex-column flex-column-fluid">
                      <!--begin::Toolbar-->
                      <div id="kt_app_toolbar" class="py-3 py-lg-6 ">
                          <!--begin::Toolbar container-->
                          <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack ">
                              <!--begin::Page title-->
                              <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3 ">
                                  <!--begin::Title-->
                                  <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                                      Pengajuan Perjalanan Dinas
                                  </h1>
                                  <!--end::Title-->
                                  <!--begin::Breadcrumb-->
                                  <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                                      <!--begin::Item-->
                                      <li class="breadcrumb-item text-muted">
                                          Pengajuan Perjalanan Dinas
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
                                  <a href="<?= base_url('secretary/travel_request/create') ?>" class="btn btn-primary btn-sm">
                                      <i class="ki-duotone ki-plus fs-3"></i>
                                      Buat Pengajuan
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

                          <div class="row mb-5">
                              <div class="col-6 col-lg-3 col-md-6 py-5">
                                  <div class="d-flex align-items-center me-2">
                                      <!--begin::Symbol-->
                                      <div class="symbol symbol-60px symbol-md-70px me-3">
                                          <div class="symbol-label bg-light-info">
                                              <i class="ki-duotone ki-document text-info" style="font-size: 2.5rem;">
                                                  <span class="path1"></span>
                                                  <span class="path2"></span>
                                              </i>
                                          </div>
                                      </div>
                                      <!--end::Symbol-->
                                      <!--begin::Title-->
                                      <div>
                                          <div class="fs-6 text-muted fw-bold">Jumlah Pengajuan</div>
                                          <div class="fs-1 text-gray-900 fw-bold"><?= $statistic['TOTAL'] ?></div>
                                      </div>
                                      <!--end::Title-->
                                  </div>
                              </div>
                              <div class="col-6 col-lg-3 col-md-6 py-5">
                                  <div class="d-flex align-items-center me-2">
                                      <!--begin::Symbol-->
                                      <div class="symbol symbol-60px symbol-md-70px me-3">
                                          <div class="symbol-label bg-light-warning">
                                              <i class="ki-duotone ki-document text-warning" style="font-size: 2.5rem;">
                                                  <span class="path1"></span>
                                                  <span class="path2"></span>
                                              </i>
                                          </div>
                                      </div>
                                      <!--end::Symbol-->
                                      <!--begin::Title-->
                                      <div>
                                          <div class="fs-6 text-muted fw-bold">Menunggu Persetujuan</div>
                                          <div class="fs-1 text-gray-900 fw-bold"><?= $statistic['SUBMITTED'] ?></div>
                                      </div>
                                      <!--end::Title-->
                                  </div>
                              </div>
                              <div class="col-6 col-lg-3 col-md-6 py-5">
                                  <div class="d-flex align-items-center me-2">
                                      <!--begin::Symbol-->
                                      <div class="symbol symbol-60px symbol-md-70px me-3">
                                          <div class="symbol-label bg-light-success">
                                              <i class="ki-duotone ki-document text-success" style="font-size: 2.5rem;">
                                                  <span class="path1"></span>
                                                  <span class="path2"></span>
                                              </i>
                                          </div>
                                      </div>
                                      <!--end::Symbol-->
                                      <!--begin::Title-->
                                      <div>
                                          <div class="fs-6 text-muted fw-bold">Disetujui</div>
                                          <div class="fs-1 text-gray-900 fw-bold"><?= $statistic['APPROVED'] ?></div>
                                      </div>
                                      <!--end::Title-->
                                  </div>
                              </div>
                              <div class="col-6 col-lg-3 col-md-6 py-5">
                                  <div class="d-flex align-items-center me-2">
                                      <!--begin::Symbol-->
                                      <div class="symbol symbol-60px symbol-md-70px me-3">
                                          <div class="symbol-label bg-light-danger">
                                              <i class="ki-duotone ki-document text-danger" style="font-size: 2.5rem;">
                                                  <span class="path1"></span>
                                                  <span class="path2"></span>
                                              </i>
                                          </div>
                                      </div>
                                      <!--end::Symbol-->
                                      <!--begin::Title-->
                                      <div>
                                          <div class="fs-6 text-muted fw-bold">Ditolak</div>
                                          <div class="fs-1 text-gray-900 fw-bold"><?= $statistic['REJECTED'] ?></div>
                                      </div>
                                      <!--end::Title-->
                                  </div>
                              </div>
                          </div>

                          <div class="row">
                              <div class="col-12">
                                  <div class="card">
                                      <div class="card-header">
                                          <div class="card-toolbar flex-row-fluid justify-content-end gap-5">
                                              <!--begin::Search-->
                                              <div class="d-flex align-items-center position-relative my-1 ">
                                                  <i class="ki-outline ki-magnifier fs-1 position-absolute ms-4"></i>
                                                  <input type="text" data-kt-filter="search" class="form-control form-control-solid w-250px ps-14" placeholder="Cari Pengajuan" />
                                              </div>
                                              <!--end::Search-->
                                          </div>
                                      </div>
                                      <div class="card-body">
                                          <div class="table-responsive">
                                              <table id="table_travel_request" class="table table-row-bordered gy-5">
                                                  <thead>
                                                      <tr class="fw-semibold fs-6 text-muted">
                                                          <th>No</th>
                                                          <th>Pemohon</th>

                                                          <th>Mulai</th>
                                                          <th>Selesai</th>
                                                          <th>Kota Tujuan</th>
                                                          <th>Status Pengajuan</th>
                                                          <th>Status Pembayaran</th>
                                                          <th>Diajukan Pada</th>
                                                          <th></th>
                                                      </tr>
                                                  </thead>
                                                  <tbody class="align-middle">
                                                      <?php
                                                        foreach ($travel_requests as $travel_request) {

                                                        ?>
                                                          <tr>
                                                              <td><?= $travel_request['DOCUMENT_NUMBER'] == null ? 'Draft' : $travel_request['DOCUMENT_NUMBER'] ?></td>
                                                              <td>
                                                                  <span class="d-block fw-bold fs-6 text-nowrap"><?= $travel_request['EMPLOYEE_FULL_NAME'] ?></span>
                                                                  <span class="d-block text-gray-500 fs-7"><?= $travel_request['POSITION_NAME'] ?></span>
                                                              </td>
                                                              <td><?= $travel_request['DEPARTURE_DATE'] ?></td>
                                                              <td><?= $travel_request['RETURN_DATE'] ?></td>
                                                              <td>
                                                                  <?= destination_format($travel_request['ARRIVAL_CITY_NAME'], $travel_request['DESTINATION_COUNT']) ?>
                                                              </td>
                                                              <td>
                                                                  <?= label_format('pre', $travel_request['PRE_STATUS']) ?>
                                                              </td>
                                                              <td>
                                                                  <?= label_format('post', $travel_request['POST_STATUS']) ?>
                                                              </td>
                                                              <td class="text-muted fs-7">
                                                                  <?= $travel_request['CREATED_AT'] ?>
                                                              </td>
                                                              <td>
                                                                <a href="#" class="btn btn-light btn-active-light-primary btn-flex btn-center btn-sm" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions 
                                                                    <i class="ki-duotone ki-down fs-5 ms-1"></i></a>
                                                                    <!--begin::Menu-->
                                                                    <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
                                                                        <!--begin::Menu item-->
                                                                        <div class="menu-item px-3">
                                                                            <a href="<?= base_url('secretary/travel_request/' . $travel_request['ID'] . '/detail') ?>" class="menu-link px-3">Detail</a>
                                                                        </div>
                                                                        <!--end::Menu item-->
                                                                        <!--begin::Menu item-->
                                                                        <div class="menu-item px-3">
                                                                            <a href="<?= base_url('secretary/travel_request/' . $travel_request['ID'] . '/finance') ?>" class="menu-link px-3">Keuangan</a>
                                                                        </div>
                                                                        <!--end::Menu item-->
                                                                    </div>
                                                                    <!--end::Menu-->
                                                              </td>
                                                          </tr>

                                                      <?php
                                                        }
                                                        ?>
                                                  </tbody>
                                              </table>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>

                          <!--end::Content container-->
                      </div>
                      <!--end::Content-->
                  </div>

                  <!-- MODAL START -->
                  <!-- begin::modal filter start -->
                  <div class="modal fade" tabindex="-1" id="modal_filter" data-bs-backdrop="static">
                      <div class="modal-dialog">
                          <div class="modal-content">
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
                                      <label class="form-label fw-bold">Status Pengajuan</label>
                                      <select class="form-select form-select-solid" multiple data-control="select2" data-placeholder="Pilih Status Pengajuan" data-allow-clear="true">
                                          <option value="1">Menunggu Persetujuan</option>
                                          <option value="2">Disetujui</option>
                                          <option value="3">Ditolak</option>
                                      </select>
                                  </div>
                                  <div class="mb-5">
                                      <label class="form-label fw-bold">Status Pembayaran</label>
                                      <select class="form-select form-select-solid" multiple data-control="select2" data-placeholder="Pilih Status Pengajuan" data-allow-clear="true">
                                          <option value="1">Belum Diproses</option>
                                          <option value="2">Sedang Diproses</option>
                                          <option value="3">Revisi</option>
                                          <option value="4">Menunggu Pembayaran</option>
                                          <option value="5">Terbayar</option>
                                      </select>
                                  </div>
                                  <div class="mb-5">
                                      <label class="form-label fw-bold">Divisi</label>
                                      <select class="form-select form-select-solid" multiple data-control="select2" data-placeholder="Pilih Status Pengajuan" data-allow-clear="true">
                                          <option value="1">Divisi Sumber Daya Manusia</option>
                                          <option value="2">Divisi Teknik Informatika</option>
                                          <option value="3">Divisi Produksi</option>
                                          <option value="4">Divisi Pemasaran</option>
                                          <option value="5">Divisi Keuangan</option>
                                      </select>
                                  </div>
                                  <div class="mb-5">
                                      <label class="form-label fw-bold">Rentang Tanggal</label>
                                      <div id="kt_daterangepicker_4" class="form-control form-control-solid"></div>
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
                  <!-- MODAL END -->