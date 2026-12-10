<?php
require_once __DIR__ . '/config/koneksi.php';

$kriteria_list = $pdo->query("SELECT * FROM kriteria WHERE kode IN ('C1','C2','C3','C4','C5') ORDER BY kode ASC")->fetchAll();
$skala_rows = $pdo->query("SELECT * FROM skala_kriteria ORDER BY kriteria_id ASC, nilai ASC")->fetchAll();
$skala_map = [];
foreach ($skala_rows as $s) {
    $skala_map[$s['kriteria_id']][] = $s;
}

$top10 = $pdo->query("
    SELECT l.kode, l.nama_lokasi, l.area, h.vektor_s, h.vektor_v, h.peringkat, h.label_wp
    FROM hasil_wp h
    JOIN lokasi l ON h.lokasi_id = l.id
    ORDER BY h.peringkat ASC
    LIMIT 10
")->fetchAll();

$meta = null;
$meta_file = __DIR__ . '/ml/model_metadata.json';
if (file_exists($meta_file)) {
    $meta = json_decode(file_get_contents($meta_file), true);
}

$hasil_prediksi = null;
$error_msg = '';
$input_vals = ['C1' => '', 'C2' => '', 'C3' => '', 'C4' => '', 'C5' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lengkap = true;
    foreach (['C1', 'C2', 'C3', 'C4', 'C5'] as $kode) {
        $raw = $_POST[$kode] ?? '';
        if (!in_array($raw, ['1', '2', '3'], true)) {
            $lengkap = false;
        } else {
            $input_vals[$kode] = (int)$raw;
        }
    }

    if (!$lengkap) {
        $error_msg = "Silakan lengkapi seluruh kondisi lapangan sebelum menganalisis lokasi.";
    } else {
        $nama_calon = trim($_POST['nama_calon'] ?? '');
        if ($nama_calon === '') {
            $nama_calon = 'Calon Lokasi Usaha';
        }

        // 1. Jalankan Model AI dengan environment bersih (bebas konflik LD_LIBRARY_PATH XAMPP)
        $script = escapeshellarg(__DIR__ . '/ml/predict.py');
        $args = implode(' ', array_map('escapeshellarg', [
            $input_vals['C1'],
            $input_vals['C2'],
            $input_vals['C3'],
            $input_vals['C4'],
            $input_vals['C5'],
        ]));

        $cmd = "env -i PATH=/usr/local/bin:/usr/bin:/bin OPENBLAS_NUM_THREADS=1 /usr/bin/python3 $script $args 2>/dev/null";
        $raw_output = trim((string)shell_exec($cmd));
        $ai_res = json_decode($raw_output, true);

        // 2. Hitung Skor Weighted Product (WP) menggunakan bobot aktif di database
        $total_bobot = 0.0;
        foreach ($kriteria_list as $k) {
            $total_bobot += (float)$k['bobot'];
        }
        $s_val = 1.0;
        $sum_b = 0.0;
        $sum_c = 0.0;
        foreach ($kriteria_list as $k) {
            $w = ($total_bobot > 0) ? ((float)$k['bobot'] / $total_bobot) : 0.2;
            $x = (float)$input_vals[$k['kode']];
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

        if (is_array($ai_res) && isset($ai_res['prediksi'])) {
            $saved_id = null;
            if (is_logged_in()) {
                $stmt_save = $pdo->prepare("
                    INSERT INTO riwayat_analisis (user_id, nama_calon, c1, c2, c3, c4, c5, vektor_s, label_wp, prediksi_ai, probabilitas_json)
                    VALUES (:uid, :nama, :c1, :c2, :c3, :c4, :c5, :vs, :lwp, :pai, :pjson)
                ");
                $stmt_save->execute([
                    ':uid'   => $_SESSION['user_id'],
                    ':nama'  => $nama_calon,
                    ':c1'    => $input_vals['C1'],
                    ':c2'    => $input_vals['C2'],
                    ':c3'    => $input_vals['C3'],
                    ':c4'    => $input_vals['C4'],
                    ':c5'    => $input_vals['C5'],
                    ':vs'    => $s_val,
                    ':lwp'   => $label_wp,
                    ':pai'   => $ai_res['prediksi'],
                    ':pjson' => json_encode($ai_res['probabilitas'] ?? []),
                ]);
                $saved_id = (int)$pdo->lastInsertId();
            }

            $cetak_url = $saved_id
                ? "cetak_hasil.php?id=" . $saved_id
                : "cetak_hasil.php?" . http_build_query([
                    'nama' => $nama_calon,
                    'c1'   => $input_vals['C1'],
                    'c2'   => $input_vals['C2'],
                    'c3'   => $input_vals['C3'],
                    'c4'   => $input_vals['C4'],
                    'c5'   => $input_vals['C5'],
                ]);

            $hasil_prediksi = [
                'nama_calon' => $nama_calon,
                'ai_label'   => $ai_res['prediksi'],
                'proba'      => $ai_res['probabilitas'] ?? [],
                'wp_s'       => $s_val,
                'wp_label'   => $label_wp,
                'cetak_url'  => $cetak_url,
                'tersimpan'  => ($saved_id !== null),
            ];
        } else {
            $debug_cmd = "env -i PATH=/usr/local/bin:/usr/bin:/bin OPENBLAS_NUM_THREADS=1 /usr/bin/python3 $script $args 2>&1";
            $debug_out = trim((string)shell_exec($debug_cmd));
            $detail = $ai_res['error'] ?? $debug_out;
            $error_msg = "Layanan prediksi gagal dijalankan: " . ($detail ?: "pastikan izin baca folder ml/ sudah aktif.");
        }
    }
}

$page_title = "Seleksi Lokasi Usaha Kuliner — Sekitar Kawasan Kampus";
require_once __DIR__ . '/includes/layout_header.php';
?>

<div class="mx-auto" style="max-width: 680px;">

    <div class="text-center mb-4">
        <h2 class="fw-bold mb-2" style="letter-spacing: -0.5px;">Evaluasi Kelayakan Lokasi Kuliner</h2>
        <p class="mb-0" style="color: var(--text-muted); font-size: 0.96rem;">
            Pilih kondisi nyata di sekitar calon tempat usaha Anda di kawasan sekitar kampus untuk mengetahui tingkat kelayakannya.
        </p>
    </div>

    <?php if (isset($_GET['err']) && $_GET['err'] === 'akses_ditolak'): ?>
        <div class="alert alert-warning rounded-3 small">Halaman tersebut hanya dapat diakses oleh Admin.</div>
    <?php endif; ?>

    <?php if ($error_msg): ?>
        <div class="alert alert-danger rounded-3 small"><?= e($error_msg) ?></div>
    <?php endif; ?>

    <?php if ($hasil_prediksi): ?>
        <?php
        $pill_cls = $hasil_prediksi['ai_label'] === 'Layak' ? 'status-layak' :
                   ($hasil_prediksi['ai_label'] === 'Pertimbangkan' ? 'status-pertimbangkan' : 'status-hindari');
        $ringkasan_saran = $hasil_prediksi['ai_label'] === 'Layak'
            ? 'Lokasi ini memiliki kombinasi keramaian, akses, dan visibilitas yang kuat untuk memulai usaha kuliner.'
            : ($hasil_prediksi['ai_label'] === 'Pertimbangkan'
                ? 'Lokasi ini cukup potensial, namun perlu strategi promosi atau penyesuaian konsep agar bersaing optimal.'
                : 'Risiko lokasi ini cukup tinggi berdasarkan pola survei lapangan. Sebaiknya pertimbangkan titik alternatif lain.');
        ?>
        <div class="card-editorial p-4 mb-4" style="border-left: 4px solid var(--accent);">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <div class="small" style="color: var(--text-muted);">Hasil Evaluasi Lokasi</div>
                    <h4 class="fw-bold mb-0"><?= e($hasil_prediksi['nama_calon']) ?></h4>
                </div>
                <span class="status-pill <?= $pill_cls ?> fs-6"><?= e($hasil_prediksi['ai_label']) ?></span>
            </div>

            <p class="small mb-3" style="color: var(--text-main); line-height: 1.6;">
                <?= e($ringkasan_saran) ?>
            </p>

            <div class="row g-2 mb-3">
                <div class="col-6">
                    <div class="p-3 rounded-3" style="background-color: var(--bg-soft);">
                        <div class="small" style="color: var(--text-muted);">Keputusan Model AI</div>
                        <div class="fw-bold fs-5"><?= e($hasil_prediksi['ai_label']) ?></div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-3 rounded-3" style="background-color: var(--bg-soft);">
                        <div class="small" style="color: var(--text-muted);">Skor Preferensi WP</div>
                        <div class="fw-bold fs-5"><?= number_format($hasil_prediksi['wp_s'], 4) ?></div>
                    </div>
                </div>
            </div>

            <?php if (!empty($hasil_prediksi['proba'])): ?>
                <div class="mb-3">
                    <div class="small fw-semibold mb-2" style="color: var(--text-muted);">Tingkat Keyakinan Prediksi:</div>
                    <div class="d-flex flex-wrap gap-3 small">
                        <span>Layak: <strong><?= number_format($hasil_prediksi['proba']['Layak'] ?? 0, 1) ?>%</strong></span>
                        <span>Pertimbangkan: <strong><?= number_format($hasil_prediksi['proba']['Pertimbangkan'] ?? 0, 1) ?>%</strong></span>
                        <span>Hindari: <strong><?= number_format($hasil_prediksi['proba']['Hindari'] ?? 0, 1) ?>%</strong></span>
                    </div>
                </div>
            <?php endif; ?>

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top" style="border-color: var(--border-subtle) !important;">
                <div class="d-flex gap-2">
                    <a href="<?= e($hasil_prediksi['cetak_url']) ?>" target="_blank" class="btn btn-terracotta btn-sm">
                        <i class="bi bi-download me-1"></i> Unduh Hasil (PDF)
                    </a>
                    <a href="index.php" class="btn btn-outline-editorial btn-sm">Uji Lokasi Lain</a>
                </div>
                <?php if ($hasil_prediksi['tersimpan']): ?>
                    <span class="small" style="color: var(--sage);"><i class="bi bi-check2-circle me-1"></i>Tersimpan di Riwayat Analisis</span>
                <?php else: ?>
                    <a href="register.php" class="small text-decoration-none" style="color: var(--accent);">
                        Daftar akun untuk menyimpan riwayat &rarr;
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="card-editorial p-4 p-md-5 mb-4">
        <form method="POST">
            <div class="mb-4">
                <label class="form-label">Nama atau Patokan Lokasi <span class="fw-normal" style="color: var(--text-muted);">(opsional)</span></label>
                <input type="text" name="nama_calon" class="form-control"
                       placeholder="Misalnya: Ruko Depan Gerbang Gajayana"
                       value="<?= e($_POST['nama_calon'] ?? '') ?>">
            </div>

            <?php foreach ($kriteria_list as $k): ?>
                <div class="mb-3">
                    <label class="form-label"><?= e($k['nama_kriteria']) ?></label>
                    <select name="<?= e($k['kode']) ?>" class="form-select" required>
                        <option value="" disabled <?= $input_vals[$k['kode']] === '' ? 'selected' : '' ?>>
                            -- Pilih kondisi lapangan --
                        </option>
                        <?php foreach ($skala_map[$k['id']] ?? [] as $sk): ?>
                            <option value="<?= (int)$sk['nilai'] ?>" <?= $input_vals[$k['kode']] === (int)$sk['nilai'] ? 'selected' : '' ?>>
                                <?= e(format_skala_text($sk['label_skala'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endforeach; ?>

            <div class="mt-4 pt-1">
                <button type="submit" class="btn btn-terracotta w-100">
                    Analisis Kelayakan Lokasi
                </button>
            </div>
        </form>
    </div>

    <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
        <button class="btn btn-outline-editorial" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTop10">
            <i class="bi bi-list-ol me-1"></i> Lihat 10 Lokasi Referensi Terbaik
        </button>
        <button class="btn btn-outline-editorial" type="button" data-bs-toggle="collapse" data-bs-target="#collapseMetode">
            <i class="bi bi-info-circle me-1"></i> Tentang Metode &amp; Akurasi Sistem
        </button>
    </div>

    <div class="collapse mb-3" id="collapseTop10">
        <div class="card-editorial p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">10 Titik Terbaik dari Hasil Survei Lapangan Kawasan Kampus</h6>
                <?php if (is_admin()): ?>
                    <a href="dashboard.php" class="small text-decoration-none" style="color: var(--accent);">Lihat semua 60+ &rarr;</a>
                <?php endif; ?>
            </div>
            <div class="table-responsive">
                <table class="table table-editorial table-sm mb-0 small">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Lokasi</th>
                            <th>Area</th>
                            <th class="text-end">Skor V</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top10 as $row): ?>
                            <?php
                            $p_cls = $row['label_wp'] === 'Layak' ? 'status-layak' :
                                    ($row['label_wp'] === 'Pertimbangkan' ? 'status-pertimbangkan' : 'status-hindari');
                            ?>
                            <tr>
                                <td class="fw-bold"><?= (int)$row['peringkat'] ?></td>
                                <td><?= e($row['nama_lokasi']) ?></td>
                                <td style="color: var(--text-muted);"><?= e($row['area']) ?></td>
                                <td class="text-end"><?= number_format((float)$row['vektor_v'], 4) ?></td>
                                <td class="text-center"><span class="status-pill <?= $p_cls ?>"><?= e($row['label_wp']) ?></span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="collapse mb-3" id="collapseMetode">
        <div class="card-editorial p-4 small" style="color: var(--text-muted); line-height: 1.65;">
            <h6 class="fw-bold mb-2" style="color: var(--text-main);">Bagaimana Sistem Ini Bekerja?</h6>
            <p class="mb-2">
                Penilaian didasarkan pada 60 titik observasi lapangan di kawasan sekitar kampus di Kota Malang
                (Gajayana, Sumbersari, Dinoyo, dan Sigura-gura) dengan pembobotan kriteria yang divalidasi langsung bersama pengelola usaha kuliner.
            </p>
            <?php if ($meta): ?>
                <div class="p-3 rounded-3" style="background-color: var(--bg-soft); color: var(--text-main);">
                    Algoritma Klasifikasi: <strong><?= e($meta['best_model']['algoritma']) ?></strong> &bull;
                    Akurasi Pengujian: <strong><?= number_format($meta['best_model']['accuracy'] * 100, 1) ?>%</strong> &bull;
                    Kecocokan Validasi Narasumber: <strong><?= (int)$meta['validasi_narasumber']['cocok'] ?> dari <?= (int)$meta['validasi_narasumber']['total'] ?> sampel</strong>
                </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>