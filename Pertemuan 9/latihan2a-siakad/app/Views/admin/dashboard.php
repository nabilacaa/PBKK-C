<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="row">
    <?php foreach ([
        ['Mahasiswa', $jmlMhs, 'fa-user-graduate', 'primary'],
        ['Dosen', $jmlDosen, 'fa-chalkboard-teacher', 'success'],
        ['Mata kuliah', $jmlMk, 'fa-book', 'info'],
        ['Kelas periode aktif', $jmlKelas, 'fa-calendar-alt', 'warning'],
    ] as [$label, $nilai, $ikon, $warna]): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-<?= $warna ?> shadow h-100 py-2"><div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-<?= $warna ?> text-uppercase mb-1"><?= $label ?></div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $nilai ?></div>
                    </div>
                    <div class="col-auto"><i class="fas <?= $ikon ?> fa-2x text-gray-300"></i></div>
                </div>
            </div></div>
        </div>
    <?php endforeach ?>
</div>
<div class="row">
    <div class="col-lg-5 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-success">Mahasiswa per program studi</h6></div>
            <div class="card-body">
                <?php foreach ($perProdi as $p): ?>
                    <h4 class="small font-weight-bold"><?= esc($p['prodi']) ?><span class="float-right"><?= $p['jumlah'] ?></span></h4>
                    <div class="progress mb-3"><div class="progress-bar bg-success" style="width: <?= round($p['jumlah'] / max($jmlMhs, 1) * 100) ?>%"></div></div>
                <?php endforeach ?>
            </div>
        </div>
    </div>
    <div class="col-lg-7 mb-4">
        <div class="card shadow h-100">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-success">Kelas terpadat</h6></div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>Mata kuliah</th><th>Dosen</th><th class="text-right">Peserta</th></tr></thead>
                <tbody>
                <?php foreach ($terpadat as $k): ?>
                    <tr>
                        <td><?= esc($k['matakuliah']) ?> <span class="badge badge-light"><?= esc($k['nama_kelas']) ?></span></td>
                        <td class="small"><?= esc($k['dosen']) ?></td>
                        <td class="text-right"><?= $k['peserta'] ?>/<?= $k['kuota'] ?></td>
                    </tr>
                <?php endforeach ?>
                </tbody>
            </table></div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
