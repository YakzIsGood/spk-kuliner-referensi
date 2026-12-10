<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/wp_engine.php';
require_role(['admin']);

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'simpan_bobot') {
        $bobot_arr = $_POST['bobot'] ?? [];
        $jenis_arr = $_POST['jenis'] ?? [];
        $nama_arr  = $_POST['nama_kriteria'] ?? [];
        $aktif_arr = $_POST['aktif'] ?? [];

        $total_aktif = 0.0;
        foreach ($bobot_arr as $kid => $val) {
            if (isset($aktif_arr[$kid])) {
                $total_aktif += (float)$val;
            }
        }

        if (abs($total_aktif - 100.0) > 0.01) {
            $err = "Gagal menyimpan: Total bobot aktif saat ini " . number_format($total_aktif, 2) . "%. Total bobot harus tepat 100%.";
        } else {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare("
                    UPDATE kriteria
                    SET nama_kriteria = :nama, jenis = :jenis, bobot = :bobot, aktif = :aktif
                    WHERE id = :id
                ");
                foreach ($bobot_arr as $kid => $val) {
                    $stmt->execute([
                        ':nama'  => trim($nama_arr[$kid] ?? ''),
                        ':jenis' => ($jenis_arr[$kid] === 'Cost') ? 'Cost' : 'Benefit',
                        ':bobot' => (float)$val,
                        ':aktif' => isset($aktif_arr[$kid]) ? 1 : 0,
                        ':id'    => (int)$kid,
                    ]);
                }
                $pdo->commit();
                hitung_semua_wp($pdo);
                $msg = "Komposisi bobot berhasil disimpan (100%) dan seluruh peringkat WP telah diperbarui.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $err = "Terjadi kesalahan: " . $e->getMessage();
            }
        }
    } elseif ($aksi === 'tambah_kriteria') {
        $kode  = strtoupper(trim($_POST['kode_baru'] ?? ''));
        $nama  = trim($_POST['nama_baru'] ?? '');
        $jenis = ($_POST['jenis_baru'] === 'Cost') ? 'Cost' : 'Benefit';
        $bobot = (float)($_POST['bobot_baru'] ?? 0);
        $alasan = trim($_POST['alasan_baru'] ?? '');
        $s1 = trim($_POST['skala_1'] ?? 'Rendah');
        $s2 = trim($_POST['skala_2'] ?? 'Sedang');
        $s3 = trim($_POST['skala_3'] ?? 'Tinggi');

        if ($kode === '' || $nama === '') {
            $err = "Kode dan nama kriteria baru wajib diisi.";
        } else {
            try {
                $pdo->beginTransaction();
                $stmt = $pdo->prepare("
                    INSERT INTO kriteria (kode, nama_kriteria, jenis, bobot, alasan_bobot, aktif)
                    VALUES (:kode, :nama, :jenis, :bobot, :alasan, 0)
                ");
                $stmt->execute([
                    ':kode' => $kode, ':nama' => $nama, ':jenis' => $jenis,
                    ':bobot' => $bobot, ':alasan' => $alasan
                ]);
                $new_kid = (int)$pdo->lastInsertId();

                $stmt_s = $pdo->prepare("INSERT INTO skala_kriteria (kriteria_id, nilai, label_skala) VALUES (:kid, :n, :lbl)");
                $stmt_s->execute([':kid' => $new_kid, ':n' => 1, ':lbl' => $s1]);
                $stmt_s->execute([':kid' => $new_kid, ':n' => 2, ':lbl' => $s2]);
                $stmt_s->execute([':kid' => $new_kid, ':n' => 3, ':lbl' => $s3]);

                $pdo->commit();
                $msg = "Kriteria $kode ditambahkan (nonaktif). Centang aktif lalu sesuaikan bobot agar totalnya 100%.";
            } catch (Exception $e) {
                $pdo->rollBack();
                $err = "Gagal menambah kriteria: " . $e->getMessage();
            }
        }
    }
}

$kriteria_list = $pdo->query("SELECT * FROM kriteria ORDER BY id ASC")->fetchAll();
$next_c_num = count($kriteria_list) + 1;

$page_title = "Kriteria & Bobot — Admin";
require_once __DIR__ . '/includes/layout_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Kriteria &amp; Pembobotan WP</h3>
        <p class="small mb-0" style="color: var(--text-muted);">Total bobot seluruh kriteria aktif wajib berjumlah tepat 100%</p>
    </div>
    <button class="btn btn-outline-editorial" data-bs-toggle="modal" data-bs-target="#modalKriteriaBaru">
        <i class="bi bi-plus-lg me-1"></i> Tambah Kriteria
    </button>
</div>

<?php if ($msg): ?><div class="alert alert-success small py-2"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger small py-2"><?= e($err) ?></div><?php endif; ?>

<div id="alertBobot" class="alert alert-success d-flex justify-content-between align-items-center py-2 rounded-3">
    <span id="textBobot" class="small fw-medium">Total bobot kriteria aktif sudah tepat 100%.</span>
    <span class="fw-bold">Total: <span id="totalBobotVal">100</span>%</span>
</div>

