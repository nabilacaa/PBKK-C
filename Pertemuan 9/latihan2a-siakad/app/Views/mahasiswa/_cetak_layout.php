<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title><?= esc($judul) ?> · <?= esc($mhs['nrp']) ?></title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #111; margin: 32px; }
        h1 { font-size: 16px; text-align: center; margin: 0 0 4px; }
        .sub { text-align: center; margin-bottom: 18px; color: #444; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #555; padding: 5px 6px; }
        th { background: #eee; }
        .info td { border: 0; padding: 2px 0; }
        .c { text-align: center; }
        .ttd { margin-top: 36px; width: 240px; margin-left: auto; text-align: center; }
        .noprint { margin-bottom: 16px; }
        @media print { .noprint { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
<div class="noprint"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
<h1><?= esc($judul) ?></h1>
<div class="sub">Sistem Informasi Akademik<?= isset($periode) ? ' · ' . esc($periode) : '' ?></div>
<table class="info" style="width:auto; margin-bottom: 12px">
    <tr><td style="width:120px">Nama</td><td>: <?= esc($mhs['nama']) ?></td></tr>
    <tr><td>NRP</td><td>: <?= esc($mhs['nrp']) ?></td></tr>
    <tr><td>Program studi</td><td>: <?= esc($mhs['prodi']) ?></td></tr>
    <tr><td>Dosen wali</td><td>: <?= esc($mhs['wali'] ?? '-') ?></td></tr>
</table>
<?= $this->renderSection('isi') ?>
<div class="ttd">Dicetak <?= date('d-m-Y H:i') ?><br><br><br><br>( <?= esc($mhs['nama']) ?> )</div>
</body>
</html>
