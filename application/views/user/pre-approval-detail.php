                  <div class="d-flex flex-column flex-column-fluid">
                      <!--begin::Toolbar-->
                      <div id="kt_app_toolbar" class="py-3 py-lg-6 ">
                          <!--begin::Toolbar container-->
                          <div id="kt_app_toolbar_container" class="app-container container-fluid d-flex flex-stack ">
                              <!--begin::Page title-->
                              <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3 ">
                                  <!--begin::Title-->
                                  <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                                      Detail
                                  </h1>
                                  <!--end::Title-->
                                  <!--begin::Breadcrumb-->
                                  <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                                      <!--begin::Item-->
                                      <li class="breadcrumb-item text-muted">
                                          <a href="<?= base_url('travel_request') ?>" class="text-gray-600 text-hover-primary">Pengajuan Perjalanan Dinas</a>
                                      </li>
                                      <!--end::Item-->
                                      <!--begin::Item-->
                                      <li class="breadcrumb-item">
                                          <span class="bullet bg-gray-500 w-5px h-2px"></span>
                                      </li>
                                      <!--end::Item-->
                                      <!--begin::Item-->
                                      <li class="breadcrumb-item text-muted">
                                          Detail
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

                          <div class="row mb-10">
                              <div class="col-12 col-md-1 col-lg-2"></div>
                              <div class="col-12 col-md-10 col-lg-8" id="wrapper">
                                  <!-- Card 1: Informasi Pemohon -->
                                  <div class="card mb-5 mb-xl-10">
                                      <div class="card-header p-5">
                                          <div class="card-title m-0">
                                              <h3 class="fw-bold m-0">Informasi Pemohon</h3>
                                          </div>
                                          <div class="card-toolbar text-muted font-italic">
                                              Diajukan Pada 29/11/2025 11:00 WIB
                                          </div>
                                      </div>
                                      <div class="card-body p-5">
                                          <div class="d-flex flex-wrap flex-sm-nowrap">
                                              <div class="me-7 mb-4">
                                                  <div class="symbol symbol-100px symbol-lg-120px symbol-fixed position-relative">
                                                      <img src="<?= base_url('assets/media/avatars/300-1.jpg') ?>" alt="image" />
                                                  </div>
                                              </div>
                                              <div class="flex-grow-1">
                                                  <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                                      <div class="d-flex flex-column">
                                                          <div class="d-flex align-items-center mb-2">
                                                              <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bold me-1">John Doe </a>
                                                          </div>
                                                          <div class="d-flex flex-wrap fw-semibold fs-6 mb-4 pe-2">
                                                              <a href="#" class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                                                  <i class="ki-outline ki-profile-circle fs-4 me-1"></i> Divisi Pemasaran
                                                              </a>
                                                              <a href="#" class="d-flex align-items-center text-gray-500 text-hover-primary mb-2">
                                                                  <i class="ki-outline ki-sms fs-4 me-1"></i> NIP: 12345678
                                                              </a>
                                                          </div>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="d-flex">
                                                  <div class="text-end">
                                                      <span class="text-muted">Nomor Dokumen</span><br />
                                                      <span class="fw-bold text-primary fs-3">2/484/LP/03.02/XI/2025</span>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="card-footer p-5">
                                          <div class="row">
                                              <div class="col-6">
                                                  Status Pengajuan : <span class="badge badge-light-primary fs-7 me-2">Menunggu Persetujuan</span>
                                              </div>
                                              <div class="col-6">
                                                  Status Pembayaran : <span class="badge badge-light-secondary fs-7 me-2">Belum Diproses</span>
                                              </div>
                                          </div>
                                      </div>
                                  </div>

                                  <!-- Tab -->
                                  <div class="card mb-5 mb-xl-10">
                                      <div class="card-body p-0">
                                          <ul class="nav nav-tabs nav-line-tabs mb-5 fs-6">
                                              <li class="nav-item m-0 p-0">
                                                  <a class="nav-link fw-bold p-5 m-0 active" data-bs-toggle="tab" href="#kt_tab_pane_1">Pemberi Persetujuan</a>
                                              </li>
                                              <li class="nav-item m-0 p-0">
                                                  <a class="nav-link fw-bold p-5 m-0" data-bs-toggle="tab" href="#kt_tab_pane_2">Destinasi</a>
                                              </li>
                                              <li class="nav-item m-0 p-0">
                                                  <a class="nav-link fw-bold p-5 m-0" data-bs-toggle="tab" href="#kt_tab_pane_3">Lampiran Dokumen</a>
                                              </li>
                                              <li class="nav-item m-0 p-0">
                                                  <a class="nav-link fw-bold p-5 m-0" data-bs-toggle="tab" href="#kt_tab_pane_4">Rincian Keuangan</a>
                                              </li>
                                              <li class="nav-item m-0 p-0">
                                                  <a class="nav-link fw-bold p-5 m-0" data-bs-toggle="tab" href="#kt_tab_pane_5">Aktivitas</a>
                                              </li>
                                          </ul>

                                          <div class="tab-content" id="myTabContent">
                                              <div class="tab-pane fade show active p-5" id="kt_tab_pane_1" role="tabpanel">
                                                  <div class="row g-6">
                                                      <!-- Approver 1 -->
                                                      <div class="col-md-6">
                                                          <div class="d-flex align-items-center border border-dashed border-gray-300 rounded p-5">
                                                              <div class="symbol symbol-50px me-5">
                                                                  <img src="<?= base_url('assets/media/avatars/300-2.jpg') ?>" class="" alt="" />
                                                              </div>
                                                              <div class="flex-grow-1">
                                                                  <a href="javascript:void(0);" class="text-gray-900 fw-bold text-hover-primary fs-6">Sarah Connor <span class="text-primary">(Anda)</span></a>
                                                                  <span class="text-muted d-block fw-bold">Manager Pemasaran</span>
                                                              </div>
                                                          </div>
                                                      </div>
                                                      <!-- Approver 2 -->
                                                      <div class="col-md-6">
                                                          <div class="d-flex align-items-center border border-dashed border-gray-300 rounded p-5">
                                                              <div class="symbol symbol-50px me-5">
                                                                  <img src="<?= base_url('assets/media/avatars/300-3.jpg') ?>" class="" alt="" />
                                                              </div>
                                                              <div class="flex-grow-1">
                                                                  <a href="javascript:void(0);" class="text-gray-900 fw-bold text-hover-primary fs-6">John Doe</a>
                                                                  <span class="text-muted d-block fw-bold">Direktur Operasional</span>
                                                              </div>
                                                          </div>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="tab-pane fade p-0 pb-10" id="kt_tab_pane_2" role="tabpanel">
                                                  <table class="table table-bordered align-middle m-0 table-hover">
                                                      <tbody>
                                                          <tr>
                                                              <td class="text-center">
                                                                  1
                                                              </td>
                                                              <td>
                                                                  <span class="text-muted d-block">Kota Keberangkatan:</span>
                                                                  <span class="fw-bold">Kota Malang</span>
                                                                  <span class="text-muted d-block">29 Nov 2023</span>
                                                              </td>
                                                              <td>
                                                                  <span class="text-muted d-block">Transportasi:</span>
                                                                  <span class="fw-bold">
                                                                      Kereta Api/Kapal Laut
                                                                  </span>
                                                              </td>
                                                              <td>
                                                                  <span class="text-muted d-block">Kota Tujuan:</span>
                                                                  <span class="fw-bold">Kota Jakarta Pusat</span>
                                                                  <span class="text-muted d-block">Hingga 30 Nov 2023</span>
                                                              </td>
                                                          </tr>
                                                          <tr>
                                                              <td class="text-center">
                                                                  2
                                                              </td>
                                                              <td>
                                                                  <span class="text-muted d-block">Kota Keberangkatan:</span>
                                                                  <span class="fw-bold">Kota Jakarta Pusat</span>
                                                                  <span class="text-muted d-block">30 Nov 2023</span>
                                                              </td>
                                                              <td>
                                                                  <span class="text-muted d-block">Transportasi:</span>
                                                                  <span class="fw-bold">
                                                                      Kereta Api/Kapal Laut
                                                                  </span>
                                                              </td>
                                                              <td>
                                                                  <span class="text-muted d-block">Kota Tujuan:</span>
                                                                  <span class="fw-bold">Kota Bandung</span>
                                                                  <span class="text-muted d-block">Hingga 31 Nov 2023</span>
                                                              </td>
                                                          </tr>
                                                          <tr>
                                                              <td class="text-center">
                                                                  3
                                                              </td>
                                                              <td>
                                                                  <span class="text-muted d-block">Kota Keberangkatan:</span>
                                                                  <span class="fw-bold">Kota Bandung</span>
                                                                  <span class="text-muted d-block">31 Nov 2023</span>
                                                              </td>
                                                              <td>
                                                                  <span class="text-muted d-block">Transportasi:</span>
                                                                  <span class="fw-bold">
                                                                      Kereta Api/Kapal Laut
                                                                  </span>
                                                              </td>
                                                              <td>
                                                                  <span class="text-muted d-block">Kota Tujuan:</span>
                                                                  <span class="fw-bold">Kota Malang</span>
                                                                  <span class="text-muted d-block">31 Nov 2023</span>
                                                              </td>
                                                          </tr>
                                                      </tbody>
                                                  </table>
                                              </div>
                                              <div class="tab-pane fade p-5" id="kt_tab_pane_3" role="tabpanel">
                                                  <div class="row g-6">
                                                      <!-- Dokumen 1 -->
                                                      <div class="col-md-4 col-lg-12 col-xxl-4">
                                                          <div class="card h-100 border border-dashed border-gray-300 p-5">
                                                              <div class="d-flex align-items-center mb-4">
                                                                  <i class="ki-outline ki-file-pdf fs-1 text-danger me-3"></i>
                                                                  <div class="d-flex flex-column">
                                                                      <span class="fw-bold text-gray-800">Proposal.pdf</span>
                                                                      <span class="text-muted fs-7">2.5 MB</span>
                                                                  </div>
                                                              </div>
                                                              <a href="#" class="btn btn-sm btn-light-primary w-100">Download</a>
                                                          </div>
                                                      </div>
                                                      <!-- Dokumen 2 -->
                                                      <div class="col-md-4 col-lg-12 col-xxl-4">
                                                          <div class="card h-100 border border-dashed border-gray-300 p-5">
                                                              <div class="d-flex align-items-center mb-4">
                                                                  <i class="ki-outline ki-file-word fs-1 text-primary me-3"></i>
                                                                  <div class="d-flex flex-column">
                                                                      <span class="fw-bold text-gray-800">Itinerary.docx</span>
                                                                      <span class="text-muted fs-7">1.2 MB</span>
                                                                  </div>
                                                              </div>
                                                              <a href="#" class="btn btn-sm btn-light-primary w-100">Download</a>
                                                          </div>
                                                      </div>
                                                  </div>
                                              </div>
                                              <div class="tab-pane fade p-0" id="kt_tab_pane_4" role="tabpanel">
                                                  <table class="table table-hover align-middle">
                                                      <thead class="fw-bold1">
                                                          <tr>
                                                              <th class="ps-5">No</th>
                                                              <th>Deskripsi</th>
                                                              <th>Qty</th>
                                                              <th>Satuan</th>
                                                              <th>Nilai</th>
                                                              <th>Total</th>
                                                          </tr>
                                                      </thead>
                                                      <tbody>
                                                          <tr>
                                                              <td class="ps-5">1</td>
                                                              <td>
                                                                  <span class="fw-bold d-block">Transportasi: Kota Malang - Kota Jakarta Pusat</span>
                                                                  <span class="text-muted d-block">Keterangan Tambahan</span>
                                                                  <a href="#" target="_blank">Bukti Transaksi</a>
                                                              </td>
                                                              <td>1</td>
                                                              <td>Orang</td>
                                                              <td>Rp. 1.000.000</td>
                                                              <td>Rp. 1.000.000</td>
                                                          </tr>
                                                          <tr>
                                                              <td class="ps-5">2</td>
                                                              <td>
                                                                  <span class="fw-bold d-block">Transportasi: Kota Jakarta Pusat - Kota Bandung</span>
                                                                  <span class="text-muted d-block">Keterangan Tambahan</span>
                                                                  <a href="#" target="_blank">Bukti Transaksi</a>
                                                              </td>
                                                              <td>1</td>
                                                              <td>Orang</td>
                                                              <td>Rp. 500.000</td>
                                                              <td>Rp. 500.000</td>
                                                          </tr>
                                                          <tr>
                                                              <td class="ps-5">3</td>
                                                              <td>
                                                                  <span class="fw-bold d-block">Transportasi: Kota Bandung - Kota Malang</span>
                                                                  <span class="text-muted d-block">Keterangan Tambahan</span>
                                                                  <a href="#" target="_blank">Bukti Transaksi</a>
                                                              </td>
                                                              <td>1</td>
                                                              <td>Orang</td>
                                                              <td>Rp. 900.000</td>
                                                              <td>Rp. 900.000</td>
                                                          </tr>
                                                          <tr>
                                                              <td class="ps-5">4</td>
                                                              <td>
                                                                  <span class="fw-bold d-block">Akomodasi: Kota Jakarta Pusat</span>
                                                                  <span class="text-muted d-block">29-30 November 2025</span>
                                                                  <a href="#" target="_blank">Bukti Transaksi</a>
                                                              </td>
                                                              <td>1</td>
                                                              <td>Room</td>
                                                              <td>Rp. 700.000</td>
                                                              <td>Rp. 700.000</td>
                                                          </tr>
                                                          <tr>
                                                              <td class="ps-5">5</td>
                                                              <td>
                                                                  <span class="fw-bold d-block">Akomodasi: Kota Bandung</span>
                                                                  <span class="text-muted d-block">30-31 November 2025</span>
                                                                  <a href="#" target="_blank">Bukti Transaksi</a>
                                                              </td>
                                                              <td>1</td>
                                                              <td>Room</td>
                                                              <td>Rp. 700.000</td>
                                                              <td>Rp. 700.000</td>
                                                          </tr>
                                                          <tr>
                                                              <td class="ps-5">6</td>
                                                              <td>
                                                                  <span class="fw-bold d-block">Tarif Harian: Kota Jakarta Pusat</span>
                                                                  <span class="text-muted d-block">29-30 November 2025</span>
                                                              </td>
                                                              <td>1</td>
                                                              <td>Hari</td>
                                                              <td>Rp. 500.000</td>
                                                              <td>Rp. 500.000</td>
                                                          </tr>
                                                          <tr>
                                                              <td class="ps-5">7</td>
                                                              <td>
                                                                  <span class="fw-bold d-block">Tarif Harian: Kota Bandung</span>
                                                                  <span class="text-muted d-block">30-31 November 2025</span>
                                                              </td>
                                                              <td>2</td>
                                                              <td>Hari</td>
                                                              <td>Rp. 500.000</td>
                                                              <td>Rp. 1.000.000</td>
                                                          </tr>
                                                          <tr>
                                                              <td class="ps-5">8</td>
                                                              <td>
                                                                  <span class="fw-bold d-block">Lain-Lain: Gojek</span>
                                                                  <span class="text-muted d-block">Statisun Gambi ke Lokasi Acara</span>
                                                                  <a href="#" target="_blank">Bukti Transaksi</a>
                                                              </td>
                                                              <td>1</td>
                                                              <td>Orang</td>
                                                              <td>Rp. 30.000</td>
                                                              <td>Rp. 30.000</td>
                                                          </tr>
                                                      </tbody>
                                                  </table>
                                              </div>
                                              <div class="tab-pane fade p-5" id="kt_tab_pane_5" role="tabpanel">
                                                  <!--begin::Timeline items-->
                                                  <div class="timeline timeline-border-dashed">
                                                      <!--begin::Timeline item-->
                                                      <div class="timeline-item">
                                                          <!--begin::Timeline line-->
                                                          <div class="timeline-line"></div>
                                                          <!--end::Timeline line-->
                                                          <!--begin::Timeline icon-->
                                                          <div class="timeline-icon">
                                                              <i class="ki-duotone ki-basket fs-2 text-gray-500">
                                                                  <span class="path1"></span>
                                                                  <span class="path2"></span>
                                                                  <span class="path3"></span>
                                                                  <span class="path4"></span>
                                                              </i>
                                                          </div>
                                                          <!--end::Timeline icon-->
                                                          <!--begin::Timeline content-->
                                                          <div class="timeline-content mt-n1">
                                                              <!--begin::Timeline heading-->
                                                              <div class="pe-3 mb-5">
                                                                  <!--begin::Title-->
                                                                  <div class="fs-5 fw-semibold mb-2">John Doe Membuat Permohonan Perjalanan Dinas</div>
                                                                  <!--end::Title-->
                                                                  <!--begin::Description-->
                                                                  <div class="d-flex align-items-center mt-1 fs-6">
                                                                      <!--begin::Info-->
                                                                      <div class="text-muted me-2 fs-7">Placed at 4:23 PM</div>
                                                                      <!--end::Info-->
                                                                  </div>
                                                                  <!--end::Description-->
                                                              </div>
                                                              <!--end::Timeline heading-->
                                                          </div>
                                                          <!--end::Timeline content-->
                                                      </div>
                                                      <!--end::Timeline item-->
                                                      <!--begin::Timeline item-->
                                                      <div class="timeline-item">
                                                          <!--begin::Timeline line-->
                                                          <div class="timeline-line"></div>
                                                          <!--end::Timeline line-->
                                                          <!--begin::Timeline icon-->
                                                          <div class="timeline-icon">
                                                              <i class="ki-duotone ki-basket fs-2 text-gray-500">
                                                                  <span class="path1"></span>
                                                                  <span class="path2"></span>
                                                                  <span class="path3"></span>
                                                                  <span class="path4"></span>
                                                              </i>
                                                          </div>
                                                          <!--end::Timeline icon-->
                                                          <!--begin::Timeline content-->
                                                          <div class="timeline-content mt-n1">
                                                              <!--begin::Timeline heading-->
                                                              <div class="pe-3 mb-5">
                                                                  <!--begin::Title-->
                                                                  <div class="fs-5 fw-semibold mb-2">John Doe Membuat Permohonan Perjalanan Dinas</div>
                                                                  <!--end::Title-->
                                                                  <!--begin::Description-->
                                                                  <div class="d-flex align-items-center mt-1 fs-6">
                                                                      <!--begin::Info-->
                                                                      <div class="text-muted me-2 fs-7">Placed at 4:23 PM</div>
                                                                      <!--end::Info-->
                                                                  </div>
                                                                  <!--end::Description-->
                                                              </div>
                                                              <!--end::Timeline heading-->
                                                          </div>
                                                          <!--end::Timeline content-->
                                                      </div>
                                                      <!--end::Timeline item-->
                                                  </div>
                                                  <!--end::Timeline items-->
                                              </div>
                                          </div>
                                      </div>
                                  </div>

                                  <div class="row">
                                      <div class="col-6">
                                          <button class="btn btn-light-danger btn-lg w-100" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                              <i class="ki-duotone ki-cross fs-2x">
                                                  <span class="path1"></span>
                                                  <span class="path2"></span>
                                              </i>
                                              Tolak</button>
                                      </div>
                                      <div class="col-6">
                                          <button class="btn btn-primary btn-lg w-100">
                                              <i class="ki-duotone ki-double-check fs-2x">
                                                  <span class="path1"></span>
                                                  <span class="path2"></span>
                                              </i>
                                              Setujui</button>
                                      </div>
                                  </div>

                              </div>
                              <div class="col-12 col-md-1 col-lg-2"></div>
                          </div>

                          <!--end::Content container-->
                      </div>
                      <!--end::Content-->
                  </div>

                  <!-- MODAL START -->
                  <div class="modal fade" id="rejectModal" tabindex="-1" aria-labelledby="rejectModalLabel" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered">
                          <div class="modal-content">
                              <div class="modal-header">
                                  <h5 class="modal-title" id="rejectModalLabel">Alasan Penolakan</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                  <p>Silakan masukkan alasan penolakan:</p>
                                  <textarea class="form-control form-control-solid" id="rejectReason" rows="5"></textarea>
                              </div>
                              <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                  <button type="button" class="btn btn-danger">Tolak</button>
                              </div>
                          </div>
                      </div>
                  </div>
                  <!-- MODAL END -->