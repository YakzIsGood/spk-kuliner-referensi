<?php
require_once __DIR__ . '/config/koneksi.php';

$kriteria_list = $pdo->query("SELECT * FROM kriteria WHERE kode IN ('C1','C2','C3','C4','C5') ORDER BY kode ASC")->fetchAll();
$skala_rows = $pdo->query("SELECT * FROM skala_kriteria")->fetchAll();
$skala_label = [];
foreach ($skala_rows as $s) {
    $skala_label[$s['kriteria_id']][$s['nilai']] = format_skala_text($s['label_skala']);
}

$data = null;
if (isset($_GET['id']) && is_logged_in()) {
    $stmt = $pdo->prepare("SELECT * FROM riwayat_analisis WHERE id = :id AND user_id = :uid LIMIT 1");
    $stmt->execute([':id' => (int)$_GET['id'], ':uid' => $_SESSION['user_id']]);
    $row = $stmt->fetch();
    if ($row) {
        $data = [
            'nama'     => $row['nama_calon'],
            'vals'     => ['C1' => $row['c1'], 'C2' => $row['c2'], 'C3' => $row['c3'], 'C4' => $row['c4'], 'C5' => $row['c5']],
            'vektor_s' => $row['vektor_s'],
            'prediksi' => $row['prediksi_ai'],
            'tanggal'  => date('d F Y, H:i', strtotime($row['created_at'])),
        ];
    }
} elseif (isset($_GET['c1'], $_GET['c2'], $_GET['c3'], $_GET['c4'], $_GET['c5'])) {
    $vals = [
        'C1' => max(1, min(3, (int)$_GET['c1'])),
        'C2' => max(1, min(3, (int)$_GET['c2'])),
        'C3' => max(1, min(3, (int)$_GET['c3'])),
        'C4' => max(1, min(3, (int)$_GET['c4'])),
        'C5' => max(1, min(3, (int)$_GET['c5'])),
    ];

    $total_bobot = 0.0;
    foreach ($kriteria_list as $k) {
        $total_bobot += (float)$k['bobot'];
    }
    $s_val = 1.0;
    $sum_b = 0.0;
    $sum_c = 0.0;
    foreach ($kriteria_list as $k) {
        $w = ($total_bobot > 0) ? ((float)$k['bobot'] / $total_bobot) : 0.2;
        $x = (float)$vals[$k['kode']];
        if ($k['jenis'] === 'Benefit') {
            $s_val *= pow($x, $w);
            $sum_b += $w;
        } else {
            $s_val *= pow($x, -$w);
            $sum_c += $w;
        }
    }
    $s_min = pow(3.0, -$sum_c);
    $s_max = pow(3.0, $sum_b);
    $b_bawah = $s_min + 0.333 * ($s_max - $s_min);
    $b_atas  = $s_min + 0.650 * ($s_max - $s_min);
    $label_wp = ($s_val >= $b_atas) ? 'Layak' : (($s_val >= $b_bawah) ? 'Pertimbangkan' : 'Hindari');

    $script = escapeshellarg(__DIR__ . '/ml/predict.py');
    $args = implode(' ', array_map('escapeshellarg', array_values($vals)));
    $raw_output = trim((string)shell_exec("env -i PATH=/usr/local/bin:/usr/bin:/bin OPENBLAS_NUM_THREADS=1 /usr/bin/python3 $script $args 2>/dev/null"));
    $ai_res = json_decode($raw_output, true);
    $hasil_akhir = (is_array($ai_res) && isset($ai_res['prediksi'])) ? $ai_res['prediksi'] : $label_wp;

    $data = [
        'nama'     => trim($_GET['nama'] ?? '') ?: 'Calon Lokasi Usaha',
        'vals'     => $vals,
        'vektor_s' => $s_val,
        'prediksi' => $hasil_akhir,
        'tanggal'  => date('d F Y, H:i'),
    ];
}

if (!$data) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Evaluasi Lokasi — <?= e($data['nama']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #FAF7F2;
            color: #1F1A17;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .sheet-paper {
            max-width: 720px;
            margin: 0 auto;
            background: #FFFFFF;
            border: 1px solid #E6DFD3;
            border-radius: 14px;
            padding: 2.25rem;
        }
        @media print {
            body { background: #FFFFFF !important; padding: 0 !important; }
            .no-print { display: none !important; }
            .sheet-paper { max-width: 100%; border: none; border-radius: 0; padding: 0; }
        }
    </style>
</head>
<body class="py-4 px-3">

<div class="no-print mx-auto mb-3 d-flex justify-content-between align-items-center p-3 rounded-3"
     style="max-width: 720px; background: #FFFFFF; border: 1px solid #E6DFD3;">
    <span class="small" style="color: #6E655F;">Klik tombol di samping lalu pilih <strong>Save as PDF</strong> untuk mengunduh hasil.</span>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-sm text-white fw-semibold px-3" style="background-color: #C25934;">Cetak / Simpan PDF</button>
        <a href="index.php" class="btn btn-sm btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="sheet-paper">
    <div class="border-bottom border-2 border-dark pb-3 mb-4">
        <h5 class="fw-bold mb-1">LEMBAR HASIL EVALUASI KELAYAKAN LOKASI KULINER</h5>
        <div class="small text-muted">Kawasan Sekitar Kampus &bull; Tanggal: <?= e($data['tanggal']) ?></div>
    </div>

    <table class="table table-bordered mb-4">
        <tr>
            <th style="width: 36%; background: #F3EDE2;">Nama / Patokan Lokasi</th>
            <td class="fw-bold"><?= e($data['nama']) ?></td>
        </tr>
        <tr>
            <th style="background: #F3EDE2;">Skor Preferensi WP</th>
            <td><?= number_format((float)$data['vektor_s'], 4) ?></td>
        </tr>
        <tr>
            <th style="background: #F3EDE2;">Rekomendasi Kelayakan</th>
            <td class="fw-bold fs-5"><?= e($data['prediksi']) ?></td>
        </tr>
    </table>

    <h6 class="fw-bold mb-2">Rincian Kondisi Lapangan yang Dinilai:</h6>
    <table class="table table-bordered table-sm mb-4">
        <thead style="background: #F3EDE2;">
            <tr>
                <th>Kriteria Penilaian</th>
                <th>Kondisi Lapangan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($kriteria_list as $k): ?>
                <?php $v = $data['vals'][$k['kode']]; ?>
                <tr>
                    <td><?= e($k['nama_kriteria']) ?></td>
                    <td><?= e($skala_label[$k['id']][$v] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="small text-muted">
        Dokumen ini dihasilkan oleh Sistem Pendukung Keputusan Pemilihan Lokasi Usaha Kuliner Sekitar Kawasan Kampus menggunakan metode Weighted Product (WP) dan klasifikasi Machine Learning.
    </div>
</div>

</body>
</html>