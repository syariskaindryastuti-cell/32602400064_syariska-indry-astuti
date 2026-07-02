<div class="identity-banner">
    Nama: syariska indry / tif b / Web Programming<br>
    NIM : 32602400064
</div>

<div class="edit-page-bg">
    <div class="d-flex justify-content-center align-items-start" style="padding-top: 60px;">
        <div class="edit-card">
            <h4 class="mb-4 fw-bold">Edit Data Mahasiswa (NIM Only)</h4>

            <form action="<?= base_url('index.php/crud/update') ?>" method="post">
                <input type="hidden" name="nim_lama" value="<?= $mahasiswa['nim'] ?>">

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" class="form-control" name="nim_baru" value="<?= $mahasiswa['nim'] ?>">
                </div>

                <div class="d-flex align-items-center gap-3">
                    <button type="submit" class="btn btn-primary px-4">Update NIM</button>
                    <a href="<?= base_url('index.php/crud') ?>" class="text-decoration-none">Batal</a>
                </div>
            </form>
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

.edit-page-bg {
    background-color: #f5f6fa;
    min-height: 100vh;
    padding: 20px 40px 60px;
}

.edit-card {
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.1);
    padding: 30px 35px;
    width: 100%;
    max-width: 420px;
}

.edit-card .form-control {
    border-radius: 6px;
}

.edit-card .btn-primary {
    background-color: #1a237e;
    border-color: #1a237e;
    border-radius: 6px;
}

.edit-card .btn-primary:hover {
    background-color: #10164f;
}
</style>