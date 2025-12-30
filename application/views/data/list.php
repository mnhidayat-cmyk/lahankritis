<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="page-title">
            <i class="fas fa-layer-group"></i> Data Lahan Kritis
        </h2>
        <p class="text-muted">Kelola dan verifikasi data lahan kritis</p>
    </div>
    <div class="col-md-4 text-right">
        <?php if ($this->auth_lib->is_data_entry() || $this->auth_lib->is_manager() || $this->auth_lib->is_admin()): ?>
            <a href="<?= base_url('data/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Data Baru
            </a>
        <?php endif; ?>
    </div>
</div>

<!-- Alerts -->
<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
<?php endif; ?>

<!-- Filter Section -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <h6 class="mb-0"><i class="fas fa-filter"></i> Filter Data</h6>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <label>Wilayah Sungai</label>
                <select id="filter_ws" class="form-control">
                    <option value="">Semua Wilayah</option>
                    <?php foreach ($watersheds as $ws): ?>
                        <option value="<?= $ws['ws_id'] ?>" <?= ($filters['ws_id'] == $ws['ws_id']) ? 'selected' : '' ?>>
                            <?= $ws['nama_ws'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label>Kategori Kritis</label>
                <select id="filter_kategori" class="form-control">
                    <option value="">Semua Kategori</option>
                    <option value="1" <?= ($filters['kategori_id'] == 1) ? 'selected' : '' ?>>Sangat Kritis</option>
                    <option value="2" <?= ($filters['kategori_id'] == 2) ? 'selected' : '' ?>>Kritis</option>
                    <option value="3" <?= ($filters['kategori_id'] == 3) ? 'selected' : '' ?>>Agak Kritis</option>
                    <option value="4" <?= ($filters['kategori_id'] == 4) ? 'selected' : '' ?>>Potensial Kritis</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>Status Verifikasi</label>
                <select id="filter_verified" class="form-control">
                    <option value="">Semua Status</option>
                    <option value="0" <?= ($filters['verified'] == 0) ? 'selected' : '' ?>>Belum Diverifikasi</option>
                    <option value="1" <?= ($filters['verified'] == 1) ? 'selected' : '' ?>>Terverifikasi</option>
                </select>
            </div>
            <div class="col-md-3">
                <label>&nbsp;</label>
                <button id="btn_filter" class="btn btn-info btn-block">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Total Data</h5>
                <h2 class="text-primary"><?= $total_records ?></h2>
                <small class="text-muted">Lahan Kritis</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Terverifikasi</h5>
                <h2 class="text-success">0</h2>
                <small class="text-muted">Data Valid</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Menunggu Verifikasi</h5>
                <h2 class="text-warning">0</h2>
                <small class="text-muted">Perlu Review</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <h5 class="card-title">Luas Total</h5>
                <h2 class="text-info">0 Ha</h2>
                <small class="text-muted">Hektar</small>
            </div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="card-header bg-light">
        <h6 class="mb-0"><i class="fas fa-table"></i> Daftar Data</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="data_table">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 20%">Nama Lahan</th>
                        <th style="width: 15%">Wilayah Sungai</th>
                        <th style="width: 12%">Kategori</th>
                        <th style="width: 10%">Luas (Ha)</th>
                        <th style="width: 12%">Status</th>
                        <th style="width: 16%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($lahan_list)): ?>
                        <?php $no = 1;
                        foreach ($lahan_list as $lahan): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <strong><?= substr($lahan['nama_area'], 0, 25) ?></strong>
                                    <?php if (strlen($lahan['nama_area']) > 25): ?>
                                        <br><small class="text-muted"><?= substr($lahan['nama_area'], 25, 20) ?>...</small>
                                    <?php endif; ?>
                                </td>
                                <td><?= $lahan['nama_ws'] ?? '-' ?></td>
                                <td>
                                    <?php
                                    $kategori_class = [
                                        1 => 'danger',
                                        2 => 'warning',
                                        3 => 'info',
                                        4 => 'secondary'
                                    ];
                                    $kategori_text = [
                                        1 => 'Sangat Kritis',
                                        2 => 'Kritis',
                                        3 => 'Agak Kritis',
                                        4 => 'Potensial'
                                    ];
                                    ?>
                                    <span class="badge badge-<?= $kategori_class[$lahan['kategori_id']] ?? 'secondary' ?>">
                                        <?= $kategori_text[$lahan['kategori_id']] ?? 'Unknown' ?>
                                    </span>
                                </td>
                                <td><?= number_format($lahan['luas_hektar'] ?? 0, 2) ?></td>
                                <td>
                                    <?php if ($lahan['is_verified'] == 1): ?>
                                        <span class="badge badge-success">
                                            <i class="fas fa-check"></i> Terverifikasi
                                        </span>
                                    <?php else: ?>
                                        <span class="badge badge-warning">
                                            <i class="fas fa-clock"></i> Menunggu
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?= base_url('data/edit/' . $lahan['lahan_kritis_id']) ?>" class="btn btn-sm btn-info" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?= base_url('map#' . $lahan['lahan_kritis_id']) ?>" class="btn btn-sm btn-primary" title="Lihat di Peta">
                                        <i class="fas fa-map"></i>
                                    </a>
                                    <?php if (!$lahan['is_verified'] && ($this->auth_lib->is_manager() || $this->auth_lib->is_admin())): ?>
                                        <button class="btn btn-sm btn-success verify-btn" data-id="<?= $lahan['lahan_kritis_id'] ?>" title="Verifikasi">
                                            <i class="fas fa-check-circle"></i>
                                        </button>
                                    <?php endif; ?>
                                    <?php if ($this->auth_lib->is_admin()): ?>
                                        <button class="btn btn-sm btn-danger delete-btn" data-id="<?= $lahan['lahan_kritis_id'] ?>" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox text-muted" style="font-size: 2em;"></i>
                                <p class="text-muted mt-2">Tidak ada data</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<?php if ($total_pages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= ($current_page == $i) ? 'active' : '' ?>">
                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                </li>
            <?php endfor; ?>
        </ul>
    </nav>
<?php endif; ?>

<!-- Scripts -->
<script>
    $(document).ready(function() {
        // Filter
        $('#btn_filter').click(function() {
            let ws_id = $('#filter_ws').val();
            let kategori_id = $('#filter_kategori').val();
            let verified = $('#filter_verified').val();

            let url = '<?= base_url('data') ?>';
            if (ws_id) url += '?ws_id=' + ws_id;
            if (kategori_id) url += (url.includes('?') ? '&' : '?') + 'kategori_id=' + kategori_id;
            if (verified) url += (url.includes('?') ? '&' : '?') + 'verified=' + verified;

            window.location.href = url;
        });

        // Verify
        $('.verify-btn').click(function() {
            let id = $(this).data('id');
            if (confirm('Verifikasi data ini?')) {
                $.post('<?= base_url('data/verify') ?>/' + id, function(response) {
                    location.reload();
                });
            }
        });

        // Delete
        $('.delete-btn').click(function() {
            let id = $(this).data('id');
            if (confirm('Hapus data ini? Aksi tidak dapat dibatalkan!')) {
                $.post('<?= base_url('data/delete') ?>/' + id, function(response) {
                    location.reload();
                });
            }
        });
    });
</script>