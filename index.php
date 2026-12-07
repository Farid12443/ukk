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
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <header class="kop">
        <img src="assets/img/logo.png" alt="Logo SMK Negeri 1 Tengaran">
        <h1>Aplikasi Pengolahan Nilai Ujian</h1>
        <h2>SMK Negeri 1 Tengaran</h2>
        <p>Jl. Darun'naim Desa Karangduren Kec. Tengaran Kab. Semarang</p>
    </header>
    <div class="garis"></div>

    <form method="post" action="index.php">
        <?php if ($error !== ''): ?>
            <p class="error"><?= aman($error) ?></p>
        <?php endif; ?>

        <label for="nama">Nama Siswa:</label>
        <input type="text" id="nama" name="nama" value="<?= aman($nama) ?>" required>

        <?php foreach ($mapel as $kunci => $label): ?>
            <label for="<?= $kunci ?>">Nilai <?= $label ?>:</label>
            <input type="number" id="<?= $kunci ?>" name="<?= $kunci ?>" value="<?= aman($nilai[$kunci]) ?>" min="0" max="100" required>
        <?php endforeach; ?>

        <button type="submit">Tambah Data</button>
    </form>

    <h2 class="judul">Daftar Nilai Siswa</h2>

    <div class="tabel">
        <table>
            <thead>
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
                        <td><a href="detail.php?index=<?= $index ?>">Detail</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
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