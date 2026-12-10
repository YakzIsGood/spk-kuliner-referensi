<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/wp_engine.php';
require_role(['admin']);

$kriteria = $pdo->query("SELECT * FROM kriteria WHERE aktif = 1 ORDER BY id ASC")->fetchAll();
$skala_rows = $pdo->query("SELECT * FROM skala_kriteria ORDER BY kriteria_id ASC, nilai ASC")->fetchAll();
$skala_map = [];
foreach ($skala_rows as $s) {
    $skala_map[$s['kriteria_id']][] = $s;
}

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        $kode = strtoupper(trim($_POST['kode'] ?? ''));
        $nama = trim($_POST['nama_lokasi'] ?? '');
        $area = trim($_POST['area'] ?? '');
        $penginput = trim($_POST['penginput'] ?? $_SESSION['nama_lengkap']);
        $skor_post = $_POST['skor'] ?? [];

        if ($kode === '' || $nama === '' || $area === '') {
            $err = "Kode, nama lokasi, dan area wajib diisi.";
        } else {
            try {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("
                    INSERT INTO lokasi (kode, nama_lokasi, area, sumber_data, penginput)
                    VALUES (:kode, :nama, :area, 'Survei Tim', :penginput)
                ");
                $stmt->execute([':kode' => $kode, ':nama' => $nama, ':area' => $area, ':penginput' => $penginput]);
                $new_id = (int)$pdo->lastInsertId();

                $stmt_n = $pdo->prepare("INSERT INTO penilaian_lokasi (lokasi_id, kriteria_id, nilai) VALUES (:lid, :kid, :val)");
                foreach ($kriteria as $k) {
                    $val = max(1, min(3, (int)($skor_post[$k['id']] ?? 2)));
                    $stmt_n->execute([':lid' => $new_id, ':kid' => $k['id'], ':val' => $val]);
                }
                $pdo->commit();
                hitung_semua_wp($pdo);
                $msg = "Lokasi $kode berhasil ditambahkan dan peringkat WP telah diperbarui.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $err = "Gagal menambah lokasi: " . $e->getMessage();
            }
        }
    } elseif ($aksi === 'edit') {
        $lid  = (int)($_POST['lokasi_id'] ?? 0);
        $nama = trim($_POST['nama_lokasi'] ?? '');
        $area = trim($_POST['area'] ?? '');
        $skor_post = $_POST['skor'] ?? [];

        if ($lid > 0 && $nama !== '' && $area !== '') {
            try {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("UPDATE lokasi SET nama_lokasi = :nama, area = :area WHERE id = :id");
                $stmt->execute([':nama' => $nama, ':area' => $area, ':id' => $lid]);

                $stmt_up = $pdo->prepare("
                    INSERT INTO penilaian_lokasi (lokasi_id, kriteria_id, nilai)
                    VALUES (:lid, :kid, :val)
                    ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)
                ");
                foreach ($kriteria as $k) {
                    $val = max(1, min(3, (int)($skor_post[$k['id']] ?? 2)));
                    $stmt_up->execute([':lid' => $lid, ':kid' => $k['id'], ':val' => $val]);
                }
                $pdo->commit();
                hitung_semua_wp($pdo);
                $msg = "Data lokasi diperbarui dan peringkat WP dihitung ulang.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $err = "Gagal memperbarui data: " . $e->getMessage();
            }
        }
    } elseif ($aksi === 'hapus') {
        $lid = (int)($_POST['lokasi_id'] ?? 0);
        if ($lid > 0) {
            $stmt = $pdo->prepare("DELETE FROM lokasi WHERE id = :id");
            $stmt->execute([':id' => $lid]);
            hitung_semua_wp($pdo);
            $msg = "Lokasi berhasil dihapus.";
        }
    }
}

$max_num = (int)$pdo->query("SELECT MAX(CAST(SUBSTRING(kode, 2) AS UNSIGNED)) FROM lokasi WHERE kode REGEXP '^L[0-9]+$'")->fetchColumn();
$next_kode = 'L' . str_pad((string)($max_num + 1), 2, '0', STR_PAD_LEFT);

