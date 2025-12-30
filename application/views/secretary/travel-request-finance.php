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
                                          <a href="<?= base_url('esppd') ?>" class="text-gray-600 text-hover-primary">E-SPPD</a>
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

                          <!-- Card 1: Informasi Pemohon -->
                          <div class="card mb-5 mb-xl-10">
                              <div class="card-body p-5">
                                  <div class="d-flex flex-wrap flex-sm-nowrap">
                                      <div class="me-7 mb-4">
                                          <div class="symbol symbol-100px symbol-lg-120px symbol-fixed position-relative">
                                              <div class="symbol-label fs-3x fw-semibold bg-primary text-inverse-primary"><?= generate_initials($detail['EMPLOYEE_FULL_NAME']) ?></div>
                                          </div>
                                      </div>
                                      <div class="flex-grow-1">
                                          <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                                              <div class="d-flex flex-column">
                                                  <div class="d-flex align-items-center mb-2">
                                                      <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bold me-1"><?= $detail['EMPLOYEE_FULL_NAME'] ?></a>
                                                  </div>
                                                  <div class="d-flex flex-wrap fw-semibold fs-6 mb-4 pe-2">
                                                      <a href="#" class="d-flex align-items-center text-gray-500 text-hover-primary me-5 mb-2">
                                                          <i class="ki-outline ki-profile-circle fs-4 me-1"></i> <?= $detail['POSITION_NAME'] ?>
                                                      </a>
                                                      <a href="#" class="d-flex align-items-center text-gray-500 text-hover-primary mb-2">
                                                          <i class="ki-outline ki-sms fs-4 me-1"></i> NIP: <?= $detail['EMPLOYEE_ID'] ?>
                                                      </a>
                                                  </div>
                                              </div>
                                          </div>
                                      </div>
                                      <div class="d-flex">
                                          <div class="text-end">
                                              <span class="text-muted">Nomor Dokumen</span><br />
                                              <span class="fw-bold text-primary fs-3"><?= $detail['DOCUMENT_NUMBER'] == null ? 'Draft' : $detail['DOCUMENT_NUMBER'] ?></span>
                                          </div>
                                      </div>
                                  </div>
                              </div>
                              <div class="card-footer p-5">
                                  <div class="row">
                                      <div class="col-6">
                                          Status Pengajuan : <?= label_format('pre', $detail['PRE_STATUS']) ?>
                                      </div>
                                      <div class="col-6">
                                          Status Pembayaran : <?= label_format('post', $detail['POST_STATUS']) ?>
                                      </div>
                                  </div>
                              </div>
                          </div>

                          <!-- Tab -->
                          <div class="card mb-5 mb-xl-10" id="kt_expense_repeater">
                              <div class="card-header">
                                  <div class="card-title m-0">
                                      <h3 class="fw-bold m-0">Rincian Keuangan <?= count($detail['expense_claim_items']) ?></h3>
                                  </div>
                              </div>
                              <div class="card-body p-0">

                                  <?php
                                    if (count($detail['expense_claim_items']) > 0) {
                                    ?>
                                      <div class="table-responsive" style="min-height: auto; overflow-x: auto; -webkit-overflow-scrolling: touch;">
                                          <table class="table table-hover align-top table-sm" style="min-width: 900px;">
                                              <thead class="fw-bold bg-light">
                                                  <tr>
                                                      <th class="ps-3 ps-md-5" style="width: 300px;">Deskripsi</th>
                                                      <th style="width: 200px;">Kategori</th>
                                                      <th class="mw-70px text-center">Qty</th>
                                                      <th class="mw-70px">Satuan</th>
                                                      <th style="width: 200px;">Nilai</th>
                                                      <th class="mw-100px">Total</th>
                                                      <th>Bukti Transaksi</th>
                                                      <th class="pe-3 pe-md-5 text-center" style="width: 80px;">Aksi</th>
                                                  </tr>
                                              </thead>
                                              <tbody data-repeater-list="kt_expense_repeater">
                                                  <?php foreach ($detail['expense_claim_items'] as $claim): ?>
                                                      <tr class="border-bottom">
                                                          <td class="ps-3 ps-md-5">
                                                              <input type="text" class="form-control form-control-solid form-control-sm mb-2" name="description" placeholder="Deskripsi" value="<?= $claim->DESCRIPTION; ?>" disabled />
                                                              <input type="text" class="form-control form-control-solid form-control-sm" name="notes" placeholder="Keterangan Tambahan" value="<?= $claim->NOTES ?>" />

                                                          </td>
                                                          <td>
                                                              <select name="category" class="form-select form-select-solid form-select-sm" data-kt-repeater="select2" disabled>
                                                                  <option value="TRANSPORTATION" <?= $claim->EXPENSE_CATEGORY == 'TRANSPORTATION' ? 'selected' : '' ?>>Transportasi</option>
                                                                  <option value="ACCOMMODATION" <?= $claim->EXPENSE_CATEGORY == 'ACCOMMODATION' ? 'selected' : '' ?>>Akomodasi</option>
                                                                  <option value="DAILY_RATES" <?= $claim->EXPENSE_CATEGORY == 'DAILY_RATES' ? 'selected' : '' ?>>Uang Harian</option>
                                                                  <option value="OTHER" <?= $claim->EXPENSE_CATEGORY == 'OTHER' ? 'selected' : '' ?>>Lain-lain</option>
                                                              </select>
                                                          </td>
                                                          <td class="text-center">
                                                              <input type="number" class="form-control form-control-solid form-control-sm text-center" name="qty" placeholder="0" value="<?= $claim->QTY ?>" disabled />
                                                          </td>
                                                          <td>
                                                              <input type="text" class="form-control form-control-solid form-control-sm" name="unit" placeholder="Satuan" value="<?= $claim->UNIT_RATE ?>" disabled />
                                                          </td>
                                                          <td>
                                                              <input type="text" class="form-control form-control-solid form-control-sm" name="amount" placeholder="Nilai" value=" <?= number_format($claim->CLAIMED_AMOUNT, 0, ',', '.') ?>" />

                                                              <?php
                                                                if ($claim->EXPENSE_CATEGORY == 'TRANSPORTATION' || $claim->EXPENSE_CATEGORY == 'ACCOMMODATION') : ?>
                                                                  <?php
                                                                    if ($claim->MAX_ALLOWED_AMOUNT > 0) {
                                                                    ?>
                                                                      <small class="text-primary d-block mt-1">Klaim Maksimal <?= rupiah($claim->MAX_ALLOWED_AMOUNT) ?></small>
                                                                  <?php
                                                                    }
                                                                    ?>

                                                                  <small class="text-danger d-block mt-1">Tanpa Bukti Transaksi nilai klaim adalah 30% tarif lumpsum</small>
                                                              <?php endif; ?>
                                                          </td>
                                                          <td>
                                                              <span class="fw-semibold text-nowrap" data-total><?= rupiah($claim->CLAIMED_AMOUNT * $claim->QTY) ?></span>
                                                          </td>
                                                          <td>
                                                              <button type="button" class="btn btn-primary btn-upload-proof btn-sm text-nowrap">Unggah Bukti</button>
                                                              <input type="file" class="d-none form-control form-control-solid form-control-sm" accept="image/*,.pdf">
                                                          </td>
                                                          <td class="pe-3"></td>
                                                      </tr>
                                                  <?php endforeach; ?>
                                                  <tr data-repeater-item class="bg-repeater">
                                                      <td class="ps-3 ps-md-5">
                                                          <input type="text" class="form-control form-control-solid form-control-sm mb-2" name="description" placeholder="Deskripsi" />
                                                          <input type="text" class="form-control form-control-solid form-control-sm" name="notes" placeholder="Keterangan Tambahan" />
                                                      </td>
                                                      <td>
                                                          <select name="category" class="form-select form-select-solid form-select-sm" data-kt-repeater="select2">
                                                              <option value="TRANSPORTATION">Transportasi</option>
                                                              <option value="ACCOMMODATION">Akomodasi</option>
                                                              <option value="DAILY_RATES">Uang Harian</option>
                                                              <option value="OTHER" selected>Lain-lain</option>
                                                          </select>
                                                      </td>
                                                      <td class="text-center">
                                                          <input type="number" class="form-control form-control-solid form-control-sm text-center" name="qty" placeholder="0" />
                                                      </td>
                                                      <td>
                                                          <input type="text" class="form-control form-control-solid form-control-sm" name="unit" placeholder="Satuan" />
                                                      </td>
                                                      <td>
                                                          <input type="text" class="form-control form-control-solid form-control-sm" name="amount" placeholder="Nilai" />
                                                      </td>
                                                      <td>
                                                          <span class="fw-semibold text-nowrap" data-total>Rp. -</span>
                                                      </td>
                                                      <td>
                                                          <button type="button" class="btn btn-primary btn-upload-proof btn-sm text-nowrap">Unggah Bukti</button>
                                                          <input type="file" class="d-none form-control form-control-solid form-control-sm" accept="image/*,.pdf">
                                                      </td>
                                                      <td class="pe-3 pe-md-5 text-center">
                                                          <a href="javascript:;" data-repeater-delete class="btn btn-flex btn-light-danger btn-sm" data-bs-toggle="tooltip" data-bs-html="true" title="Hapus" data-bs-custom-class="tooltip-inverse">
                                                              <i class="ki-duotone ki-trash fs-4"><span class="path1"></span><span class="path2"></span><span class="path3"></span><span class="path4"></span><span class="path5"></span></i>
                                                          </a>
                                                      </td>
                                                  </tr>
                                              </tbody>
                                          </table>
                                      </div>
                                  <?php
                                    } else {
                                    ?>

                                      <div class="text-center py-10 px-3" id="empty-state">
                                          <i class="ki-duotone ki-note-2 d-block mb-4" style="font-size: 4rem; font-size: clamp(4rem, 10vw, 8rem);">
                                              <span class="path1"></span>
                                              <span class="path2"></span>
                                              <span class="path3"></span>
                                              <span class="path4"></span>
                                          </i>
                                          <span class="text-muted d-block mb-5 fs-6">Belum ada item pengeluaran</span>

                                          <button type="button" class="btn btn-primary btn-sm" id="btn-generate-claims" data-travel-request-id="<?= $detail['ID'] ?>">
                                              <i class="ki-outline ki-plus-square fs-2"></i> Input Rincian Keuangan
                                          </button>
                                      </div>

                                  <?php
                                    }

                                    ?>
                              </div>
                              <div class="card-footer p-5 d-flex justify-content-start">
                                  <?php

                                    if (count($detail['expense_claim_items']) > 0) {
                                    ?>
                                      <button type="button" class="btn btn-light-primary btn-sm" data-repeater-create>
                                          <i class="ki-outline ki-plus-square fs-2"></i> Tambah Item Manual
                                      </button>
                                  <?php
                                    }
                                    ?>
                              </div>
                          </div>

                          <div class="card">

                              <div class="card-body">
                                  <div class="row">
                                      <div class="col-12 col-md-6">
                                          <label for="pre_approver" class="form-label fw-bold d-block mb-0">Verifikator</label>
                                          <select class="form-select form-select-solid mt-5" data-control="select2" id="pre_approver" name="pre_approver" data-placeholder="Pilih Verifikator">
                                              <option></option>
                                              <?php foreach ($employees as $employee): ?>
                                                  <option value="<?= $employee['REF_ID'] ?>"><?= $employee['FULL_NAME'] . ' (' . $employee['REF_ID'] . ')' ?></option>
                                              <?php endforeach; ?>
                                          </select>
                                      </div>
                                      <div class="col-12 col-md-6">
                                          <label for="post_approver" class="form-label fw-bold d-block mb-0">Payment Approver</label>
                                          <select class="form-select form-select-solid mt-5" data-control="select2" id="post_approver" name="post_approver" data-placeholder="Pilih Payment Approver">
                                              <option></option>
                                              <?php foreach ($employees as $employee): ?>
                                                  <option value="<?= $employee['REF_ID'] ?>"><?= $employee['FULL_NAME'] . ' (' . $employee['REF_ID'] . ')' ?></option>
                                              <?php endforeach; ?>
                                          </select>
                                      </div>
                                  </div>
                              </div>
                              <div class="card-footer d-flex justify-content-end p-5">
                                  <button type="button" class="btn btn-primary">Simpan</button>
                                  <button type="button" class="btn btn-primary ms-3">Ajukan Verifikasi</button>
                              </div>
                          </div>

                          <!--end::Content container-->
                      </div>
                      <!--end::Content-->
                  </div>