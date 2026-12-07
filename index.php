<?php

require_once 'functions.php';

$mapel = ['matematika' => 'Matematika', 'bahasa' => 'Bahasa', 'ipa' => 'IPA'];
$error = '';
$nama = '';
$nilai = ['matematika' => '', 'bahasa' => '', 'ipa' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim((string) filter_input(INPUT_POST, 'nama'));

    if ($nama === '') {
        $error = 'Nama siswa wajib diisi.';
    }

    foreach ($mapel as $kunci => $label) {
        $nilai[$kunci] = (string) filter_input(INPUT_POST, $kunci);
        $opsi = ['options' => ['min_range' => 0, 'max_range' => 100]];
        if (filter_var($nilai[$kunci], FILTER_VALIDATE_INT, $opsi) === false) {
            $error = "Nilai $label harus berupa angka bulat 0 - 100.";
        }
    }

    if ($error === '') {
        $_SESSION['siswa'][] = [
            'nama' => $nama,
            'matematika' => (int) $nilai['matematika'],
            'bahasa' => (int) $nilai['bahasa'],
            'ipa' => (int) $nilai['ipa'],
        ];
        header('Location: index.php');
        exit;
    }
}

$siswa = $_SESSION['siswa'];
$rataRata = array_map('hitungRataRata', $siswa);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pengolahan Nilai Ujian</title>
    <script src="assets/js/tailwind.js"></script>
</head>

<body class="p-4 font-[Arial] text-gray-900">

    <header class="text-center border-b-4 border-black pb-1">
        <img src="assets/img/logo.png" alt="Logo SMK Negeri 1 Tengaran" class="mx-auto mb-3 w-24">
        <h1 class="text-2xl font-bold leading-7">Aplikasi Pengolahan Nilai Ujian</h1>
        <h2 class="text-2xl font-bold leading-7">SMK Negeri 1 Tengaran</h2>
        <p>Jl. Darun'naim Desa Karangduren Kec. Tengaran Kab. Semarang</p>
    </header>
    <div class="mt-1 border-b-2 border-black"></div>

    <form method="post" action="index.php" class="mx-auto mt-9 max-w-[400px]">
        <?php if ($error !== ''): ?>
            <p class="mb-3 rounded bg-red-100 p-2 text-red-700"><?= aman($error) ?></p>
        <?php endif; ?>

        <label for="nama" class="block">Nama Siswa:</label>
        <input type="text" id="nama" name="nama" value="<?= aman($nama) ?>" required class="mb-2 w-full border border-gray-500 px-2 py-1">

        <?php foreach ($mapel as $kunci => $label): ?>
            <label for="<?= $kunci ?>" class="block">Nilai <?= $label ?>:</label>
            <input type="number" id="<?= $kunci ?>" name="<?= $kunci ?>" value="<?= aman($nilai[$kunci]) ?>" min="0" max="100" required class="mb-2 w-full border border-gray-500 px-2 py-1">
        <?php endforeach; ?>

        <button type="submit" class="cursor-pointer rounded bg-[#4CAF50] px-5 py-2 text-white hover:bg-green-700">Tambah Data</button>
    </form>

    <h2 class="my-5 text-2xl font-bold">Daftar Nilai Siswa</h2>

    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left [&_td]:border [&_td]:border-gray-300 [&_td]:p-2 [&_th]:border [&_th]:border-gray-300 [&_th]:p-2">
            <thead class="bg-gray-100">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Matematika</th>
                    <th>Bahasa</th>
                    <th>IPA</th>
                    <th>Rata-rata</th>
                    <th>Keterangan</th>
                    <th>Detail</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($siswa as $index => $data): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= aman($data['nama']) ?></td>
                        <td><?= $data['matematika'] ?></td>
                        <td><?= $data['bahasa'] ?></td>
                        <td><?= $data['ipa'] ?></td>
                        <td><?= number_format($rataRata[$index], 2) ?></td>
                        <td class="<?= warnaKeterangan($data) ?>"><?= keterangan($data) ?></td>
                        <td><a href="detail.php?index=<?= $index ?>" class="text-blue-700 underline">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="bg-gray-100 font-bold">
                <tr>
                    <td colspan="2">Nilai Tertinggi</td>
                    <?php foreach ($mapel as $kunci => $label): ?>
                        <td><?= max(array_column($siswa, $kunci)) ?></td>
                    <?php endforeach; ?>
                    <td><?= number_format(max($rataRata), 2) ?></td>
                    <td colspan="2"></td>
                </tr>
                <tr>
                    <td colspan="2">Nilai Terendah</td>
                    <?php foreach ($mapel as $kunci => $label): ?>
                        <td><?= min(array_column($siswa, $kunci)) ?></td>
                    <?php endforeach; ?>
                    <td><?= number_format(min($rataRata), 2) ?></td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>

</body>

</html>