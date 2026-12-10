<?php
require_once __DIR__ . '/config/koneksi.php';
require_role(['admin']);

$kriteria = $pdo->query("SELECT id, kode FROM kriteria WHERE aktif = 1 ORDER BY id ASC")->fetchAll();
$rows = $pdo->query("
    SELECT l.*, h.peringkat, h.vektor_s, h.vektor_v, h.label_wp
    FROM lokasi l
    JOIN hasil_wp h ON l.id = h.lokasi_id
    ORDER BY h.peringkat ASC
")->fetchAll();

$nilai_rows = $pdo->query("SELECT lokasi_id, kriteria_id, nilai FROM penilaian_lokasi")->fetchAll();
$nilai_map = [];
foreach ($nilai_rows as $nr) {
    $nilai_map[$nr['lokasi_id']][$nr['kriteria_id']] = $nr['nilai'];
}

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="Hasil_SPK_Lokasi_Kuliner_Sekitar_Kampus.csv"');

$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM agar rapi di Excel & LibreOffice Calc

$header = ['Peringkat', 'Kode', 'Nama Lokasi', 'Area', 'Sumber Data', 'Penginput'];
foreach ($kriteria as $k) {
    $header[] = $k['kode'];
}
$header = array_merge($header, ['Vektor_S', 'Vektor_V', 'Status_WP', 'Vonis_Narasumber']);
fputcsv($out, $header);

foreach ($rows as $r) {
    $line = [
        $r['peringkat'],
        $r['kode'],
        $r['nama_lokasi'],
        $r['area'],
        $r['sumber_data'],
        $r['penginput'],
    ];
    foreach ($kriteria as $k) {
        $line[] = $nilai_map[$r['id']][$k['id']] ?? '';
    }
    $line[] = number_format((float)$r['vektor_s'], 6, '.', '');
    $line[] = number_format((float)$r['vektor_v'], 6, '.', '');
    $line[] = $r['label_wp'];
    $line[] = $r['vonis_narasumber'] ?? '';
    fputcsv($out, $line);
}

fclose($out);
exit;