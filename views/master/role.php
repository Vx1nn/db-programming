<?php require_once 'views/layouts/header.php'; ?>

<div class="container-fluid">
    <div class="row">
        <?php require_once 'views/layouts/sidebar.php'; ?>
        
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 pt-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Master Data Role</h1>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#roleModal" onclick="clearForm()">
                    <i class="fas fa-plus me-1"></i> Tambah Role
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

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="10%" class="text-center">No</th>
                                    <th>Nama Role</th>
                                    <th width="20%" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(empty($data_role)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                            Tidak ada data role
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach($data_role as $index => $row): ?>
                                    <tr>
                                        <td class="text-center"><?= $index + 1 ?></td>
                                        <td><?= htmlspecialchars($row['nama_role']) ?></td>
                                        <td class="text-center">
                                                <button class="btn btn-warning me-1" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#roleModal"
                                                        data-json='<?= json_encode($row) ?>'
                                                        onclick="editForm(this)"
                                                        title="Edit Role">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="index.php?page=role&delete_id=<?= $row['idrole'] ?>" 
                                                   class="btn btn-danger"
                                                   onclick="return confirm('Hapus role ini? User yang memiliki role ini mungkin akan error.')"
                                                   title="Hapus Role">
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

<div class="modal fade" id="roleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalLabel">Tambah Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="index.php?page=role" method="POST">
                <div class="modal-body">
                    <input type="hidden" name="idrole" id="idrole">
                    <div class="mb-3">
                        <label for="nama_role" class="form-label">Nama Role</label>
                        <input type="text" name="nama_role" id="nama_role" class="form-control" required>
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
        document.getElementById('modalLabel').innerText = 'Tambah Role';
        document.getElementById('idrole').value = '';
        document.getElementById('nama_role').value = '';
        document.getElementById('nama_role').focus();
    }

    function editForm(btn) {
        const data = JSON.parse(btn.getAttribute('data-json'));
        document.getElementById('modalLabel').innerText = 'Edit Role';
        document.getElementById('idrole').value = data.idrole;
        document.getElementById('nama_role').value = data.nama_role;
        document.getElementById('nama_role').focus();
    }
    
    // Auto close alert setelah 5 detik
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.classList.remove('show');
                setTimeout(() => alert.remove(), 150);
            }, 5000);
        }
    });
</script>

<?php require_once 'views/layouts/footer.php'; ?>