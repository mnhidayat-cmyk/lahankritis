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
                                 Tarif Harian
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
                                    Tarif Harian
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
                                <div class="card mb-10">
                                    <div class="card-header py-7">
                                        <ul class="nav nav-tabs nav-line-tabs nav-line-tabs-2x fs-6">
                                            <li class="nav-item">
                                                <a href="<?= base_url('master/daily_rates/dinas')  ?>" class="nav-link fs-4 fw-bold">Tarif Harian (A)</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="<?= base_url('master/daily_rates/diklat')  ?>" class="nav-link active fs-4 fw-bold">Tarif Harian (B)</a>
                                            </li>
                                            <li class="nav-item">
                                                <a href="<?= base_url('master/daily_rates/setting')  ?>" class="nav-link fs-4 fw-bold">Pengaturan</a>
                                            </li>
                                        </ul>
                                        <div class="d-block w-100 pt-3 fs-6 text-gray-900">Tarif Uang Harian Perjalanan Dinas Dalam Negeri Dalam Rangka Pendidikan dan Pelatihan (Diklat)</div>
    								</div>
                                    <div class="card-body p-0 table-responsive">
                                        <table class="table table-row-dashed table-hover table-row-gray-200 align-middle fs-6 gy-5">
                                                <thead class="table-light fw-bold">
                                                    <tr>
                                                        <th class="ps-5">Wilayah</th>
                                                        <?php
                                                        // Ambil data mapping group_id yang dikirim dari controller
                                                        $groupNamesToId = [];
                                                        foreach ($groups as $group) {
                                                            $groupNamesToId[$group->NAME] = $group->ID;
                                                        }

                                                        foreach ($headers as $header){
                                                            if ($header === 'PROVINCE_ID') continue;
                                                            if ($header === 'WILAYAH') continue;

                                                            // Cek apakah header adalah nama Kelompok/Jabatan
                                                            $groupId = isset($groupNamesToId[$header]) ? $groupNamesToId[$header] : '';

                                                            $last_group = end($groups);
                                                            $class = $groupId == $last_group->ID ? ' pe-5' : '';

                                                            // Sematkan group_id pada header (gunakan header sebagai penanda kolom)
                                                            echo "<th data-group-id=\"" . htmlspecialchars($groupId) . "\" class=\"text-nowrap" . $class . "\">";
                                                            echo htmlspecialchars(str_replace(['_', 'DEWAN PENGAWAS'], [' ', 'DP'], $header));
                                                            echo "</th>";
                                                        }
                                                        ?>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    foreach($daily_rates as $daily_rate){
                                                        $provinceId = $daily_rate['PROVINCE_ID'];

                                                        echo "<tr data-province-id=\"{$provinceId}\">";

                                                        foreach ($daily_rate as $key => $value) {
                                                            if ($key == 'PROVINCE_ID') {
                                                                continue;
                                                            }
                                                            if ($key === 'WILAYAH') {
                                                                echo "<td class='fw-bold ps-5 text-nowrap'>" . htmlspecialchars($value) . "</td>";
                                                            }else{
                                                                // Gunakan $key (yang merupakan Nama Kelompok/Jabatan) untuk mencari ID Grup
                                                                $groupId = isset($groupNamesToId[$key]) ? $groupNamesToId[$key] : '';

                                                                $last_group = end($groups);
                                                                $class = $groupId == $last_group->ID ? ' pe-5' : '';

                                                                // Format nilai untuk input (hapus koma/titik format Rupiah untuk perhitungan)
                                                                $inputValue = (int)$value;

                                                                echo "<td data-group-name='{$key}' class='{$class}'>";
                                                                echo "<div class='input-group input-group-solid input-group-sm mb-5' style='min-width: 200px;'>";
                                                                echo "<span class='input-group-text'>Rp</span>";
                                                                echo "<input type='number' class='form-control rupiah-input' value='{$inputValue}' data-group-id='{$groupId}' data-original-value='{$inputValue}'>";
                                                                echo "</div>";
                                                                echo "</td>";
                                                            }
                                                        }
                                                        echo "</tr>";
                                                    }

                                                    ?>
                                                </tbody>
                                            </table>
                                    </div>
                                    <div class="card-footer d-flex justify-content-end">
                                        <button class="btn btn-primary w-25" id="bulk-update" data-trip-category="DIKLAT">Simpan</button>
                                    </div>
                                </div>
                        <!--end::Content container-->
                     </div>
                     <!--end::Content-->	
                  </div>

<!-- MODAL START -->
<!-- MODAL END -->