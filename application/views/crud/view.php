<div class="identity-banner">
    Nama: syariska indry / tif b / Web Programming<br>
    NIM : 32602400064
</div>

<div class="container-lg py-5">
    <div class="list-card">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Daftar Mahasiswa</h4>
            <a href="<?= base_url('index.php/crud/upload') ?>" class="btn btn-primary px-4">+ Tambah Mahasiswa</a>
        </div>

        <?php if ($this->session->flashdata('message')): ?>
            <div class="alert alert-success">
                <?= $this->session->flashdata('message') ?>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0">
                <thead>
                    <tr class="table-header">
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Prodi</th>
                        <th>Universitas</th>
                        <th>No. HP</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($all)): ?>
                        <?php foreach ($all as $row): ?>
                            <tr class="table-row">
                                <td><?= $row['nim'] ?></td>
                                <td><?= $row['nama'] ?></td>
                                <td><?= $row['prodi'] ?></td>
                                <td><?= $row['universitas'] ?></td>
                                <td><?= $row['nomor_handphone'] ?></td>
                                <td class="text-end">
                                    <a href="<?= base_url('index.php/crud/edit/' . $row['nim']) ?>" class="text-decoration-none me-3">Edit</a>
                                    <a href="<?= base_url('index.php/crud/hapus/' . $row['nim']) ?>" class="text-decoration-none text-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data mahasiswa</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.identity-banner {
    background-color: #dc3545;
    color: #fff;
    padding: 10px 20px;
    font-size: 14px;
    line-height: 1.5;
}

.list-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    padding: 30px 35px;
}

.list-card .btn-primary {
    background-color: #1a237e;
    border-color: #1a237e;
    border-radius: 6px;
}

.list-card .btn-primary:hover {
    background-color: #10164f;
}

.table-header th {
    font-size: 12px;
    text-transform: uppercase;
    color: #6c757d;
    border-bottom: 1px solid #e9ecef;
    padding-bottom: 12px;
    white-space: nowrap;
}

.table-row td {
    border-bottom: 1px solid #f1f1f1;
    padding: 14px 8px;
    white-space: nowrap;
    font-size: 14px;
}

.table-row a {
    color: #1a237e;
}

.table-row a.text-danger {
    color: #dc3545 !important;
}
</style>