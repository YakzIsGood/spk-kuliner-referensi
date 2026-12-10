<?php
require_once __DIR__ . '/config/koneksi.php';

if (is_logged_in()) {
    header("Location: riwayat.php");
    exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nama === '' || $username === '' || strlen($password) < 4) {
        $err = "Lengkapi semua kolom dan gunakan kata sandi minimal 4 karakter.";
    } else {
        $cek = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :u");
        $cek->execute([':u' => $username]);
        if ((int)$cek->fetchColumn() > 0) {
            $err = "Username sudah digunakan. Silakan pilih username lain.";
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO users (username, password_hash, nama_lengkap, role)
                VALUES (:u, :h, :n, 'user')
            ");
            $stmt->execute([
                ':u' => $username,
                ':h' => password_hash($password, PASSWORD_DEFAULT),
                ':n' => $nama,
            ]);
            header("Location: login.php?registered=1");
            exit;
        }
    }
}

$page_title = "Daftar Akun — Lokakarya Kuliner Kampus";
require_once __DIR__ . '/includes/layout_header.php';
?>
<div class="mx-auto" style="max-width: 440px;">
    <div class="card-editorial p-4 p-md-5">
        <h4 class="fw-bold mb-1 text-center">Buat Akun Baru</h4>
        <p class="small text-center mb-4" style="color: var(--text-muted);">
            Simpan dan bandingkan beberapa calon lokasi usaha kuliner Anda
        </p>

        <?php if ($err): ?>
            <div class="alert alert-danger small py-2"><?= e($err) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Nama Lengkap / Nama Usaha</label>
                <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Rina — Kedai Kopi" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Kata Sandi</label>
                <div class="position-relative">
                    <input type="password" name="password" id="inpRegPass" class="form-control pe-5" minlength="4" required>
                    <button type="button" class="btn border-0 position-absolute top-50 end-0 translate-middle-y me-1 px-2"
                            style="color: var(--text-muted);" onclick="togglePassword('inpRegPass', 'iconEyeReg')"
                            aria-label="Tampilkan atau sembunyikan kata sandi">
                        <i class="bi bi-eye" id="iconEyeReg"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-terracotta w-100">Daftar Akun</button>
        </form>

        <div class="text-center mt-3 small">
            Sudah punya akun? <a href="login.php" class="fw-semibold text-decoration-none" style="color: var(--accent);">Masuk di sini</a>
        </div>
    </div>
</div>
<script>
function togglePassword(inputId, iconId) {
    const inp = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        inp.type = 'password';
        icon.className = 'bi bi-eye';
    }
}
</script>
<?php require_once __DIR__ . '/includes/layout_footer.php'; ?>