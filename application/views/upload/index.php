<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-md-10">
        <h2 class="page-title">
            <i class="fas fa-file-upload"></i> Upload GeoJSON
        </h2>
        <p class="text-muted">Impor data spasial dari file GeoJSON</p>
    </div>
    <div class="col-md-2 text-right">
        <a href="<?= base_url('data') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<!-- Success/Error Messages -->
<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
        <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Upload Section -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-cloud-upload-alt"></i> Pilih File GeoJSON</h6>
            </div>
            <div class="card-body">
                <!-- Drag & Drop Zone -->
                <div class="upload-zone bg-light border-2 border-dashed rounded p-5 text-center"
                    id="upload_zone" style="min-height: 250px; cursor: pointer;">
                    <div class="upload-icon mb-3">
                        <i class="fas fa-file-import fa-3x text-primary"></i>
                    </div>
                    <h5 class="mb-2">Tarik dan lepas file GeoJSON</h5>
                    <p class="text-muted mb-0">atau klik untuk memilih file dari komputer</p>
                    <small class="text-muted d-block mt-3">Format: .geojson, .json | Ukuran maksimal: 50MB</small>
                </div>

                <!-- Hidden File Input -->
                <input type="file" id="file_input" accept=".geojson,.json" style="display: none;">

                <!-- Form -->
                <form method="post" id="upload_form" enctype="multipart/form-data">
                    <div class="form-group mt-4">
                        <label for="filename">Nama File <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="filename" readonly placeholder="File akan ditampilkan di sini">
                    </div>

                    <!-- Wilayah Sungai -->
                    <div class="form-group">
                        <label for="ws_id">Wilayah Sungai <span class="text-danger">*</span></label>
                        <select class="form-control" id="ws_id" name="ws_id" required>
                            <option value="">-- Pilih Wilayah --</option>
                            <?php foreach ($watersheds as $ws): ?>
                                <option value="<?= $ws['ws_id'] ?>"><?= $ws['nama_ws'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label for="deskripsi">Keterangan</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi"
                            rows="3" placeholder="Deskripsi atau catatan tentang upload ini..."></textarea>
                    </div>

                    <!-- Progress Bar (Hidden) -->
                    <div id="progress_section" style="display: none;" class="mt-4">
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated"
                                id="progress_bar" role="progressbar" style="width: 0%">
                                <span id="progress_text">0%</span>
                            </div>
                        </div>
                        <small class="text-muted d-block mt-2">
                            <i class="fas fa-spinner fa-spin"></i> Memproses file...
                        </small>
                    </div>

                    <!-- Upload Button -->
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary btn-lg btn-block" id="submit_btn">
                            <i class="fas fa-upload"></i> Upload File
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Info Section -->
    <div class="col-lg-4">
        <!-- File Info -->
        <div class="card mb-3" id="file_info" style="display: none;">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi File</h6>
            </div>
            <div class="card-body">
                <div class="info-row mb-2">
                    <small class="text-muted">Ukuran:</small>
                    <div id="file_size">-</div>
                </div>
                <div class="info-row mb-2">
                    <small class="text-muted">Jumlah Feature:</small>
                    <div id="feature_count">-</div>
                </div>
                <div class="info-row">
                    <small class="text-muted">Status:</small>
                    <div id="file_status" class="badge badge-info">Siap Upload</div>
                </div>
            </div>
        </div>

        <!-- Help Card -->
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-question-circle"></i> Format GeoJSON</h6>
            </div>
            <div class="card-body small">
                <p class="mb-2"><strong>Struktur yang Didukung:</strong></p>
                <ul class="mb-3">
                    <li>FeatureCollection</li>
                    <li>Polygon & MultiPolygon</li>
                    <li>Properties opsional</li>
                </ul>

                <p class="mb-2"><strong>Contoh Minimal:</strong></p>
                <pre style="background: #f5f5f5; padding: 8px; border-radius: 4px; font-size: 0.75rem;"><code>{
  "type": "FeatureCollection",
  "features": [{
    "type": "Feature",
    "geometry": {
      "type": "Polygon",
      "coordinates": [[[...], ...]]
    }
  }]
}</code></pre>

                <p class="mb-0 text-muted">
                    <i class="fas fa-lightbulb"></i>
                    Gunakan tools seperti geojson.io untuk membuat/validate file GeoJSON
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Upload History -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-history"></i> Riwayat Upload</h6>
            </div>
            <div class="card-body">
                <?php if (!empty($uploads)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nama File</th>
                                    <th>Wilayah</th>
                                    <th>Tanggal</th>
                                    <th>Features</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($uploads as $idx => $upload): ?>
                                    <tr>
                                        <td><?= $idx + 1 ?></td>
                                        <td><?= $upload['nama_file'] ?></td>
                                        <td>
                                            <small class="badge badge-secondary">
                                                <?= $upload['nama_ws'] ?>
                                            </small>
                                        </td>
                                        <td><?= date('d-m-Y H:i', strtotime($upload['created_at'])) ?></td>
                                        <td>
                                            <span class="badge badge-info">
                                                <?= $upload['jumlah_feature'] ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $status_class = [
                                                'pending' => 'warning',
                                                'processing' => 'info',
                                                'completed' => 'success',
                                                'error' => 'danger'
                                            ][$upload['status']] ?? 'secondary';
                                            ?>
                                            <span class="badge badge-<?= $status_class ?>">
                                                <?= ucfirst($upload['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($upload['status'] == 'completed'): ?>
                                                <button class="btn btn-sm btn-info" title="Lihat Data">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            <?php elseif ($upload['status'] == 'error'): ?>
                                                <button class="btn btn-sm btn-warning retry-upload"
                                                    data-upload-id="<?= $upload['upload_id'] ?>" title="Coba Lagi">
                                                    <i class="fas fa-redo"></i>
                                                </button>
                                            <?php endif; ?>
                                            <button class="btn btn-sm btn-danger delete-upload"
                                                data-upload-id="<?= $upload['upload_id'] ?>" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-folder-open fa-3x mb-3"></i>
                        <p>Belum ada riwayat upload</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const uploadZone = $('#upload_zone');
        const fileInput = $('#file_input');
        const uploadForm = $('#upload_form');
        const progressSection = $('#progress_section');

        // Click to select
        uploadZone.click(function() {
            fileInput.click();
        });

        // Drag & drop
        uploadZone.on('dragover', function(e) {
            e.preventDefault();
            $(this).addClass('bg-primary bg-opacity-10');
        });

        uploadZone.on('dragleave', function(e) {
            e.preventDefault();
            $(this).removeClass('bg-primary bg-opacity-10');
        });

        uploadZone.on('drop', function(e) {
            e.preventDefault();
            $(this).removeClass('bg-primary bg-opacity-10');

            const files = e.originalEvent.dataTransfer.files;
            if (files.length > 0) {
                handleFile(files[0]);
            }
        });

        // File input change
        fileInput.change(function() {
            if (this.files.length > 0) {
                handleFile(this.files[0]);
            }
        });

        function handleFile(file) {
            if (!file.name.match(/\.(geojson|json)$/i)) {
                alert('File harus berformat .geojson atau .json');
                return;
            }

            if (file.size > 50 * 1024 * 1024) {
                alert('Ukuran file terlalu besar (maksimal 50MB)');
                return;
            }

            $('#filename').val(file.name);
            $('#file_info').show();
            $('#file_size').text(formatBytes(file.size));

            // Read file to count features
            const reader = new FileReader();
            reader.onload = function(e) {
                try {
                    const geojson = JSON.parse(e.target.result);
                    const features = geojson.features ? geojson.features.length : 1;
                    $('#feature_count').text(features);
                } catch (err) {
                    $('#feature_count').text('Tidak dapat membaca');
                }
            };
            reader.readAsText(file);
        }

        function formatBytes(bytes) {
            if (bytes === 0) return '0 B';
            const k = 1024;
            const sizes = ['B', 'KB', 'MB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
        }

        // Form submission
        uploadForm.submit(function(e) {
            e.preventDefault();

            if (!fileInput[0].files.length) {
                alert('Silakan pilih file terlebih dahulu');
                return;
            }

            if (!$('#ws_id').val()) {
                alert('Silakan pilih wilayah sungai');
                return;
            }

            // Create FormData
            const formData = new FormData();
            formData.append('file', fileInput[0].files[0]);
            formData.append('ws_id', $('#ws_id').val());
            formData.append('deskripsi', $('#deskripsi').val());

            // Show progress
            progressSection.show();
            $('#submit_btn').prop('disabled', true);

            // AJAX Upload
            $.ajax({
                url: '<?= base_url('upload/process') ?>',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                xhr: function() {
                    const xhr = new window.XMLHttpRequest();
                    xhr.upload.addEventListener('progress', function(e) {
                        if (e.lengthComputable) {
                            const percentComplete = (e.loaded / e.total) * 100;
                            $('#progress_bar').css('width', percentComplete + '%');
                            $('#progress_text').text(Math.round(percentComplete) + '%');
                        }
                    }, false);
                    return xhr;
                },
                success: function(response) {
                    progressSection.hide();
                    alert('File berhasil diupload!');
                    location.reload();
                },
                error: function(xhr) {
                    progressSection.hide();
                    $('#submit_btn').prop('disabled', false);
                    alert('Gagal mengupload file: ' + xhr.responseText);
                }
            });
        });

        // Retry upload
        $(document).on('click', '.retry-upload', function() {
            const uploadId = $(this).data('upload-id');
            $.post('<?= base_url('upload/retry') ?>', {
                upload_id: uploadId
            }, function(response) {
                alert('Upload diproses ulang');
                location.reload();
            });
        });

        // Delete upload
        $(document).on('click', '.delete-upload', function() {
            if (!confirm('Hapus riwayat upload ini?')) return;

            const uploadId = $(this).data('upload-id');
            $.post('<?= base_url('upload/delete') ?>', {
                upload_id: uploadId
            }, function(response) {
                alert('Riwayat upload dihapus');
                location.reload();
            });
        });
    });
</script>