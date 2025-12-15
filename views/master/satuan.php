<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Master Data Satuan</h1>
                
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="form-check form-switch me-3 d-flex align-items-center">
                        <input class="form-check-input me-2" type="checkbox" role="switch" id="filterSwitch" 
                            onchange="toggleFilter(this)" 
                            <?= ($filter == 'active') ? 'checked' : '' ?> >
                        <label class="form-check-label" for="filterSwitch">Hanya Aktif</label>
                    </div>

                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModal" onclick="clearForm()">
                        <i class="fas fa-plus"></i> Tambah Satuan
                    </button>
                </div>
            </div>

            <?php if(isset($_SESSION['flash_message'])): ?>
                <div class="alert alert-<?php echo $_SESSION['flash_type']; ?> alert-dismissible fade show">
                    <?php 
                        echo $_SESSION['flash_message']; 
                        unset($_SESSION['flash_message']);
                        unset($_SESSION['flash_type']);
                    ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="10%" class="text-center">No</th>
                                    <th>Nama Satuan</th>
                                    <th width="15%" class="text-center">Status</th>
                                    <th width="20%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($data_satuan)): ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                            Tidak ada data satuan
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($data_satuan as $index => $row): ?>
                                    <tr>
                                        <td class="text-center"><?= $index + 1 ?></td>
                                        <td><?= htmlspecialchars($row['nama_satuan']) ?></td>
                                        <td class="text-center">
                                            <?php if($row['status'] == 1): ?>
                                                <span class="badge bg-success rounded-pill">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary rounded-pill">Non-Aktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center">
                                                <button class="btn btn-warning me-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#formModal"
                                                        data-json='<?= json_encode($row) ?>'
                                                        onclick="editForm(this)"
                                                        title="Edit Satuan">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="index.php?page=satuan&delete_id=<?= $row['idsatuan'] ?>" 
                                                   class="btn btn-danger"
                                                   onclick="return confirm('Hapus satuan ini?')"
                                                   title="Hapus Satuan">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Form Satuan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?page=satuan" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="idsatuan" id="idsatuan">
                    
                    <div class="mb-3">
                        <label for="nama_satuan" class="form-label">Nama Satuan</label>
                        <input type="text" name="nama_satuan" id="nama_satuan" class="form-control" required placeholder="Contoh: Pcs, Box, Kg">
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Non-Aktif</option>
                        </select>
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
        document.getElementById('modalLabel').innerText = 'Tambah Satuan Baru';
        document.getElementById('idsatuan').value = '';
        document.getElementById('nama_satuan').value = '';
        document.getElementById('status').value = '1';
        document.getElementById('nama_satuan').focus();
    }

    function editForm(btn) {
        const data = JSON.parse(btn.getAttribute('data-json'));
        document.getElementById('modalLabel').innerText = 'Edit Satuan';
        document.getElementById('idsatuan').value = data.idsatuan;
        document.getElementById('nama_satuan').value = data.nama_satuan;
        document.getElementById('status').value = data.status;
        document.getElementById('nama_satuan').focus();
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.classList.remove('show');
                setTimeout(() => alert.remove(), 150);
            }, 5000);
        }
    });

    function toggleFilter(checkbox) {
        const status = checkbox.checked ? 'active' : 'all';
        window.location.href = 'index.php?page=satuan&filter=' + status;
    }
</script>

<?php require_once 'views/layouts/footer.php'; ?>