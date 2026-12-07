<?php

session_start();

define('NILAI_LULUS', 70);

if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [
        ['nama' => 'Aldi', 'matematika' => 75, 'bahasa' => 89, 'ipa' => 90],
        ['nama' => 'Citra', 'matematika' => 90, 'bahasa' => 78, 'ipa' => 80],
        ['nama' => 'Ani', 'matematika' => 70, 'bahasa' => 68, 'ipa' => 65],
        ['nama' => 'Radja', 'matematika' => 70, 'bahasa' => 65, 'ipa' => 65],
        ['nama' => 'Anang', 'matematika' => 70, 'bahasa' => 89, 'ipa' => 90],
    ];
}

function daftarNilai(array $siswa): array
{
    return [$siswa['matematika'], $siswa['bahasa'], $siswa['ipa']];
}

function hitungTotal(array $siswa): int
{
    return array_sum(daftarNilai($siswa));
}

function hitungRataRata(array $siswa): float
{
    return hitungTotal($siswa) / count(daftarNilai($siswa));
}

function nilaiTertinggi(array $siswa): int
{
    return max(daftarNilai($siswa));
}

function nilaiTerendah(array $siswa): int
{
    return min(daftarNilai($siswa));
}

function keterangan(array $siswa): string
{
    return hitungRataRata($siswa) >= NILAI_LULUS ? 'Lulus' : 'Tidak Lulus';
}

function warnaKeterangan(array $siswa): string
{
    return keterangan($siswa) === 'Lulus' ? 'text-green-700' : 'text-red-600';
}

function aman(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}
