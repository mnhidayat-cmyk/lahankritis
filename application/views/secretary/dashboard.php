                  <div class="d-flex flex-column flex-column-fluid">
                  	<!--begin::Toolbar-->
                  	<div id="kt_app_toolbar" class="app-toolbar  py-3 py-lg-6 ">
                  		<!--begin::Toolbar container-->
                  		<div id="kt_app_toolbar_container" class="app-container  container-fluid d-flex flex-stack ">
                  			<!--begin::Page title-->
                  			<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3 ">
                  				<!--begin::Title-->
                  				<h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                  					Dashboard
                  				</h1>
                  				<!--end::Title-->
                  				<!--begin::Breadcrumb-->
                  				<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                  					<!--begin::Item-->
                  					<li class="breadcrumb-item text-muted">
                  						Dashboard
                  					</li>
                  					<!--end::Item-->
                  				</ul>
                  				<!--end::Breadcrumb-->
                  			</div>
                  			<!--end::Page title-->
                  			<!--begin::Actions-->
                  			<div class="d-flex align-items-center gap-2 gap-lg-3">
                  				<span class="text-muted fs-7">Statistik Bulan November 2025</span>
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
                  						<div class="fs-1 text-gray-900 fw-bold">99999</div>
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
                  						<div class="fs-1 text-gray-900 fw-bold">99999</div>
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
                  						<div class="fs-1 text-gray-900 fw-bold">99999</div>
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
                  						<div class="fs-1 text-gray-900 fw-bold">99999</div>
                  					</div>
                  					<!--end::Title-->
                  				</div>
                  			</div>
                  		</div>

                  		<div class="row">
                  			<div class="col-12 col-md-5 col-lg-4">
                  				<!--begin::List Widget 2-->
                  				<div class="card card-xl-stretch mb-xl-8">
                  					<!--begin::Header-->
                  					<div class="card-header border-0">
                  						<h3 class="card-title fw-bold text-gray-900">Pengajuan Terbaru</h3>
                  						<div class="card-toolbar">
                  							<a href="<?= base_url('secretary/travel_request') ?>" class="btn btn-sm btn-light-primary">
                  								Lihat Semua
                  							</a>
                  						</div>
                  					</div>
                  					<!--end::Header-->
                  					<!--begin::Body-->
                  					<div class="card-body pt-2">
                  						<!--begin::Item-->
                  						<div class="d-flex align-items-center mb-7">
                  							<!--begin::Avatar-->
                  							<div class="symbol symbol-50px me-5">
                  								<img src="<?= base_url() ?>assets/media/avatars/300-6.jpg" class="" alt="" />
                  							</div>
                  							<!--end::Avatar-->
                  							<!--begin::Text-->
                  							<div class="flex-grow-1">
                  								<a href="#" class="text-gray-900 fw-bold text-hover-primary fs-6">Emma Smith</a>
                  								<span class="text-muted d-block fw-bold">Project Manager</span>
                  							</div>
                  							<!--end::Text-->
                  						</div>
                  						<!--end::Item-->
                  						<!--begin::Item-->
                  						<div class="d-flex align-items-center mb-7">
                  							<!--begin::Avatar-->
                  							<div class="symbol symbol-50px me-5">
                  								<img src="<?= base_url() ?>assets/media/avatars/300-5.jpg" class="" alt="" />
                  							</div>
                  							<!--end::Avatar-->
                  							<!--begin::Text-->
                  							<div class="flex-grow-1">
                  								<a href="#" class="text-gray-900 fw-bold text-hover-primary fs-6">Sean Bean</a>
                  								<span class="text-muted d-block fw-bold">PHP, SQLite, Artisan CLI</span>
                  							</div>
                  							<!--end::Text-->
                  						</div>
                  						<!--end::Item-->
                  						<!--begin::Item-->
                  						<div class="d-flex align-items-center mb-7">
                  							<!--begin::Avatar-->
                  							<div class="symbol symbol-50px me-5">
                  								<img src="<?= base_url() ?>assets/media/avatars/300-11.jpg" class="" alt="" />
                  							</div>
                  							<!--end::Avatar-->
                  							<!--begin::Text-->
                  							<div class="flex-grow-1">
                  								<a href="#" class="text-gray-900 fw-bold text-hover-primary fs-6">Brian Cox</a>
                  								<span class="text-muted d-block fw-bold">PHP, SQLite, Artisan CLI</span>
                  							</div>
                  							<!--end::Text-->
                  						</div>
                  						<!--end::Item-->
                  						<!--begin::Item-->
                  						<div class="d-flex align-items-center mb-7">
                  							<!--begin::Avatar-->
                  							<div class="symbol symbol-50px me-5">
                  								<img src="<?= base_url() ?>assets/media/avatars/300-9.jpg" class="" alt="" />
                  							</div>
                  							<!--end::Avatar-->
                  							<!--begin::Text-->
                  							<div class="flex-grow-1">
                  								<a href="#" class="text-gray-900 fw-bold text-hover-primary fs-6">Francis Mitcham</a>
                  								<span class="text-muted d-block fw-bold">PHP, SQLite, Artisan CLI</span>
                  							</div>
                  							<!--end::Text-->
                  						</div>
                  						<!--end::Item-->
                  						<!--begin::Item-->
                  						<div class="d-flex align-items-center">
                  							<!--begin::Avatar-->
                  							<div class="symbol symbol-50px me-5">
                  								<img src="<?= base_url() ?>assets/media/avatars/300-23.jpg" class="" alt="" />
                  							</div>
                  							<!--end::Avatar-->
                  							<!--begin::Text-->
                  							<div class="flex-grow-1">
                  								<a href="#" class="text-gray-900 fw-bold text-hover-primary fs-6">Dan Wilson</a>
                  								<span class="text-muted d-block fw-bold">PHP, SQLite, Artisan CLI</span>
                  							</div>
                  							<!--end::Text-->
                  						</div>
                  						<!--end::Item-->
                  					</div>
                  					<!--end::Body-->
                  				</div>
                  				<!--end::List Widget 2-->
                  			</div>
                  			<div class="col-12 col-md-7 col-lg-8">
                  				<!--begin::Charts Widget 3-->
                  				<div class="card card-xl-stretch mb-xl-8">
                  					<!--begin::Header-->
                  					<div class="card-header border-0 pt-5">
                  						<h3 class="card-title align-items-start flex-column">
                  							<span class="card-label fw-bold fs-3 mb-1">Statistik Pengajuan</span>
                  							<span class="text-muted fw-semibold fs-7">Data pengajuan</span>
                  						</h3>
                  					</div>
                  					<!--end::Header-->
                  					<!--begin::Body-->
                  					<div class="card-body">
                  						<!--begin::Chart-->
                  						<div id="kt_apexcharts_3" style="height: 305px;"></div>
                  						<!--end::Chart-->
                  					</div>
                  					<!--end::Body-->
                  				</div>
                  				<!--end::Charts Widget 3-->
                  			</div>
                  		</div>

                  		<!--end::Content container-->
                  	</div>
                  	<!--end::Content-->
                  </div>