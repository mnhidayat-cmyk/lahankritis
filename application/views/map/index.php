<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Peta Lahan Kritis Daerah Aliran Sungai</h5>
                <div>
                    <?php if ($this->auth_lib->is_data_entry() || $this->auth_lib->is_manager() || $this->auth_lib->is_admin()): ?>
                        <a href="<?= base_url('data/create') ?>" class="btn btn-sm btn-success me-2">
                            <i class="fa fa-plus"></i> Tambah Data
                        </a>
                    <?php endif; ?>
                    <?php if ($this->auth_lib->is_manager() || $this->auth_lib->is_admin()): ?>
                        <a href="<?= base_url('upload') ?>" class="btn btn-sm btn-info me-2">
                            <i class="fa fa-upload"></i> Import GeoJSON
                        </a>
                    <?php endif; ?>
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#filterModal">
                        <i class="fa fa-filter"></i> Filter
                    </button>
                </div>
            </div>
            <div class="card-body p-0">
                <!-- Map Container -->
                <div id="map" style="height: 600px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mt-3">
    <div class="col-md-3">
        <div class="card border-left-primary shadow-sm">
            <div class="card-body">
                <h6 class="text-muted small font-weight-bold">Total Lahan Kritis</h6>
                <h4 class="mb-0" id="stat_total"><?= number_format($total_lahan_kritis) ?></h4>
            </div>
        </div>
    </div>
    <?php if (!empty($stats_by_category)): ?>
        <?php foreach ($stats_by_category as $cat): ?>
            <div class="col-md-3">
                <div class="card border-left-warning shadow-sm">
                    <div class="card-body">
                        <h6 class="text-muted small font-weight-bold"><?= $cat['kategori_nama'] ?></h6>
                        <h4 class="mb-0"><?= $cat['total_count'] ?></h4>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Filter Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Wilayah Sungai</label>
                    <select class="form-select" id="filterWsId">
                        <option value="">-- Semua --</option>
                        <?php foreach ($watersheds as $ws): ?>
                            <option value="<?= $ws['wilayah_sungai_id'] ?>"><?= $ws['nama_wilayah'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select class="form-select" id="filterKategori">
                        <option value="">-- Semua --</option>
                        <option value="1">Sangat Kritis</option>
                        <option value="2">Kritis</option>
                        <option value="3">Agak Kritis</option>
                        <option value="4">Potensial Kritis</option>
                    </select>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="filterVerified">
                    <label class="form-check-label" for="filterVerified">
                        Hanya data terverifikasi
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" id="btnApplyFilter">Terapkan Filter</button>
            </div>
        </div>
    </div>
</div>

<!-- Leaflet CSS and JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet-draw/1.0.4/leaflet.draw.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-draw/1.0.4/leaflet.draw.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize map
        const map = L.map('map').setView([-7.0, 111.0], 7);

        // Add basemaps
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);

        // Layer group for lahan kritis data
        const lahanLayer = L.featureGroup();
        lahanLayer.addTo(map);

        // Load initial data
        loadMapData();

        // Filter button handler
        document.getElementById('btnApplyFilter').addEventListener('click', loadMapData);

        function loadMapData() {
            const wsId = document.getElementById('filterWsId').value;
            const kategoriId = document.getElementById('filterKategori').value;
            const verified = document.getElementById('filterVerified').checked ? 'true' : 'false';

            const params = new URLSearchParams({
                ws_id: wsId,
                kategori_id: kategoriId,
                verified_only: verified
            });

            fetch('<?= base_url("map/data") ?>?' + params)
                .then(response => response.json())
                .then(data => {
                    lahanLayer.clearLayers();

                    if (data.features && data.features.length > 0) {
                        const geoJsonLayer = L.geoJSON(data, {
                            onEachFeature: function(feature, layer) {
                                const props = feature.properties;
                                const popup = `
                                <strong>${props.nama}</strong><br>
                                Luas: ${props.luas_hektar} ha<br>
                                Kategori: ${props.kategori}<br>
                                Wilayah: ${props.ws_nama}<br>
                                <a href="<?= base_url('map/detail/') ?>${props.id}" class="btn btn-sm btn-primary mt-2">
                                    Detail
                                </a>
                            `;
                                layer.bindPopup(popup);
                            },
                            style: function(feature) {
                                const kategori = feature.properties.kategori;
                                let color = '#ff0000';

                                if (kategori === 'Sangat Kritis') color = '#d32f2f';
                                else if (kategori === 'Kritis') color = '#f57c00';
                                else if (kategori === 'Agak Kritis') color = '#fbc02d';
                                else if (kategori === 'Potensial Kritis') color = '#689f38';

                                return {
                                    color: color,
                                    weight: 2,
                                    opacity: 0.8,
                                    fillOpacity: 0.5
                                };
                            }
                        });

                        geoJsonLayer.addTo(lahanLayer);

                        // Fit bounds
                        if (lahanLayer.getLayers().length > 0) {
                            map.fitBounds(lahanLayer.getBounds());
                        }
                    }
                })
                .catch(error => {
                    console.error('Error loading data:', error);
                    alert('Gagal memuat data');
                });
        }

        // Legend
        const legend = L.control({
            position: 'bottomright'
        });
        legend.onAdd = function(map) {
            const div = L.DomUtil.create('div', 'info legend');
            div.innerHTML = `
            <strong>Kategori Kritis</strong><br>
            <span style="color: #d32f2f;">■</span> Sangat Kritis<br>
            <span style="color: #f57c00;">■</span> Kritis<br>
            <span style="color: #fbc02d;">■</span> Agak Kritis<br>
            <span style="color: #689f38;">■</span> Potensial Kritis
        `;
            return div;
        };
        legend.addTo(map);

        // Add styles for legend
        const style = document.createElement('style');
        style.textContent = `
        .info.legend {
            background: white;
            padding: 10px 15px;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
            font-size: 12px;
            line-height: 18px;
        }
    `;
        document.head.appendChild(style);
    });
</script>