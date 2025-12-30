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
                                 Tarif Kereta Api / Kapal Laut Khusus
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
                            <a href="<?php echo base_url('master/transportation_train'); ?>" class="btn btn-link">
                                <i class="ki-outline ki-arrow-left"></i>
                                Kembali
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

                        <div class="row mb-10">
                            <div class="col-12 col-md-1 col-lg-2"></div>
                            <div class="col-12 col-md-10 col-lg-8" id="wrapper">
                                <!-- Card 1: Master Tarif Kereta Api / Kapal Laut -->
                                <div class="card mb-5 mb-xl-10">
                                    <div class="card-header p-5">
                                        <div class="card-title m-0">
                                            <h3 class="fw-bold m-0">Tarif Kereta Api / Kapal Laut Khusus</h3>
                                        </div>
                                    </div>
                                    <div class="card-body p-5">
                                          <div class="row mb-5">
                                            <label for="inputEmail3" class="col-sm-3 col-form-label fw-bold required">Nama Tarif</label>
                                            <div class="col-sm-9">
                                              <input type="email" class="form-control form-control-solid" id="inputEmail3" placeholder="Masukkan Nama Tarif">
                                            </div>
                                          </div>
                                          <div class="row mb-5">
                                            <label for="inputEmail3" class="col-sm-3 col-form-label fw-bold required">Kota/Provinsi Asal</label>
                                            <div class="col-sm-9">
                                              <input type="email" class="form-control form-control-solid" id="inputEmail3" placeholder="Masukkan Nama Tarif">
                                            </div>
                                          </div>
                                          <div class="row mb-5">
                                            <label for="inputEmail3" class="col-sm-3 col-form-label fw-bold required">Kota/Provinsi Tujuan</label>
                                            <div class="col-sm-9">
                                              <input type="email" class="form-control form-control-solid" id="inputEmail3" placeholder="Masukkan Nama Tarif">
                                            </div>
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


                            </div>
                            <div class="col-12 col-md-1 col-lg-2"></div>
                        </div>

                        <!--end::Content container-->
                     </div>
                     <!--end::Content-->	
                  </div>

<!-- MODAL START -->
<!-- MODAL END -->