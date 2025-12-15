<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Master Data Margin</h1>
                
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="form-check form-switch me-3 d-flex align-items-center">
                        <input class="form-check-input me-2" type="checkbox" role="switch" id="filterSwitch" 
                            onchange="toggleFilter(this)" 
                            <?= ($filter == 'active') ? 'checked' : '' ?> >
                        <label class="form-check-label" for="filterSwitch">Hanya Aktif</label>
                    </div>

                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModal" onclick="clearForm()">
                        <i class="fas fa-plus"></i> Tambah Margin
                    </button>
                </div>
            </div>

            <?php if(isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['flash_type']; ?> alert-dismissible fade show">
                    <?= $_SESSION['flash_message']; unset($_SESSION['flash_message']); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th width="10%" class="text-center">No</th>
                            <th>Persentase Profit (%)</th>
                            <th>Status</th>
                            <th>Dibuat/Diedit Oleh</th>
                            <th>Tanggal Update</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data_margin as $index => $row): ?>
                        <tr>
                            <td width="10%" class="text-center"><?= $index + 1 ?></td>
                            <td><strong><?= $row['persen'] ?>%</strong></td>
                            <td>
                                <?php if($row['status'] == 1): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Non-Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($row['dibuat_oleh']) ?></td>
                            <td><?= date('d M Y H:i', strtotime($row['updated_at'])) ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#marginModal"
                                        data-json='<?= json_encode($row) ?>'
                                        onclick="editForm(this)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="index.php?page=margin&delete_id=<?= $row['idmargin_penjualan'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Hapus margin ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="marginModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Form Margin</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?page=margin" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="idmargin_penjualan" id="idmargin">
                    
                    <div class="mb-3">
                        <label class="form-label">Persentase Keuntungan (%)</label>
                        <input type="number" step="0.1" name="persen" id="persen" class="form-control" placeholder="Contoh: 10.5" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Non-Aktif</option>
                        </select>
                        <small class="text-muted">Hanya satu margin yang sebaiknya aktif dalam satu waktu (opsional).</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function clearForm() {
        document.getElementById('modalLabel').innerText = 'Tambah Margin';
        document.getElementById('idmargin').value = '';
        document.getElementById('persen').value = '';
        document.getElementById('status').value = '1';
    }

    function editForm(btn) {
        const data = JSON.parse(btn.getAttribute('data-json'));
        document.getElementById('modalLabel').innerText = 'Edit Margin';
        document.getElementById('idmargin').value = data.idmargin_penjualan;
        document.getElementById('persen').value = data.persen;
        document.getElementById('status').value = data.status;
    }

    function toggleFilter(checkbox) {
        const status = checkbox.checked ? 'active' : 'all';
        window.location.href = 'index.php?page=margin&filter=' + status;
    }
</script>

<?php require_once 'views/layouts/footer.php'; ?>