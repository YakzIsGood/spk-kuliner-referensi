<?php
require_once __DIR__ . '/config/koneksi.php';
require_role(['admin']);

$kriteria = $pdo->query("SELECT * FROM kriteria WHERE aktif = 1 ORDER BY id ASC")->fetchAll();
$rows = $pdo->query("
    SELECT l.*, h.peringkat, h.vektor_s, h.vektor_v, h.label_wp
    FROM lokasi l
    JOIN hasil_wp h ON l.id = h.lokasi_id
    ORDER BY h.peringkat ASC
")->fetchAll();

$nilai_rows = $pdo->query("SELECT lokasi_id, kriteria_id, nilai FROM penilaian_lokasi")->fetchAll();
$nilai_map = [];
foreach ($nilai_rows as $nr) {
    $nilai_map[$nr['lokasi_id']][$nr['kriteria_id']] = (int)$nr['nilai'];
}

$jml_layak = 0;
$jml_pertimbangkan = 0;
$jml_hindari = 0;
foreach ($rows as $r) {
    if ($r['label_wp'] === 'Layak') {
        $jml_layak++;
    } elseif ($r['label_wp'] === 'Pertimbangkan') {
        $jml_pertimbangkan++;
    } else {
        $jml_hindari++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Rekomendasi Lokasi Kuliner — Kawasan Sekitar Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #FAF7F2;
            color: #1F1A17;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            font-size: 10.5pt;
        }
        .sheet-paper {
            max-width: 920px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #E6DFD3;
            border-radius: 14px;
            padding: 2.5rem;
        }
        .table th {
            background-color: #F3EDE2 !important;
            color: #1F1A17 !important;
            font-weight: 600;
            font-size: 9pt;
        }
        .table td {
            font-size: 9pt;
            vertical-align: middle;
        }
        @media print {
            body { background: #FFFFFF !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .sheet-paper {
                max-width: 100%;
                border: none;
                border-radius: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body class="py-4 px-3">

<div class="no-print mx-auto mb-3 d-flex justify-content-between align-items-center p-3 rounded-3"
     style="max-width: 920px; background: #FFFFFF; border: 1px solid #E6DFD3;">
    <span class="small" style="color: #6E655F;">
        Klik tombol di samping lalu pilih tujuan <strong>Save as PDF</strong> untuk menyimpan laporan.
    </span>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-sm text-white fw-semibold px-3" style="background-color: #C25934;">
            Cetak / Simpan PDF
        </button>
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="sheet-paper">
    <div class="text-center border-bottom border-2 border-dark pb-3 mb-4">
        <h5 class="fw-bold mb-1">LAPORAN REKOMENDASI PEMILIHAN LOKASI USAHA KULINER</h5>
        <div class="fw-semibold mb-1">KAWASAN SEKITAR KAMPUS</div>
        <div class="small text-muted">
            Metode Evaluasi: Weighted Product (WP) &amp; Klasifikasi Machine Learning (MLP Backpropagation)
        </div>
    </div>

    <div class="row g-2 mb-4 text-center small">
        <div class="col-3">
            <div class="p-2 border rounded">
                <div class="text-muted">Total Titik Survei</div>
                <div class="fw-bold fs-6"><?= count($rows) ?> Lokasi</div>
            </div>
        </div>
        <div class="col-3">
            <div class="p-2 border rounded">
                <div class="text-muted">Layak</div>
                <div class="fw-bold fs-6"><?= $jml_layak ?> Lokasi</div>
            </div>
        </div>
        <div class="col-3">
            <div class="p-2 border rounded">
                <div class="text-muted">Pertimbangkan</div>
                <div class="fw-bold fs-6"><?= $jml_pertimbangkan ?> Lokasi</div>
            </div>
        </div>
        <div class="col-3">
            <div class="p-2 border rounded">
                <div class="text-muted">Hindari</div>
                <div class="fw-bold fs-6"><?= $jml_hindari ?> Lokasi</div>
            </div>
        </div>
    </div>

    <p class="fw-bold mb-2">A. Parameter Kriteria dan Bobot Penilaian Aktif</p>
    <table class="table table-bordered table-sm mb-4">
        <thead>
            <tr class="text-center">
                <th>Kode</th>
                <th>Nama Kriteria</th>
                <th>Atribut</th>
                <th>Bobot (%)</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kriteria as $k): ?>
                <tr>
                    <td class="text-center fw-semibold"><?= e($k['kode']) ?></td>
                    <td><?= e($k['nama_kriteria']) ?></td>
                    <td class="text-center"><?= e($k['jenis']) ?></td>
                    <td class="text-center"><?= (float)$k['bobot'] ?>%</td>
                    <td><?= e($k['alasan_bobot']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p class="fw-bold mb-2">B. Hasil Perangkingan Seluruh Titik Lokasi (<?= count($rows) ?> Lokasi)</p>
    <table class="table table-bordered table-sm mb-4">
        <thead>
            <tr class="text-center">
                <th>Rank</th>
                <th>Kode</th>
                <th>Nama / Patokan Lokasi</th>
                <th>Area Wilayah</th>
                <?php foreach ($kriteria as $k): ?>
                    <th><?= e($k['kode']) ?></th>
                <?php endforeach; ?>
                <th>Vektor S</th>
                <th>Vektor V</th>
                <th>Rekomendasi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td class="text-center fw-bold"><?= (int)$r['peringkat'] ?></td>
                    <td class="text-center"><?= e($r['kode']) ?></td>
                    <td><?= e($r['nama_lokasi']) ?></td>
                    <td><?= e($r['area']) ?></td>
                    <?php foreach ($kriteria as $k): ?>
                        <td class="text-center"><?= $nilai_map[$r['id']][$k['id']] ?? '-' ?></td>
                    <?php endforeach; ?>
                    <td class="text-end"><?= number_format((float)$r['vektor_s'], 4) ?></td>
                    <td class="text-end"><?= number_format((float)$r['vektor_v'], 4) ?></td>
                    <td class="text-center fw-bold"><?= e($r['label_wp']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="row mt-5 pt-2 small">
        <div class="col-6 text-center">
            <div>Mengetahui,</div>
            <div>Narasumber / Pengelola Usaha</div>
            <br><br><br>
            <div class="fw-bold"><u>Fajri</u></div>
        </div>
        <div class="col-6 text-center">
            <div>Malang, <?= date('d F Y') ?></div>
            <div>Ketua Tim Penyusun SPK</div>
            <br><br><br>
            <div class="fw-bold"><u>Muhammad Taufiq Muzakky</u></div>
            <div>NIM. 240605110077</div>
        </div>
    </div>
</div>

</body>
</html>