$lokasi_list = $pdo->query("
    SELECT l.*, h.peringkat, h.label_wp
    FROM lokasi l
    LEFT JOIN hasil_wp h ON l.id = h.lokasi_id
    ORDER BY l.id DESC
")->fetchAll();

$nilai_rows = $pdo->query("SELECT lokasi_id, kriteria_id, nilai FROM penilaian_lokasi")->fetchAll();
$nilai_map = [];
foreach ($nilai_rows as $nr) {
    $nilai_map[$nr['lokasi_id']][$nr['kriteria_id']] = (int)$nr['nilai'];
}

$page_title = "Kelola Lokasi — Admin";
require_once __DIR__ . '/includes/layout_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Kelola Data Lokasi Survei</h3>
        <p class="small mb-0" style="color: var(--text-muted);">Perubahan data otomatis memperbarui perhitungan WP</p>
    </div>
    <button class="btn btn-terracotta" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
    </button>
</div>

<?php if ($msg): ?><div class="alert alert-success small py-2"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger small py-2"><?= e($err) ?></div><?php endif; ?>

<div class="card-editorial p-3">
    <div class="table-responsive">
        <table class="table table-editorial table-hover align-middle small mb-0">
            <thead>
                <tr>
                    <th class="text-center">Kode</th>
                    <th>Nama / Patokan Lokasi</th>
                    <th>Area</th>
                    <?php foreach ($kriteria as $k): ?>
                        <th class="text-center"><?= e($k['kode']) ?></th>
                    <?php endforeach; ?>
                    <th class="text-center">Rank</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($lokasi_list as $l): ?>
                    <?php
                    $p_cls = $l['label_wp'] === 'Layak' ? 'status-layak' :
                            ($l['label_wp'] === 'Pertimbangkan' ? 'status-pertimbangkan' : 'status-hindari');
                    ?>
                    <tr>
                        <td class="text-center fw-bold" style="color: var(--accent);"><?= e($l['kode']) ?></td>
                        <td>
                            <div class="fw-semibold"><?= e($l['nama_lokasi']) ?></div>
                            <div style="font-size: 0.75rem; color: var(--text-muted);">Penginput: <?= e($l['penginput']) ?></div>
                        </td>
                        <td><?= e($l['area']) ?></td>
                        <?php foreach ($kriteria as $k): ?>
                            <td class="text-center"><?= $nilai_map[$l['id']][$k['id']] ?? 2 ?></td>
                        <?php endforeach; ?>
                        <td class="text-center fw-bold">#<?= (int)$l['peringkat'] ?></td>
                        <td class="text-center"><span class="status-pill <?= $p_cls ?>"><?= e($l['label_wp']) ?></span></td>
                        <td class="text-center text-nowrap">
                            <button class="btn btn-outline-editorial btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit<?= (int)$l['id'] ?>">Edit</button>
                            <form method="POST" class="d-inline" onsubmit="return confirm('Hapus lokasi <?= e($l['kode']) ?>?')">
                                <input type="hidden" name="aksi" value="hapus">
                                <input type="hidden" name="lokasi_id" value="<?= (int)$l['id'] ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="modalEdit<?= (int)$l['id'] ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <form method="POST" class="modal-content rounded-4 border-0">
                                <div class="modal-header border-0">
                                    <h6 class="modal-title fw-bold">Edit Lokasi <?= e($l['kode']) ?></h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body pt-0">
                                    <input type="hidden" name="aksi" value="edit">
                                    <input type="hidden" name="lokasi_id" value="<?= (int)$l['id'] ?>">
                                    <div class="mb-2">
                                        <label class="form-label">Nama / Patokan Lokasi</label>
                                        <input type="text" name="nama_lokasi" class="form-control form-control-sm" value="<?= e($l['nama_lokasi']) ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Area Wilayah</label>
                                        <input type="text" name="area" class="form-control form-control-sm" value="<?= e($l['area']) ?>" required>
                                    </div>
                                    <?php foreach ($kriteria as $k): ?>
                                        <?php $cur_v = $nilai_map[$l['id']][$k['id']] ?? 2; ?>
                                        <div class="mb-2">
                                            <label class="form-label"><?= e($k['nama_kriteria']) ?></label>
                                            <select name="skor[<?= (int)$k['id'] ?>]" class="form-select form-select-sm">
                                                <?php foreach ($skala_map[$k['id']] ?? [] as $sk): ?>
                                                    <option value="<?= (int)$sk['nilai'] ?>" <?= $cur_v === (int)$sk['nilai'] ? 'selected' : '' ?>>
                                                        <?= e(format_skala_text($sk['label_skala'])) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-outline-editorial btn-sm" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-terracotta btn-sm">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content rounded-4 border-0">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-bold">Tambah Titik Lokasi Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-0">
                <input type="hidden" name="aksi" value="tambah">
                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label">Kode</label>
                        <input type="text" name="kode" class="form-control form-control-sm" value="<?= e($next_kode) ?>" required>
                    </div>
                    <div class="col-8">
                        <label class="form-label">Area Wilayah</label>
                        <select name="area" class="form-select form-select-sm">
                            <option value="Sekitar Gajayana">Sekitar Gajayana</option>
                            <option value="Sekitar Sumbersari">Sekitar Sumbersari</option>
                            <option value="Sekitar Dinoyo">Sekitar Dinoyo</option>
                            <option value="Sekitar Sigura-gura & Watugong">Sekitar Sigura-gura &amp; Watugong</option>
                            <option value="Area Dalam / Gerbang UIN">Area Dalam / Gerbang UIN</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nama / Patokan Lokasi</label>
                    <input type="text" name="nama_lokasi" class="form-control form-control-sm" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Penginput</label>
                    <input type="text" name="penginput" class="form-control form-control-sm" value="<?= e($_SESSION['nama_lengkap']) ?>" required>
                </div>
                <?php foreach ($kriteria as $k): ?>
                    <div class="mb-2">
                        <label class="form-label"><?= e($k['nama_kriteria']) ?></label>
                        <select name="skor[<?= (int)$k['id'] ?>]" class="form-select form-select-sm">
                            <?php foreach ($skala_map[$k['id']] ?? [] as $sk): ?>
                                <option value="<?= (int)$sk['nilai'] ?>" <?= (int)$sk['nilai'] === 2 ? 'selected' : '' ?>>
                                    <?= e(format_skala_text($sk['label_skala'])) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-editorial btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-terracotta btn-sm">Simpan Lokasi</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>