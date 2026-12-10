<?php
require_once __DIR__ . '/config/koneksi.php';

if (is_logged_in()) {
    header("Location: " . (is_admin() ? "dashboard.php" : "riwayat.php"));
    exit;
}

// Pastikan akun contoh user reguler tersedia jika belum ada
try {
    $cek_u = $pdo->query("SELECT COUNT(*) FROM users WHERE username = 'user'")->fetchColumn();
    if ((int)$cek_u === 0) {
        $stmt_ins = $pdo->prepare("INSERT INTO users (username, password_hash, nama_lengkap, role) VALUES ('user', :h, 'Pelaku Usaha Kuliner', 'user')");
        $stmt_ins->execute([':h' => password_hash('user123', PASSWORD_DEFAULT)]);
    }
} catch (Exception $e) {}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
    $stmt->execute([':u' => $username]);
    $user = $stmt->fetch();

    if ($user && verify_app_password($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];
        header("Location: " . ($user['role'] === 'admin' ? "dashboard.php" : "riwayat.php"));
        exit;
    } else {
        $error = "Username atau kata sandi tidak sesuai.";
    }
}

$page_title = "Masuk Akun — Lokakarya Kuliner Kampus";
require_once __DIR__ . '/includes/layout_header.php';
?>
<div class="mx-auto" style="max-width: 440px;">
    <div class="card-editorial p-4 p-md-5">
        <h4 class="fw-bold mb-1 text-center">Masuk ke Akun</h4>
        <p class="small text-center mb-4" style="color: var(--text-muted);">
            Simpan riwayat perbandingan lokasi atau kelola data survei
        </p>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert alert-success small py-2">Pendaftaran berhasil. Silakan masuk dengan akun Anda.</div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger small py-2"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" id="inpUser" class="form-control" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label">Kata Sandi</label>
                <div class="position-relative">
                    <input type="password" name="password" id="inpPass" class="form-control pe-5" required>
                    <button type="button" class="btn border-0 position-absolute top-50 end-0 translate-middle-y me-1 px-2"
                            style="color: var(--text-muted);" onclick="togglePassword('inpPass', 'iconEyeLogin')"
                            aria-label="Tampilkan atau sembunyikan kata sandi">
                        <i class="bi bi-eye" id="iconEyeLogin"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-terracotta w-100">Masuk</button>
        </form>

        <div class="text-center mt-3 small">
            Belum punya akun? <a href="register.php" class="fw-semibold text-decoration-none" style="color: var(--accent);">Daftar gratis</a>
        </div>

        <hr class="my-4" style="border-color: var(--border-subtle);">

        <div class="small" style="color: var(--text-muted);">
            <div class="mb-2 fw-semibold text-center" style="font-size: 0.8rem;">Akun Demo (klik untuk isi otomatis)</div>
            <div class="row g-2">
                <div class="col-6">
                    <button type="button"
                            class="btn btn-outline-editorial w-100 h-100 text-start p-2 d-flex flex-column justify-content-between"
                            style="white-space: normal; line-height: 1.35;"
                            onclick="isiAkun('user','user123')">
                        <div>
                            <div class="fw-bold" style="color: var(--text-main); font-size: 0.82rem;">User Reguler</div>
                            <div style="font-size: 0.74rem; color: var(--text-muted);">Riwayat lokasi</div>
                        </div>
                        <div class="mt-2 pt-1 border-top" style="border-color: var(--border-subtle) !important; font-size: 0.74rem;">
                            <code>user</code> / <code>user123</code>
                        </div>
                    </button>
                </div>
                <div class="col-6">
                    <button type="button"
                            class="btn btn-outline-editorial w-100 h-100 text-start p-2 d-flex flex-column justify-content-between"
                            style="white-space: normal; line-height: 1.35;"
                            onclick="isiAkun('admin','admin123')">
                        <div>
                            <div class="fw-bold" style="color: var(--text-main); font-size: 0.82rem;">Admin</div>
                            <div style="font-size: 0.74rem; color: var(--text-muted);">Data 60+ &amp; bobot</div>
                        </div>
                        <div class="mt-2 pt-1 border-top" style="border-color: var(--border-subtle) !important; font-size: 0.74rem;">
                            <code>admin</code> / <code>admin123</code>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
function isiAkun(u, p) {
    document.getElementById('inpUser').value = u;
    document.getElementById('inpPass').value = p;
}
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