<div class="card-editorial p-4">
    <form method="POST">
        <input type="hidden" name="aksi" value="simpan_bobot">
        <div class="table-responsive">
            <table class="table table-editorial align-middle small">
                <thead>
                    <tr>
                        <th class="text-center">Aktif</th>
                        <th class="text-center">Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Atribut</th>
                        <th style="width: 145px;">Bobot (%)</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($kriteria_list as $k): ?>
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input chk-aktif" name="aktif[<?= (int)$k['id'] ?>]"
                                       value="1" <?= (int)$k['aktif'] === 1 ? 'checked' : '' ?> onchange="hitungTotalBobot()">
                            </td>
                            <td class="text-center fw-bold" style="color: var(--accent);"><?= e($k['kode']) ?></td>
                            <td>
                                <input type="text" name="nama_kriteria[<?= (int)$k['id'] ?>]" class="form-control form-control-sm"
                                       value="<?= e($k['nama_kriteria']) ?>" required>
                            </td>
                            <td>
                                <select name="jenis[<?= (int)$k['id'] ?>]" class="form-select form-select-sm">
                                    <option value="Benefit" <?= $k['jenis'] === 'Benefit' ? 'selected' : '' ?>>Benefit</option>
                                    <option value="Cost" <?= $k['jenis'] === 'Cost' ? 'selected' : '' ?>>Cost</option>
                                </select>
                            </td>
                            <td>
                                <div class="input-group input-group-sm">
                                    <input type="number" step="0.1" min="0" max="100" name="bobot[<?= (int)$k['id'] ?>]"
                                           class="form-control text-end fw-bold inp-bobot" value="<?= (float)$k['bobot'] ?>"
                                           oninput="hitungTotalBobot()" required>
                                    <span class="input-group-text bg-white">%</span>
                                </div>
                            </td>
                            <td style="color: var(--text-muted);"><?= e($k['alasan_bobot']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
            <button type="button" class="btn btn-outline-editorial btn-sm" onclick="resetBobotNarasumber()">
                Reset Bobot Wawancara (20, 10, 10, 20, 40)
            </button>
            <button type="submit" id="btnSimpanBobot" class="btn btn-terracotta btn-sm px-4">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<div class="modal fade" id="modalKriteriaBaru" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content rounded-4 border-0">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-bold">Tambah Kriteria Penilaian Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-0">
                <input type="hidden" name="aksi" value="tambah_kriteria">
                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label">Kode</label>
                        <input type="text" name="kode_baru" class="form-control form-control-sm" value="C<?= $next_c_num ?>" required>
                    </div>
                    <div class="col-8">
                        <label class="form-label">Atribut</label>
                        <select name="jenis_baru" class="form-select form-select-sm">
                            <option value="Benefit">Benefit</option>
                            <option value="Cost">Cost</option>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nama Kriteria</label>
                    <input type="text" name="nama_baru" class="form-control form-control-sm" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Bobot Awal (%)</label>
                    <input type="number" step="0.1" name="bobot_baru" class="form-control form-control-sm" value="10" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan</label>
                    <input type="text" name="alasan_baru" class="form-control form-control-sm">
                </div>
                <label class="form-label">Deskripsi Kondisi (1 sampai 3):</label>
                <input type="text" name="skala_1" class="form-control form-control-sm mb-1" placeholder="Kondisi tingkat 1 (kurang)" required>
                <input type="text" name="skala_2" class="form-control form-control-sm mb-1" placeholder="Kondisi tingkat 2 (sedang)" required>
                <input type="text" name="skala_3" class="form-control form-control-sm" placeholder="Kondisi tingkat 3 (sangat baik)" required>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-editorial btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-terracotta btn-sm">Tambah</button>
            </div>
        </form>
    </div>
</div>

<script>
function hitungTotalBobot() {
    const chks = document.querySelectorAll('.chk-aktif');
    const inps = document.querySelectorAll('.inp-bobot');
    let total = 0;
    chks.forEach((chk, idx) => {
        if (chk.checked) {
            total += parseFloat(inps[idx].value) || 0;
        }
    });
    total = Math.round(total * 100) / 100;
    document.getElementById('totalBobotVal').textContent = total;

    const alertBox = document.getElementById('alertBobot');
    const textBox  = document.getElementById('textBobot');
    const btnSave  = document.getElementById('btnSimpanBobot');

    if (Math.abs(total - 100) < 0.01) {
        alertBox.className = 'alert alert-success d-flex justify-content-between align-items-center py-2 rounded-3';
        textBox.textContent = 'Total bobot kriteria aktif sudah tepat 100%. Siap disimpan.';
        btnSave.disabled = false;
    } else {
        const selisih = Math.round((100 - total) * 100) / 100;
        const ket = selisih > 0 ? `kurang ${selisih}% lagi` : `kelebihan ${Math.abs(selisih)}%`;
        alertBox.className = 'alert alert-danger d-flex justify-content-between align-items-center py-2 rounded-3';
        textBox.textContent = `Notice: Total bobot harus tepat 100% (saat ini ${ket}).`;
        btnSave.disabled = true;
    }
}

function resetBobotNarasumber() {
    const defaultVals = [20, 10, 10, 20, 40];
    const chks = document.querySelectorAll('.chk-aktif');
    const inps = document.querySelectorAll('.inp-bobot');
    chks.forEach((chk, idx) => {
        if (idx < 5) {
            chk.checked = true;
            inps[idx].value = defaultVals[idx];
        } else {
            chk.checked = false;
            inps[idx].value = 0;
        }
    });
    hitungTotalBobot();
}

document.addEventListener('DOMContentLoaded', hitungTotalBobot);
</script>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>