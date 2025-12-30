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
                                 Tarif Kereta Api / Kapal Laut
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
                                    Transportasi                                            
                                 </li>
                                 <!--end::Item-->
                                 <!--begin::Item-->
                                 <li class="breadcrumb-item">
                                    <span class="bullet bg-gray-500 w-5px h-2px"></span>
                                 </li>
                                 <!--end::Item-->
                                 <!--begin::Item-->
                                 <li class="breadcrumb-item text-muted">
                                    Tarif Kereta Api / Kapal Laut                                            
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
                                <!-- Card 1: Master Tarif Kereta Api / Kapal Laut -->
                                <div class="card mb-5 mb-xl-10">
                                    <div class="card-header p-5">
                                        <div class="card-title m-0">
                                            <h3 class="fw-bold m-0">Master Tarif Kereta Api / Kapal Laut</h3>
                                        </div>
                                    </div>
                                    <div class="card-body p-0 table-responsive">
                                        <table class="table table-row-dashed table-row-gray-200 align-middle fs-6 gy-5">
                                            <thead class="table-light fw-bold">
                                                <tr>
                                                    <th class="p-5"></th>
                                                    <th class="p-5">Tarif Lumpsum</th>
                                                    <th class="p-5">Tarif Maksimal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="p-5 fw-bold">Kelompok A</td>
                                                    <td class="p-5">
                                                        <input type="text" class="form-control form-control-solid form-control-sm" placeholder="Masukkan Tarif Lumpsum">
                                                    </td>
                                                    <td class="p-5">
                                                        <input type="text" class="form-control form-control-solid form-control-sm" placeholder="Masukkan Tarif Maksimal">
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="p-5 fw-bold">Kelompok B</td>
                                                    <td class="p-5">
                                                        <input type="text" class="form-control form-control-solid form-control-sm" placeholder="Masukkan Tarif Lumpsum">
                                                    </td>
                                                    <td class="p-5">
                                                        <input type="text" class="form-control form-control-solid form-control-sm" placeholder="Masukkan Tarif Maksimal">
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="card-footer p-5 d-flex flex-shrink-0 justify-content-between align-items-center">
                                        <div class="d-flex flex-shrink-0 ">
                                            <i class="ki-outline ki-question fs-2 text-primary me-3"></i> Isikan "0" jika tarif mengikuti nilai pada Bukti Transaksi (At Cost)
                                        </div>
                                        <button type="button" class="btn btn-primary btn-sm">Simpan</button>
                                    </div>
                                </div>

                                <!-- Card 2: Master Tarif Kereta Api / Kapal Laut Khusus-->
                                <div class="card mb-5 mb-xl-10">
                                    <div class="card-header p-5">
                                        <div class="card-title m-0">
                                            <h3 class="fw-bold m-0">Master Tarif Kereta Api / Kapal Laut Khusus</h3>
                                            
                                        </div>
                                        <div class="card-toolbar">
                                                <a href="<?php echo base_url('master/transportation_train_special_case'); ?>" class="btn btn-sm btn-primary">
                                                    <i class="ki-outline ki-plus"></i>
                                                    Buat Tarif Khusus
                                                </a>
                                            </div>
                                    </div>
                                    <div class="card-body p-0 table-responsive">
                                        <table class="table table-row-dashed table-row-gray-200 align-middle fs-6 gy-5">
                                            <thead class="table-light fw-bold">
                                                <tr>
                                                    <th class="p-5">Nama Tarif</th>
                                                    <th class="p-5">Kota/Provinsi Asal</th>
                                                    <th class="p-5">Kota/Provinsi Tujuan</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="p-5 fw-bold">Pulau Jawa</td>
                                                    <td class="p-5">
                                                        <span class="fw-bold d-block">Jawa Barat</span>
                                                        <span class="fs-7 text-muted d-block">10 Destinasi Lain</span>
                                                    </td>
                                                    <td class="p-5">
                                                        <span class="fw-bold d-block">Jawa Barat</span>
                                                        <span class="fs-7 text-muted d-block">10 Destinasi Lain</span>
                                                    </td>
                                                    <td>
                                                        <a href="<?php echo base_url('master/transportation_train_special_case'); ?>" class="btn btn-sm btn-light-primary">
                                                            <i class="ki-outline ki-pencil"></i>
                                                            Edit
                                                        </a>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="p-5 fw-bold">Pulau Jawa</td>
                                                    <td class="p-5">
                                                        <span class="fw-bold d-block">Jawa Barat</span>
                                                        <span class="fs-7 text-muted d-block">10 Destinasi Lain</span>
                                                    </td>
                                                    <td class="p-5">
                                                        <span class="fw-bold d-block">Jawa Barat</span>
                                                        <span class="fs-7 text-muted d-block">10 Destinasi Lain</span>
                                                    </td>
                                                    <td>
                                                        <a href="<?php echo base_url('master/transportation_train_special_case'); ?>" class="btn btn-sm btn-light-primary">
                                                            <i class="ki-outline ki-pencil"></i>
                                                            Edit
                                                        </a>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="card-footer p-5 d-flex justify-content-end">
                                        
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
<!-- MODAL END -->