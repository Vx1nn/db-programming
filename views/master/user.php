<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manajemen User (Pengguna)</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#userModal" onclick="clearForm()">
                    <i class="fas fa-user-plus"></i> Tambah User
                </button>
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
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th width="10%" class="text-center">No</th>
                            <th>Username</th>
                            <th>Role / Jabatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data_user as $index => $row): ?>
                        <tr>
                            <td width="10%" class="text-center"><?= $index + 1 ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($row['username']) ?></td>
                            <td>
                                <?php if($row['nama_role'] == 'Superadmin'): ?>
                                    <span class="badge bg-danger"><?= $row['nama_role'] ?></span>
                                <?php else: ?>
                                    <span class="badge bg-info text-dark"><?= $row['nama_role'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning me-1" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#userModal"
                                        data-json='<?= json_encode($row) ?>'
                                        onclick="editForm(this)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <?php if($row['username'] !== 'superadmin'): ?>
                                    <a href="index.php?page=user&delete_id=<?= $row['iduser'] ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Hapus user <?= $row['username'] ?>?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Tambah User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?page=user" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="iduser" id="iduser">

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Role Access</label>
                        <select name="idrole" id="idrole" class="form-select" required>
                            <option value="">-- Pilih Role --</option>
                            <?php foreach($data_role as $role): ?>
                                <option value="<?= $role['idrole'] ?>"><?= $role['nama_role'] ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label" id="labelPassword">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Isi password...">
                        <div id="passwordHelp" class="form-text d-none">Kosongkan jika tidak ingin mengganti password.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function clearForm() {
        document.getElementById('modalLabel').innerText = 'Tambah User';
        document.getElementById('iduser').value = '';
        document.getElementById('username').value = '';
        document.getElementById('idrole').value = '';
        document.getElementById('password').value = '';
        document.getElementById('password').required = true; // Wajib isi kalau tambah baru
        document.getElementById('passwordHelp').classList.add('d-none');
    }

    function editForm(btn) {
        const data = JSON.parse(btn.getAttribute('data-json'));
        
        document.getElementById('modalLabel').innerText = 'Edit User';
        document.getElementById('iduser').value = data.iduser;
        document.getElementById('username').value = data.username;
        document.getElementById('idrole').value = data.idrole;
        
        document.getElementById('password').value = ''; // Jangan tampilkan password lama
        document.getElementById('password').required = false; // Tidak wajib isi kalau edit
        document.getElementById('passwordHelp').classList.remove('d-none'); // Tampilkan pesan bantuan
    }
</script>

<?php require_once 'views/layouts/footer.php'; ?>