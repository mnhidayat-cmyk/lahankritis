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
                                 Akomodasi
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
                                    Akomodasi                                           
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
                                <!-- Card 1: Master Tarif Pesawat -->
                                <div class="card mb-10">
                                    <div class="card-header py-7">
                                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x fs-6">
                                            <li class="nav-item">
                                                <a class="nav-link active fs-4 fw-bold" data-bs-toggle="tab" href="#accomodation_master">Tarif Akomodasi</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link fs-4 fw-bold" data-bs-toggle="tab" href="#accomodation_settings">Pengaturan</a>
                                            </li>
                                        </ul>
    								</div>
                                    <div class="card-body p-0 tab-content">
                                        <div class="tab-pane fade show active table-responsive" id="accomodation_master" role="tabpanel">
                                            <table class="table table-row-dashed table-row-gray-200 align-middle fs-6 gy-5">
                                                <thead class="table-light fw-bold">
                                                    <tr>
                                                        <th class="p-5"></th>
                                                        <th class="p-5">Tarif Dasar</th>
                                                        <th class="p-5">Tarif Maksimal</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    foreach ($groups as $group){
                                                    ?>
                                                    <tr>
                                                        <td class="p-5 fw-bold"><?= $group['NAME'] ?></td>
                                                        <td class="p-5">
                                                            <div class="input-group input-group-solid input-group-sm mb-5">
                                                                  <span class="input-group-text" id="basic-addon2">Rp</span>
                                                                  <input type="text" class="form-control form-control-sm rupiah-input" value="<?= $group['MINIMUM_AMOUNT'] ?>" name="minimum_amount_<?= $group['ID'] ?>" data-old-value="<?= $group['MINIMUM_AMOUNT'] ?>" data-accommodation-id="<?= $group['ACCOMMODATION_ID'] ?>">
                                                              </div>
                                                        </td>
                                                        <td class="p-5">
                                                            <div class="input-group input-group-solid input-group-sm mb-5">
                                                                   <span class="input-group-text" id="basic-addon2">Rp</span>
                                                                  <input type="text" class="form-control form-control-sm rupiah-input" value="<?= $group['MAXIMUM_AMOUNT'] ?>" name="maximum_amount_<?= $group['ID'] ?>" data-old-value="<?= $group['MAXIMUM_AMOUNT'] ?>" data-accommodation-id="<?= $group['ACCOMMODATION_ID'] ?>">
                                                              </div>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                            <div class="p-5 d-flex flex-shrink-0 justify-content-between align-items-center">
                                                <div class="d-flex flex-shrink-0 ">
                                                    <i class="ki-outline ki-question fs-2 text-primary me-3"></i> Isikan "0" pada tarif maksimal jika tarif mengikuti nilai pada Bukti Transaksi (At Cost)
                                                </div>
                                                <button type="button" class="btn btn-primary btn-sm" id="form-bluk-update">Simpan Tarif</button>
                                            </div>
                                        </div>
                                        <div class="tab-pane fade p-10" id="accomodation_settings" role="tabpanel">
                                            <div class="row mb-5 align-items-top">
                                                <label for="accomodation_fee" class="col-12 col-md-4">Persentase Penggantian Akomodasi Tanpa Bukti</label>
                                                <div class="col-12 col-md-8">
                                                    <div class="input-group input-group-solid mb-5">
                                                        <input type="text" class="form-control form-control-solid" placeholder="00,00"/>
                                                        <span class="input-group-text" id="basic-addon2">%</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-5 align-items-top">
                                                <label for="accomodation_fee" class="col-12 col-md-4">Berdasarkan</label>
                                                <div class="col-12 col-md-8">
                                                    <select class="form-select form-select-solid" data-control="select2">
                                                        <option value="1">Tarif Dasar</option>
                                                        <option value="2">Tarif Maksimal</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="pt-5 d-flex flex-shrink-0 justify-content-end align-items-center">
                                                <button type="button" class="btn btn-primary btn-sm">Simpan Pengaturan</button>
                                            </div>
                                        </div>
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