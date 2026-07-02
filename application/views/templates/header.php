<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? $title . ' - MyPortfolio' : 'MyPortfolio' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

    <nav class="navbar">
        <div class="logo">MyPortfolio</div>
        <div class="nav-links" id="navLinks">
            <a href="<?= base_url('index.php/page/profile') ?>" class="active">Home</a>
            <a href="<?= base_url('index.php/page/profile') ?>#about">Tentang Saya</a>
            <a href="#portfolio">Proyek</a>
            <a href="<?= base_url('index.php/page/skills') ?>">Kontak</a>
        </div>
        <button class="hamburger" id="hamburgerBtn" aria-label="Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </nav>

    <section class="hero">
        <h1><?= isset($name) ? $name : 'Tulis nama anda' ?></h1>
        <p><?= isset($subtitle) ? $subtitle : 'Mahasiswa Teknik Informatika atau deskripsi singkat lainnya.' ?></p>
        <a href="#about" class="btn-primary">Pelajari Lebih Lanjut</a>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('hamburgerBtn').addEventListener('click', function () {
            document.getElementById('navLinks').classList.toggle('open');
        });
    </script>