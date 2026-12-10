<?php
require_once __DIR__ . '/config/koneksi.php';
require_role(['admin']);

$msg = '';
$err = '';
$current_uid = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah') {
        $nama     = trim($_POST['nama_lengkap'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $role     = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $username === '' || strlen($password) < 4) {
            $err = "Lengkapi semua kolom dan gunakan kata sandi minimal 4 karakter.";
        } elseif (!preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $username)) {
            $err = "Username hanya boleh berisi huruf, angka, titik, garis bawah, atau tanda hubung (3–30 karakter).";
        } else {
            $cek = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = :u");
            $cek->execute([':u' => $username]);
            if ((int)$cek->fetchColumn() > 0) {
                $err = "Username '$username' sudah terdaftar. Gunakan username lain.";
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO users (username, password_hash, nama_lengkap, role)
                    VALUES (:u, :h, :n, :r)
                ");
                $stmt->execute([
                    ':u' => $username,
                    ':h' => password_hash($password, PASSWORD_DEFAULT),
                    ':n' => $nama,
                    ':r' => $role,
                ]);
                $label_role = $role === 'admin' ? 'Admin' : 'User Reguler';
                $msg = "Akun $label_role baru ($username) berhasil ditambahkan.";
            }
        }
    } elseif ($aksi === 'edit') {
        $uid      = (int)($_POST['user_id'] ?? 0);
        $nama     = trim($_POST['nama_lengkap'] ?? '');
        $role     = ($_POST['role'] ?? 'user') === 'admin' ? 'admin' : 'user';
        $new_pass = $_POST['password_baru'] ?? '';

        if ($uid <= 0 || $nama === '') {
            $err = "Nama lengkap wajib diisi.";
        } elseif ($new_pass !== '' && strlen($new_pass) < 4) {
            $err = "Kata sandi baru minimal 4 karakter (atau kosongkan jika tidak ingin mengubah).";
        } else {
            // Cegah admin menurunkan role akunnya sendiri
            if ($uid === $current_uid) {
                $role = 'admin';
            }

            if ($new_pass !== '') {
                $stmt = $pdo->prepare("
                    UPDATE users
                    SET nama_lengkap = :n, role = :r, password_hash = :h
                    WHERE id = :id
                ");
                $stmt->execute([
                    ':n'  => $nama,
                    ':r'  => $role,
                    ':h'  => password_hash($new_pass, PASSWORD_DEFAULT),
                    ':id' => $uid,
                ]);
            } else {
                $stmt = $pdo->prepare("
                    UPDATE users
                    SET nama_lengkap = :n, role = :r
                    WHERE id = :id
                ");
                $stmt->execute([
                    ':n'  => $nama,
                    ':r'  => $role,
                    ':id' => $uid,
                ]);
            }

            if ($uid === $current_uid) {
                $_SESSION['nama_lengkap'] = $nama;
            }
            $msg = "Data akun berhasil diperbarui.";
        }
    } elseif ($aksi === 'hapus') {
        $uid = (int)($_POST['user_id'] ?? 0);
        if ($uid === $current_uid) {
            $err = "Anda tidak dapat menghapus akun yang sedang digunakan untuk login.";
        } elseif ($uid > 0) {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = :id");
            $stmt->execute([':id' => $uid]);
            $msg = "Akun berhasil dihapus.";
        }
    }
}

$filter_role = $_GET['role'] ?? '';
$keyword     = trim($_GET['q'] ?? '');

$where = [];
$params = [];
if (in_array($filter_role, ['admin', 'user'], true)) {
    $where[] = "u.role = :role";
    $params[':role'] = $filter_role;
}
if ($keyword !== '') {
    $where[] = "(u.username LIKE :kw1 OR u.nama_lengkap LIKE :kw2)";
    $params[':kw1'] = "%$keyword%";
    $params[':kw2'] = "%$keyword%";
}

$sql = "
    SELECT u.*,
           (SELECT COUNT(*) FROM riwayat_analisis r WHERE r.user_id = u.id) AS jml_riwayat
    FROM users u
";
if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY FIELD(u.role, 'admin', 'user'), u.created_at DESC, u.id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users_list = $stmt->fetchAll();

$total_admin = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
$total_user  = (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();

$page_title = "Kelola Akun — Admin";
require_once __DIR__ . '/includes/layout_header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Kelola Akun Pengguna &amp; Admin</h3>
        <p class="small mb-0" style="color: var(--text-muted);">
            Total <?= $total_admin + $total_user ?> akun &bull;
            <strong style="color: var(--accent);"><?= $total_admin ?> Admin</strong> &bull;
            <span><?= $total_user ?> User Reguler</span>
        </p>
    </div>
    <button class="btn btn-terracotta" data-bs-toggle="modal" data-bs-target="#modalTambahAkun">
        <i class="bi bi-person-plus me-1"></i> Tambah Akun
    </button>
</div>

<?php if ($msg): ?><div class="alert alert-success small py-2"><?= e($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="alert alert-danger small py-2"><?= e($err) ?></div><?php endif; ?>

<!-- Filter Ringkas -->
<div class="card-editorial p-3 mb-3">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-5">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama atau username..." value="<?= e($keyword) ?>">
        </div>
        <div class="col-md-4">
            <select name="role" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Peran</option>
                <option value="admin" <?= $filter_role === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="user" <?= $filter_role === 'user' ? 'selected' : '' ?>>User Reguler</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-terracotta btn-sm w-100">Cari</button>
            <a href="kelola_akun.php" class="btn btn-outline-editorial btn-sm">Reset</a>
        </div>
    </form>
</div>

<!-- Tabel Daftar Akun -->
<div class="card-editorial p-3">
    <div class="table-responsive">
        <table class="table table-editorial table-hover align-middle small mb-0">
            <thead>
                <tr>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th class="text-center">Peran</th>
                    <th class="text-center">Riwayat Uji</th>
                    <th>Terdaftar</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users_list)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4" style="color: var(--text-muted);">
                            Tidak ada akun yang cocok dengan pencarian.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users_list as $u): ?>
                        <?php
                        $is_self = ((int)$u['id'] === $current_uid);
                        $is_role_admin = ($u['role'] === 'admin');
                        ?>
                        <tr>
                            <td>
                                <div class="fw-semibold">
                                    <?= e($u['nama_lengkap']) ?>
                                    <?php if ($is_self): ?>
                                        <span class="ms-1 px-2 py-0 rounded-pill" style="background-color: var(--bg-soft); font-size: 0.72rem; color: var(--text-muted);">Anda</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td><code><?= e($u['username']) ?></code></td>
                            <td class="text-center">
                                <?php if ($is_role_admin): ?>
                                    <span class="status-pill" style="background-color: #FDF1EC; color: var(--accent);">Admin</span>
                                <?php else: ?>
                                    <span class="status-pill" style="background-color: var(--bg-soft); color: var(--text-main);">User Reguler</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?= (int)$u['jml_riwayat'] ?> lokasi</td>
                            <td style="color: var(--text-muted);"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                            <td class="text-center text-nowrap">
                                <button class="btn btn-outline-editorial btn-sm" data-bs-toggle="modal" data-bs-target="#modalEditAkun<?= (int)$u['id'] ?>">
                                    Edit / Sandi
                                </button>
                                <?php if (!$is_self): ?>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Hapus akun <?= e($u['username']) ?>? Seluruh riwayat miliknya juga akan terhapus.')">
                                        <input type="hidden" name="aksi" value="hapus">
                                        <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal Edit Akun & Reset Kata Sandi -->
                        <div class="modal fade" id="modalEditAkun<?= (int)$u['id'] ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" class="modal-content rounded-4 border-0">
                                    <div class="modal-header border-0">
                                        <h6 class="modal-title fw-bold">Edit Akun — <?= e($u['username']) ?></h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body pt-0">
                                        <input type="hidden" name="aksi" value="edit">
                                        <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">

                                        <div class="mb-3">
                                            <label class="form-label">Nama Lengkap</label>
                                            <input type="text" name="nama_lengkap" class="form-control form-control-sm" value="<?= e($u['nama_lengkap']) ?>" required>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Peran Akun</label>
                                            <select name="role" class="form-select form-select-sm" <?= $is_self ? 'disabled' : '' ?>>
                                                <option value="user" <?= !$is_role_admin ? 'selected' : '' ?>>User Reguler (Simpan Riwayat Analisis)</option>
                                                <option value="admin" <?= $is_role_admin ? 'selected' : '' ?>>Admin (Kelola Data, Bobot &amp; Akun)</option>
                                            </select>
                                            <?php if ($is_self): ?>
                                                <input type="hidden" name="role" value="admin">
                                                <div class="form-text" style="font-size: 0.75rem;">Peran akun yang sedang aktif dipakai tidak dapat diubah.</div>
                                            <?php endif; ?>
                                        </div>

                                        <div class="mb-2">
                                            <label class="form-label">Kata Sandi Baru <span class="fw-normal" style="color: var(--text-muted);">(opsional)</span></label>
                                            <div class="position-relative">
                                                <input type="password" name="password_baru" id="editPass<?= (int)$u['id'] ?>"
                                                       class="form-control form-control-sm pe-5" minlength="4"
                                                       placeholder="Kosongkan jika tidak ingin mengganti sandi">
                                                <button type="button" class="btn border-0 position-absolute top-50 end-0 translate-middle-y me-1 px-2"
                                                        style="color: var(--text-muted);"
                                                        onclick="togglePassField('editPass<?= (int)$u['id'] ?>', 'eyeEdit<?= (int)$u['id'] ?>')">
                                                    <i class="bi bi-eye" id="eyeEdit<?= (int)$u['id'] ?>"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-outline-editorial btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-terracotta btn-sm">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Akun Baru (Admin / User) -->
<div class="modal fade" id="modalTambahAkun" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content rounded-4 border-0">
            <div class="modal-header border-0">
                <h6 class="modal-title fw-bold">Tambah Akun Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pt-0">
                <input type="hidden" name="aksi" value="tambah">

                <div class="mb-3">
                    <label class="form-label">Peran Akun</label>
                    <select name="role" class="form-select form-select-sm" required>
                        <option value="user" selected>User Reguler (Simpan Riwayat Analisis)</option>
                        <option value="admin">Admin (Akses Penuh Data Survei, Bobot &amp; Akun)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control form-control-sm" placeholder="Contoh: Erlangga" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control form-control-sm" placeholder="Huruf/angka tanpa spasi" required>
                </div>

                <div class="mb-2">
                    <label class="form-label">Kata Sandi</label>
                    <div class="position-relative">
                        <input type="password" name="password" id="tambahPass" class="form-control form-control-sm pe-5" minlength="4" placeholder="Minimal 4 karakter" required>
                        <button type="button" class="btn border-0 position-absolute top-50 end-0 translate-middle-y me-1 px-2"
                                style="color: var(--text-muted);"
                                onclick="togglePassField('tambahPass', 'eyeTambah')">
                            <i class="bi bi-eye" id="eyeTambah"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-editorial btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-terracotta btn-sm">Buat Akun</button>
            </div>
        </form>
    </div>
</div>

<script>
function togglePassField(inputId, iconId) {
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