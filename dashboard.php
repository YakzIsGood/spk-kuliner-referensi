<?php
require_once __DIR__ . '/config/koneksi.php';
require_role(['admin']);

$kriteria = $pdo->query("SELECT * FROM kriteria WHERE aktif = 1 ORDER BY id ASC")->fetchAll();

$filter_area  = trim($_GET['area'] ?? '');
$filter_label = trim($_GET['label'] ?? '');
$keyword      = trim($_GET['q'] ?? '');
$sort_by      = $_GET['sort'] ?? 'peringkat';
$sort_dir     = strtolower($_GET['dir'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';

$areas = $pdo->query("SELECT DISTINCT area FROM lokasi ORDER BY area ASC")->fetchAll(PDO::FETCH_COLUMN);

$where = [];
$params = [];
if ($filter_area !== '') {
    $where[] = "l.area = :area";
    $params[':area'] = $filter_area;
}
if ($filter_label !== '') {
    $where[] = "h.label_wp = :label";
    $params[':label'] = $filter_label;
}
if ($keyword !== '') {
    $where[] = "(l.kode LIKE :kw1 OR l.nama_lokasi LIKE :kw2 OR l.penginput LIKE :kw3)";
    $params[':kw1'] = "%$keyword%";
    $params[':kw2'] = "%$keyword%";
    $params[':kw3'] = "%$keyword%";
}

$sql = "
    SELECT l.*, h.vektor_s, h.vektor_v, h.peringkat, h.label_wp
    FROM lokasi l
    LEFT JOIN hasil_wp h ON l.id = h.lokasi_id
";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$allowed_sorts = [
    'peringkat' => "h.peringkat $sort_dir, l.id ASC",
    'kode'      => "CAST(SUBSTRING(l.kode, 2) AS UNSIGNED) $sort_dir, l.kode $sort_dir",
    'nama'      => "l.nama_lokasi $sort_dir",
    'area'      => "l.area $sort_dir, h.peringkat ASC",
    'vektor_s'  => "h.vektor_s $sort_dir",
    'vektor_v'  => "h.vektor_v $sort_dir",
    'status'    => "FIELD(h.label_wp, 'Layak', 'Pertimbangkan', 'Hindari') $sort_dir, h.peringkat ASC",
];

$kriteria_kode_map = [];
foreach ($kriteria as $k) {
    $kriteria_kode_map[$k['kode']] = (int)$k['id'];
}

if (isset($allowed_sorts[$sort_by])) {
    $sql .= " ORDER BY " . $allowed_sorts[$sort_by];
} elseif (isset($kriteria_kode_map[$sort_by])) {
    $kid = $kriteria_kode_map[$sort_by];
    $sql .= " ORDER BY (SELECT nilai FROM penilaian_lokasi pl WHERE pl.lokasi_id = l.id AND pl.kriteria_id = $kid LIMIT 1) $sort_dir, h.peringkat ASC";
} else {
    $sort_by = 'peringkat';
    $sql .= " ORDER BY h.peringkat ASC, l.id ASC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$nilai_rows = $pdo->query("SELECT lokasi_id, kriteria_id, nilai FROM penilaian_lokasi")->fetchAll();
$nilai_map = [];
foreach ($nilai_rows as $nr) {
    $nilai_map[$nr['lokasi_id']][$nr['kriteria_id']] = (int)$nr['nilai'];
}

$stats = $pdo->query("
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN label_wp = 'Layak' THEN 1 ELSE 0 END) AS layak,
        SUM(CASE WHEN label_wp = 'Pertimbangkan' THEN 1 ELSE 0 END) AS pertimbangkan,
        SUM(CASE WHEN label_wp = 'Hindari' THEN 1 ELSE 0 END) AS hindari
    FROM hasil_wp
")->fetch();

$meta = null;
$meta_file = __DIR__ . '/ml/model_metadata.json';
if (file_exists($meta_file)) {
    $meta = json_decode(file_get_contents($meta_file), true);
}

function sort_link(string $col, string $label, string $current_sort, string $current_dir, array $base_query): string {
    $next_dir = ($current_sort === $col && $current_dir === 'ASC') ? 'desc' : 'asc';
    $query = array_merge($base_query, ['sort' => $col, 'dir' => $next_dir]);
    $url = 'dashboard.php?' . http_build_query($query);
    $icon = '';
    if ($current_sort === $col) {
        $icon = $current_dir === 'ASC'
            ? ' <i class="bi bi-arrow-up-short"></i>'
            : ' <i class="bi bi-arrow-down-short"></i>';
    } else {
        $icon = ' <i class="bi bi-arrow-down-up opacity-25" style="font-size: 0.72rem;"></i>';
    }
    return '<a href="' . e($url) . '" class="text-decoration-none d-inline-flex align-items-center" style="color: inherit;">' . e($label) . $icon . '</a>';
}

$base_query = array_filter([
    'q'     => $keyword,
    'area'  => $filter_area,
    'label' => $filter_label,
], fn($v) => $v !== '');

$is_filtered = !empty($base_query);
$page_title = "Data Survei & Peringkat WP — Admin";
require_once __DIR__ . '/includes/layout_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Data Referensi Survei &amp; Peringkat WP</h3>
        <p class="small mb-0" style="color: var(--text-muted);">
            Total <?= (int)($stats['total'] ?? 0) ?> lokasi &bull;
            <span style="color: var(--sage);"><?= (int)($stats['layak'] ?? 0) ?> Layak</span> &bull;
            <span style="color: var(--amber);"><?= (int)($stats['pertimbangkan'] ?? 0) ?> Pertimbangkan</span> &bull;
            <span style="color: var(--crimson);"><?= (int)($stats['hindari'] ?? 0) ?> Hindari</span>
            <?php if ($is_filtered): ?>
                &bull; <strong>Menampilkan <?= count($rows) ?> hasil</strong>
            <?php endif; ?>
        </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-outline-editorial" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAdminInfo">
            <i class="bi bi-sliders me-1"></i> Detail Bobot &amp; Model AI
        </button>
        <a href="export_csv.php" class="btn btn-outline-editorial">
            <i class="bi bi-file-earmark-spreadsheet me-1"></i> CSV
        </a>
        <a href="cetak_laporan.php" target="_blank" class="btn btn-terracotta btn-sm px-3 d-flex align-items-center">
            <i class="bi bi-printer me-1"></i> Cetak PDF
        </a>
    </div>
</div>

<!-- Panel Lipat Detail Bobot & Model AI -->
<div class="collapse mb-4" id="collapseAdminInfo">
    <div class="card-editorial p-4">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small">Komposisi Bobot Aktif</span>
                    <a href="kriteria.php" class="small text-decoration-none" style="color: var(--accent);">Ubah Bobot &rarr;</a>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($kriteria as $k): ?>
                        <span class="px-3 py-1 rounded-pill small" style="background-color: var(--bg-soft);">
                            <strong><?= e($k['kode']) ?></strong> <?= e($k['nama_kriteria']) ?> (<?= (float)$k['bobot'] ?>%)
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small">Evaluasi Model AI</span>
                    <?php if (file_exists(__DIR__ . '/ml/confusion_matrix.png')): ?>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" style="color: var(--accent);" data-bs-toggle="modal" data-bs-target="#modalCM">
                            Confusion Matrix
                        </button>
                    <?php endif; ?>
                </div>
                <?php if ($meta): ?>
                    <div class="small" style="color: var(--text-muted);">
                        <?= e($meta['best_model']['algoritma']) ?> (<?= e($meta['best_model']['split']) ?>) &bull;
                        Akurasi <strong><?= number_format($meta['best_model']['accuracy'] * 100, 1) ?>%</strong> &bull;
                        Validasi Narasumber <strong><?= (int)$meta['validasi_narasumber']['cocok'] ?>/<?= (int)$meta['validasi_narasumber']['total'] ?></strong>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Filter Otomatis & Pencarian -->
<div class="card-editorial p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <input type="hidden" name="sort" value="<?= e($sort_by) ?>">
        <input type="hidden" name="dir" value="<?= strtolower($sort_dir) ?>">
        <div class="col-md-4">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari kode atau nama lokasi..." value="<?= e($keyword) ?>">
        </div>
        <div class="col-md-3">
            <select name="area" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Area Wilayah</option>
                <?php foreach ($areas as $ar): ?>
                    <option value="<?= e($ar) ?>" <?= $filter_area === $ar ? 'selected' : '' ?>><?= e($ar) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <select name="label" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <?php foreach (['Layak', 'Pertimbangkan', 'Hindari'] as $lbl): ?>
                    <option value="<?= $lbl ?>" <?= $filter_label === $lbl ? 'selected' : '' ?>><?= $lbl ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-terracotta btn-sm w-100">Terapkan</button>
            <a href="dashboard.php" class="btn btn-outline-editorial btn-sm">Reset</a>
        </div>
    </form>
</div>

<!-- Tabel Data dengan Header Sort -->
<div class="card-editorial p-3">
    <div class="table-responsive">
        <table class="table table-editorial table-hover align-middle small mb-0">
            <thead>
                <tr>
                    <th class="text-center"><?= sort_link('peringkat', 'Rank', $sort_by, $sort_dir, $base_query) ?></th>
                    <th class="text-center"><?= sort_link('kode', 'Kode', $sort_by, $sort_dir, $base_query) ?></th>
                    <th><?= sort_link('nama', 'Nama / Patokan Lokasi', $sort_by, $sort_dir, $base_query) ?></th>
                    <th><?= sort_link('area', 'Area', $sort_by, $sort_dir, $base_query) ?></th>
                    <?php foreach ($kriteria as $k): ?>
                        <th class="text-center"><?= sort_link($k['kode'], $k['kode'], $sort_by, $sort_dir, $base_query) ?></th>
                    <?php endforeach; ?>
                    <th class="text-end"><?= sort_link('vektor_s', 'Vektor S', $sort_by, $sort_dir, $base_query) ?></th>
                    <th class="text-end"><?= sort_link('vektor_v', 'Vektor V', $sort_by, $sort_dir, $base_query) ?></th>
                    <th class="text-center"><?= sort_link('status', 'Status', $sort_by, $sort_dir, $base_query) ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="<?= 7 + count($kriteria) ?>" class="text-center py-4" style="color: var(--text-muted);">
                            Tidak ada data lokasi yang sesuai dengan filter saat ini.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rows as $r): ?>
                        <?php
                        $p_cls = $r['label_wp'] === 'Layak' ? 'status-layak' :
                                ($r['label_wp'] === 'Pertimbangkan' ? 'status-pertimbangkan' : 'status-hindari');
                        ?>
                        <tr>
                            <td class="text-center fw-bold"><?= (int)$r['peringkat'] ?></td>
                            <td class="text-center" style="color: var(--accent); font-weight: 600;"><?= e($r['kode']) ?></td>
                            <td>
                                <div class="fw-semibold"><?= e($r['nama_lokasi']) ?></div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">Surveior: <?= e($r['penginput']) ?></div>
                            </td>
                            <td><?= e($r['area']) ?></td>
                            <?php foreach ($kriteria as $k): ?>
                                <td class="text-center"><?= $nilai_map[$r['id']][$k['id']] ?? '-' ?></td>
                            <?php endforeach; ?>
                            <td class="text-end"><?= number_format((float)$r['vektor_s'], 4) ?></td>
                            <td class="text-end fw-semibold"><?= number_format((float)$r['vektor_v'], 4) ?></td>
                            <td class="text-center"><span class="status-pill <?= $p_cls ?>"><?= e($r['label_wp']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalCM" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-bold">Confusion Matrix Model AI</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center pt-0">
                <img src="ml/confusion_matrix.png" alt="Confusion Matrix" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>