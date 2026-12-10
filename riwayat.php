<?php
require_once __DIR__ . '/config/koneksi.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'hapus') {
    $rid = (int)($_POST['id'] ?? 0);
    $stmt_del = $pdo->prepare("DELETE FROM riwayat_analisis WHERE id = :id AND user_id = :uid");
    $stmt_del->execute([':id' => $rid, ':uid' => $_SESSION['user_id']]);
    header("Location: riwayat.php");
    exit;
}

$stmt = $pdo->prepare("
    SELECT * FROM riwayat_analisis
    WHERE user_id = :uid
    ORDER BY vektor_s DESC, created_at DESC
");
$stmt->execute([':uid' => $_SESSION['user_id']]);
$riwayat = $stmt->fetchAll();

$page_title = "Riwayat Analisis Saya — Lokakarya Kuliner Kampus";
require_once __DIR__ . '/includes/layout_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Riwayat Analisis Lokasi Saya</h3>
        <p class="small mb-0" style="color: var(--text-muted);">
            Diurutkan berdasarkan skor tertinggi untuk memudahkan Anda membandingkan kandidat lokasi terbaik
        </p>
    </div>
    <a href="index.php" class="btn btn-terracotta btn-sm px-3">
        <i class="bi bi-plus-lg me-1"></i> Evaluasi Lokasi Baru
    </a>
</div>

<div class="card-editorial p-3 p-md-4">
    <?php if (empty($riwayat)): ?>
        <div class="text-center py-5">
            <p class="mb-3" style="color: var(--text-muted);">Belum ada riwayat evaluasi lokasi yang tersimpan di akun Anda.</p>
            <a href="index.php" class="btn btn-terracotta btn-sm">Mulai Seleksi Lokasi Pertama</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-editorial table-hover align-middle small mb-0">
                <thead>
                    <tr>
                        <th>Nama Calon Lokasi</th>
                        <th class="text-center">Skor (C1–C5)</th>
                        <th class="text-end">Skor WP</th>
                        <th class="text-center">Hasil AI</th>
                        <th>Waktu Uji</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($riwayat as $r): ?>
                        <?php
                        $p_cls = $r['prediksi_ai'] === 'Layak' ? 'status-layak' :
                                ($r['prediksi_ai'] === 'Pertimbangkan' ? 'status-pertimbangkan' : 'status-hindari');
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= e($r['nama_calon']) ?></td>
                            <td class="text-center"><?= "{$r['c1']}, {$r['c2']}, {$r['c3']}, {$r['c4']}, {$r['c5']}" ?></td>
                            <td class="text-end fw-bold"><?= number_format((float)$r['vektor_s'], 4) ?></td>
                            <td class="text-center"><span class="status-pill <?= $p_cls ?>"><?= e($r['prediksi_ai']) ?></span></td>
                            <td style="color: var(--text-muted);"><?= date('d M Y, H:i', strtotime($r['created_at'])) ?></td>
                            <td class="text-center text-nowrap">
                                <a href="cetak_hasil.php?id=<?= (int)$r['id'] ?>" target="_blank" class="btn btn-outline-editorial btn-sm">
                                    <i class="bi bi-download me-1"></i> PDF
                                </a>
                                <form method="POST" class="d-inline" onsubmit="return confirm('Hapus riwayat ini?')">
                                    <input type="hidden" name="aksi" value="hapus">
                                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>