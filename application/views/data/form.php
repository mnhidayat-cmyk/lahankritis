<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="page-title">
            <i class="fas fa-pen-square"></i> <?= isset($lahan) ? 'Edit' : 'Tambah' ?> Data Lahan Kritis
        </h2>
    </div>
    <div class="col-md-4 text-right">
        <a href="<?= base_url('data') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<!-- Error Messages -->
<?php if (validation_errors()): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i>
        <strong>Ada Kesalahan:</strong>
        <?= validation_errors() ?>
        <button type="button" class="close" data-dismiss="alert">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Form Section -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Lahan</h6>
            </div>
            <div class="card-body">
                <form method="post" id="data_form">
                    <!-- Nama Area -->
                    <div class="form-group">
                        <label for="nama_lahan_kritis">Nama Lahan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_lahan_kritis" name="nama_lahan_kritis"
                            value="<?= isset($lahan) ? $lahan['nama_area'] : set_value('nama_lahan_kritis') ?>" required>
                        <small class="form-text text-muted">Nama atau deskripsi singkat area lahan kritis</small>
                    </div>

                    <!-- Wilayah Sungai -->
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="ws_id">Wilayah Sungai <span class="text-danger">*</span></label>
                            <select class="form-control" id="ws_id" name="ws_id" required>
                                <option value="">-- Pilih Wilayah --</option>
                                <?php foreach ($watersheds as $ws): ?>
                                    <option value="<?= $ws['ws_id'] ?>"
                                        <?= (isset($lahan) && $lahan['ws_id'] == $ws['ws_id']) || set_value('ws_id') == $ws['ws_id'] ? 'selected' : '' ?>>
                                        <?= $ws['nama_ws'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- Kategori Kritis -->
                        <div class="form-group col-md-6">
                            <label for="kategori_id">Kategori Kritis <span class="text-danger">*</span></label>
                            <select class="form-control" id="kategori_id" name="kategori_id" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="1" <?= (isset($lahan) && $lahan['kategori_id'] == 1) ? 'selected' : '' ?>>Sangat Kritis</option>
                                <option value="2" <?= (isset($lahan) && $lahan['kategori_id'] == 2) ? 'selected' : '' ?>>Kritis</option>
                                <option value="3" <?= (isset($lahan) && $lahan['kategori_id'] == 3) ? 'selected' : '' ?>>Agak Kritis</option>
                                <option value="4" <?= (isset($lahan) && $lahan['kategori_id'] == 4) ? 'selected' : '' ?>>Potensial Kritis</option>
                            </select>
                        </div>
                    </div>

                    <!-- Jenis Vegetasi -->
                    <div class="form-group">
                        <label for="jenis_vegetasi_id">Jenis Vegetasi</label>
                        <select class="form-control" id="jenis_vegetasi_id" name="jenis_vegetasi_id">
                            <option value="">-- Pilih Vegetasi --</option>
                            <option value="1" <?= (isset($lahan) && $lahan['vegetasi_id'] == 1) ? 'selected' : '' ?>>Hutan Rapat</option>
                            <option value="2" <?= (isset($lahan) && $lahan['vegetasi_id'] == 2) ? 'selected' : '' ?>>Hutan Sedang</option>
                            <option value="3" <?= (isset($lahan) && $lahan['vegetasi_id'] == 3) ? 'selected' : '' ?>>Hutan Jarang</option>
                            <option value="4" <?= (isset($lahan) && $lahan['vegetasi_id'] == 4) ? 'selected' : '' ?>>Semak Belukar</option>
                            <option value="5" <?= (isset($lahan) && $lahan['vegetasi_id'] == 5) ? 'selected' : '' ?>>Pertanian</option>
                            <option value="6" <?= (isset($lahan) && $lahan['vegetasi_id'] == 6) ? 'selected' : '' ?>>Padang Rumput</option>
                            <option value="7" <?= (isset($lahan) && $lahan['vegetasi_id'] == 7) ? 'selected' : '' ?>>Lahan Kosong</option>
                            <option value="8" <?= (isset($lahan) && $lahan['vegetasi_id'] == 8) ? 'selected' : '' ?>>Terbangun</option>
                        </select>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"
                            placeholder="Keterangan tambahan tentang lahan kritis..."><?= isset($lahan) ? $lahan['deskripsi'] : set_value('deskripsi') ?></textarea>
                    </div>

                    <!-- Luas -->
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="luas_hektar">Luas (Hektar)</label>
                            <input type="number" class="form-control" id="luas_hektar" name="luas_hektar"
                                step="0.01" value="<?= isset($lahan) ? $lahan['luas_hektar'] : set_value('luas_hektar') ?>">
                        </div>

                        <!-- Tahun Survey -->
                        <div class="form-group col-md-6">
                            <label for="tahun_survei">Tahun Survey</label>
                            <input type="number" class="form-control" id="tahun_survei" name="tahun_survei"
                                min="1990" max="2099" value="<?= isset($lahan) ? substr($lahan['tanggal_survey'], 0, 4) : date('Y') ?>">
                        </div>
                    </div>

                    <!-- Geometri WKT (Hidden) -->
                    <div class="form-group" style="display: none;">
                        <label for="geometry_wkt">Geometri WKT</label>
                        <textarea class="form-control" id="geometry_wkt" name="geometry_wkt" rows="4"></textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="form-group mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-save"></i> Simpan Data
                        </button>
                        <a href="<?= base_url('data') ?>" class="btn btn-secondary btn-lg">
                            <i class="fas fa-times"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Map Section -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-light">
                <h6 class="mb-0"><i class="fas fa-map"></i> Lokasi</h6>
            </div>
            <div class="card-body p-0">
                <div id="draw_map" style="height: 500px; border-radius: 4px;"></div>
            </div>
            <div class="card-footer bg-light">
                <small class="text-muted">
                    <i class="fas fa-info-circle"></i>
                    Gambar polygon area lahan di peta
                </small>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet & Leaflet Draw CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.css" />

<!-- Leaflet & Leaflet Draw JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-draw@1.0.4/dist/leaflet.draw.js"></script>

<script>
    $(document).ready(function() {
        // Initialize Map
        const map = L.map('draw_map').setView([-7.5, 110.5], 7);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Draw Control
        const drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);

        const drawControl = new L.Control.Draw({
            draw: {
                polygon: true,
                polyline: false,
                circle: false,
                rectangle: false,
                marker: false,
                circlemarker: false
            },
            edit: {
                featureGroup: drawnItems,
                remove: true
            }
        });
        map.addControl(drawControl);

        // Handle drawn items
        map.on('draw:created', function(e) {
            const layer = e.layer;
            drawnItems.addLayer(layer);
            updateGeometry();
        });

        map.on('draw:edited', function(e) {
            updateGeometry();
        });

        map.on('draw:deleted', function(e) {
            updateGeometry();
        });

        function updateGeometry() {
            const features = drawnItems.toGeoJSON().features;
            if (features.length > 0) {
                const geometry = features[0].geometry;
                const wkt = geometryToWKT(geometry);
                $('#geometry_wkt').val(wkt);
            }
        }

        function geometryToWKT(geometry) {
            if (geometry.type === 'Polygon') {
                const coords = geometry.coordinates[0]
                    .map(c => c[0] + ' ' + c[1])
                    .join(', ');
                return 'POLYGON((' + coords + '))';
            }
            return '';
        }

        // Form submission
        $('#data_form').submit(function(e) {
            const wkt = $('#geometry_wkt').val();
            if (!wkt) {
                e.preventDefault();
                alert('Silakan gambar area lahan di peta!');
                return false;
            }
        });
    });
</script>