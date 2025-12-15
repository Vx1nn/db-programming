<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Master Data Vendor</h1>
                
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="form-check form-switch me-3 d-flex align-items-center">
                        <input class="form-check-input me-2" type="checkbox" role="switch" id="filterSwitch" 
                            onchange="toggleFilter(this)" 
                            <?= ($filter == 'active') ? 'checked' : '' ?> >
                        <label class="form-check-label" for="filterSwitch">Hanya Aktif</label>
                    </div>

                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModal" onclick="clearForm()">
                        <i class="fas fa-plus"></i> Tambah Vendor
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

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th width="10%" class="text-center">No</th>
                            <th>Nama Vendor</th>
                            <th>Badan Hukum</th>
                            <th>Status</th>
                            <th>Terdaftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data_vendor as $index => $row): ?>
                        <tr>
                            <td width="10%" class="text-center"><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($row['nama_vendor']) ?></td>
                            <td>
                                <?php 
                                    $bh = $row['badan_hukum'];
                                    if($bh == 'P') echo 'Perseroan Terbatas (PT)';
                                    elseif($bh == 'B') echo 'CV (Persekutuan Komanditer)';
                                    elseif($bh == 'U') echo 'UD (Usaha Dagang)';
                                    else echo 'Lainnya';
                                ?>
                            </td>
                            <td>
                                <?php if($row['status'] == '1'): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Non-Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                            <td>
                                <button class="btn btn-sm btn-warning me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#vendorModal"
                                        data-json='<?= json_encode($row) ?>'
                                        onclick="editForm(this)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <a href="index.php?page=vendor&delete_id=<?= $row['idvendor'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Hapus vendor ini? Data pengadaan terkait mungkin akan error jika tidak ditangani.')">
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

<div class="modal fade" id="vendorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Tambah Vendor Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?page=vendor" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="idvendor" id="idvendor">

                    <div class="mb-3">
                        <label class="form-label">Nama Vendor</label>
                        <input type="text" name="nama_vendor" id="nama_vendor" class="form-control" required placeholder="Contoh: Maju Jaya Abadi">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Badan Hukum</label>
                        <select name="badan_hukum" id="badan_hukum" class="form-select" required>
                            <option value="P">PT (Perseroan Terbatas)</option>
                            <option value="B">CV (Persekutuan Komanditer)</option>
                            <option value="U">UD (Usaha Dagang)</option>
                            <option value="L">Lainnya</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status Kerjasama</label>
                        <select name="status" id="status" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Non-Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Vendor</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function clearForm() {
        document.getElementById('modalLabel').innerText = 'Tambah Vendor Baru';
        document.getElementById('idvendor').value = '';
        document.getElementById('nama_vendor').value = '';
        document.getElementById('badan_hukum').value = 'P';
        document.getElementById('status').value = '1';
    }

    function editForm(btn) {
        const data = JSON.parse(btn.getAttribute('data-json'));
        
        document.getElementById('modalLabel').innerText = 'Edit Data Vendor';
        document.getElementById('idvendor').value = data.idvendor;
        document.getElementById('nama_vendor').value = data.nama_vendor;
        document.getElementById('badan_hukum').value = data.badan_hukum;
        document.getElementById('status').value = data.status;
    }

    function toggleFilter(checkbox) {
        const status = checkbox.checked ? 'active' : 'all';
        window.location.href = 'index.php?page=vendor&filter=' + status;
    }
</script>

<?php require_once 'views/layouts/footer.php'; ?>