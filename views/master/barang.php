<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Master Data Barang</h1>
                
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="form-check form-switch me-3 d-flex align-items-center">
                        <input class="form-check-input me-2" type="checkbox" role="switch" id="filterSwitch" 
                            onchange="toggleFilter(this)" 
                            <?= ($filter == 'active') ? 'checked' : '' ?> >
                        <label class="form-check-label" for="filterSwitch">Hanya Aktif</label>
                    </div>

                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#formModal" onclick="clearForm()">
                        <i class="fas fa-plus"></i> Tambah Barang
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
                            <th>Nama Barang</th>
                            <th>Jenis</th>
                            <th>Satuan</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data_barang as $index => $row): ?>
                        <tr>
                            <td width="10%" class="text-center"><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td>
                                <span class="badge bg-secondary"><?= $row['jenis'] ?></span>
                            </td>
                            <td><?= $row['nama_satuan'] ?></td>
                            <td>Rp <?= number_format($row['harga_satuan'] ?? 0, 0, ',', '.') ?></td>
                            <td>
                                <?php if($row['status'] == 1): ?>
                                    <span class="badge bg-success">Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Non-Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#formModal"
                                        data-json='<?= json_encode($row) ?>'
                                        onclick="editForm(this)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <a href="index.php?page=barang&delete_id=<?= $row['idbarang'] ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Yakin ingin menghapus data ini?')">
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

<div class="modal fade" id="formModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Tambah Barang</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?page=barang" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="idbarang" id="idbarang">

                    <div class="mb-3">
                        <label class="form-label">Nama Barang</label>
                        <input type="text" name="nama" id="nama" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jenis</label>
                            <select name="jenis" id="jenis" class="form-select" required>
                                <option value="A">ATK (A)</option>
                                <option value="B">Elektronik (B)</option>
                                <option value="C">Peralatan Lab (C)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Satuan</label>
                            <select name="idsatuan" id="idsatuan" class="form-select" required>
                                <?php foreach($data_satuan as $satuan): ?>
                                    <option value="<?= $satuan['idsatuan'] ?>"><?= $satuan['nama_satuan'] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga Satuan (Dasar)</label>
                        <input type="number" name="harga_satuan" id="harga_satuan" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="1">Aktif</option>
                            <option value="0">Non-Aktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function clearForm() {
        document.getElementById('modalLabel').innerText = 'Tambah Barang';
        document.getElementById('idbarang').value = '';
        document.getElementById('nama').value = '';
        document.getElementById('harga_satuan').value = '';
        document.getElementById('jenis').selectedIndex = 0;
        document.getElementById('idsatuan').selectedIndex = 0;
        document.getElementById('status').value = '1';
    }

    function editForm(btn) {
        const data = JSON.parse(btn.getAttribute('data-json'));
        document.getElementById('modalLabel').innerText = 'Edit Barang';
        document.getElementById('idbarang').value = data.idbarang;
        document.getElementById('nama').value = data.nama;
        document.getElementById('jenis').value = data.jenis;
        document.getElementById('idsatuan').value = data.idsatuan; 
        document.getElementById('harga_satuan').value = data.harga_satuan;
        document.getElementById('status').value = data.status;
    }

    function toggleFilter(checkbox) {
        const status = checkbox.checked ? 'active' : 'all';
        window.location.href = 'index.php?page=barang&filter=' + status;
    }
</script>

<?php require_once 'views/layouts/footer.php'; ?>