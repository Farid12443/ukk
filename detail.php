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
    <script src="assets/js/tailwind.js"></script>
</head>
<body class="p-4 font-[Arial] text-gray-900">

    <h2 class="my-5 text-2xl font-bold">Detail Nilai Siswa</h2>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left [&_td]:border [&_td]:border-gray-300 [&_td]:p-2 [&_th]:border [&_th]:border-gray-300 [&_th]:p-2">
            <thead class="bg-gray-100">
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

    <a href="index.php" class="mt-4 inline-block text-blue-700 underline">&laquo; Kembali</a>

</body>
</html>
