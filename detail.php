<?php

require_once 'functions.php';

$index = filter_input(INPUT_GET, 'index', FILTER_VALIDATE_INT);

if (!is_int($index) || !isset($_SESSION['siswa'][$index])) {
    header('Location: index.php');
    exit;
}

$data = $_SESSION['siswa'][$index];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Nilai Siswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <h2 class="judul">Detail Nilai Siswa</h2>

    <div class="tabel">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Matematika</th>
                    <th>Bahasa</th>
                    <th>IPA</th>
                    <th>Total</th>
                    <th>Tertinggi</th>
                    <th>Terendah</th>
                    <th>Rata-rata</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?= aman($data['nama']) ?></td>
                    <td><?= $data['matematika'] ?></td>
                    <td><?= $data['bahasa'] ?></td>
                    <td><?= $data['ipa'] ?></td>
                    <td><?= hitungTotal($data) ?></td>
                    <td><?= nilaiTertinggi($data) ?></td>
                    <td><?= nilaiTerendah($data) ?></td>
                    <td><?= number_format(hitungRataRata($data), 2) ?></td>
                    <td class="<?= warnaKeterangan($data) ?>"><?= keterangan($data) ?></td>
                </tr>
            </tbody>
        </table>
    </div>

    <a href="index.php" class="kembali">&laquo; Kembali</a>

</body>
</html>
