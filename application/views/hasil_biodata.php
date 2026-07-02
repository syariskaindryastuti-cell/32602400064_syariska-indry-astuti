<!DOCTYPE html>
<html>
<head>
    <title>Hasil Data Biodata</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            margin: 0;
            padding: 40px 0;
            background-color: #f4f4f4;
            font-family: Arial, sans-serif;
        }

        .result-container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }

        .result-container h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .data-row {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 12px;
            background-color: #fafafa;
        }

        .data-row strong {
            display: inline-block;
            min-width: 140px;
        }

        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: #1a73e8;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="result-container">
        <h2>Hasil Data Biodata</h2>

        <div class="data-row"><strong>Nama:</strong> <?= $nama ?></div>
        <div class="data-row"><strong>NIM:</strong> <?= $nim ?></div>
        <div class="data-row"><strong>Kelas:</strong> <?= $kelas ?></div>
        <div class="data-row"><strong>Mata Kuliah:</strong> <?= $matakuliah ?></div>
        <div class="data-row"><strong>Dosen Pengampu:</strong> <?= $dosen ?></div>
        <div class="data-row"><strong>Asisten Praktikum:</strong> <?= $asisten ?></div>

        <a class="back-link" href="<?= base_url('index.php/biodata') ?>">Kembali ke Form</a>
    </div>
</body>
</html>