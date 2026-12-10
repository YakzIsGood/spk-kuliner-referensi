<?php
$footer_page = basename($_SERVER['PHP_SELF']);
$show_atribut_guide = in_array($footer_page, ['index.php', 'dashboard.php', 'lokasi.php', 'kriteria.php', 'riwayat.php'], true);
$guide_max_width = ($footer_page === 'index.php') ? 'max-width: 680px;' : '';
?>
</main>

<?php if ($show_atribut_guide): ?>
<section class="container pb-4">
    <div class="mx-auto card-editorial p-3 p-md-4 text-start" style="<?= $guide_max_width ?>">
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="d-inline-flex align-items-center justify-content-center rounded-2"
                  style="width: 28px; height: 28px; background-color: var(--bg-soft); color: var(--accent);">
                <i class="bi bi-compass"></i>
            </span>
            <div>
                <h6 class="fw-bold mb-0" style="font-size: 0.94rem; color: var(--text-main);">
                    Panduan Sifat Kriteria Penilaian
                </h6>
                <div style="font-size: 0.8rem; color: var(--text-muted);">
                    Dasar pembobotan dalam menentukan kelayakan lokasi usaha
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="p-3 rounded-3 h-100" style="background-color: #F7FAF8; border: 1px solid #DCE8DF;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge rounded-pill" style="background-color: var(--sage-soft); color: var(--sage); font-size: 0.76rem;">
                            <i class="bi bi-arrow-up-right me-1"></i>Benefit
                        </span>
                        <span class="fw-semibold" style="font-size: 0.86rem; color: var(--text-main);">
                            Makin tinggi makin baik
                        </span>
                    </div>
                    <p class="mb-0" style="font-size: 0.84rem; color: #4A433E; line-height: 1.55;">
                        Faktor yang meningkatkan potensi pembeli dan kenyamanan pelanggan, meliputi <strong>tingkat keramaian</strong>, <strong>ketersediaan area parkir</strong>, serta <strong>lebar muka lapak</strong>.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 rounded-3 h-100" style="background-color: #FDF8F6; border: 1px solid #EEDBD3;">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge rounded-pill" style="background-color: #FDF1EC; color: var(--accent); font-size: 0.76rem;">
                            <i class="bi bi-arrow-down-right me-1"></i>Cost
                        </span>
                        <span class="fw-semibold" style="font-size: 0.86rem; color: var(--text-main);">
                            Makin rendah makin baik
                        </span>
                    </div>
                    <p class="mb-0" style="font-size: 0.84rem; color: #4A433E; line-height: 1.55;">
                        Faktor hambatan atau biaya akses yang idealnya seminimal mungkin, meliputi <strong>kepadatan pesaing sekitar</strong> dan <strong>jarak menuju gerbang kampus</strong>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<footer class="py-3 text-center" style="border-top: 1px solid var(--border-subtle); font-size: 0.82rem; color: var(--text-muted);">
    <div class="container">
        Alat Seleksi Lokasi Usaha Kuliner Sekitar Kawasan Kampus &bull; Weighted Product &amp; Machine Learning
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>