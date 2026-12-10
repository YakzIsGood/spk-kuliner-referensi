<?php
function hitung_semua_wp(PDO $pdo): array {
    $kriteria = $pdo->query("SELECT id, kode, nama_kriteria, jenis, bobot FROM kriteria WHERE aktif = 1 ORDER BY id ASC")->fetchAll();
    if (empty($kriteria)) {
        return ['jumlah_kriteria' => 0, 'jumlah_lokasi' => 0];
    }

    $total_bobot = 0.0;
    foreach ($kriteria as $k) {
        $total_bobot += (float)$k['bobot'];
    }
    if ($total_bobot <= 0) {
        return ['jumlah_kriteria' => count($kriteria), 'jumlah_lokasi' => 0];
    }

    $pangkat = [];
    $sum_w_benefit = 0.0;
    $sum_w_cost = 0.0;

    foreach ($kriteria as $k) {
        $w_norm = (float)$k['bobot'] / $total_bobot;
        if ($k['jenis'] === 'Benefit') {
            $pangkat[$k['id']] = $w_norm;
            $sum_w_benefit += $w_norm;
        } else {
            $pangkat[$k['id']] = -$w_norm;
            $sum_w_cost += $w_norm;
        }
    }

    $s_max = pow(3.0, $sum_w_benefit);
    $s_min = pow(3.0, -$sum_w_cost);
    $rentang_s = $s_max - $s_min;
    $batas_bawah = $s_min + 0.333 * $rentang_s;
    $batas_atas  = $s_min + 0.650 * $rentang_s;

    $lokasi = $pdo->query("SELECT id FROM lokasi ORDER BY id ASC")->fetchAll();
    if (empty($lokasi)) {
        $pdo->exec("DELETE FROM hasil_wp");
        return ['jumlah_kriteria' => count($kriteria), 'jumlah_lokasi' => 0];
    }

    $nilai_rows = $pdo->query("SELECT lokasi_id, kriteria_id, nilai FROM penilaian_lokasi")->fetchAll();
    $nilai_map = [];
    foreach ($nilai_rows as $r) {
        $nilai_map[$r['lokasi_id']][$r['kriteria_id']] = (float)$r['nilai'];
    }

    $hasil = [];
    $total_s = 0.0;
    foreach ($lokasi as $lok) {
        $lid = (int)$lok['id'];
        $s_val = 1.0;
        foreach ($kriteria as $k) {
            $kid = (int)$k['id'];
            $x = $nilai_map[$lid][$kid] ?? 2.0;
            $s_val *= pow($x, $pangkat[$kid]);
        }
        $total_s += $s_val;
        $hasil[] = [
            'lokasi_id' => $lid,
            'vektor_s'  => $s_val,
        ];
    }

    foreach ($hasil as &$item) {
        $item['vektor_v'] = ($total_s > 0) ? ($item['vektor_s'] / $total_s) : 0.0;
        if ($item['vektor_s'] >= $batas_atas) {
            $item['label_wp'] = 'Layak';
        } elseif ($item['vektor_s'] >= $batas_bawah) {
            $item['label_wp'] = 'Pertimbangkan';
        } else {
            $item['label_wp'] = 'Hindari';
        }
    }
    unset($item);

    usort($hasil, function ($a, $b) {
        if (abs($b['vektor_v'] - $a['vektor_v']) < 1e-12) {
            return $a['lokasi_id'] <=> $b['lokasi_id'];
        }
        return $b['vektor_v'] <=> $a['vektor_v'];
    });

    $pdo->beginTransaction();
    try {
        $pdo->exec("DELETE FROM hasil_wp");
        $stmt = $pdo->prepare("
            INSERT INTO hasil_wp (lokasi_id, vektor_s, vektor_v, peringkat, label_wp)
            VALUES (:lokasi_id, :vektor_s, :vektor_v, :peringkat, :label_wp)
        ");
        foreach ($hasil as $idx => $item) {
            $stmt->execute([
                ':lokasi_id' => $item['lokasi_id'],
                ':vektor_s'  => $item['vektor_s'],
                ':vektor_v'  => $item['vektor_v'],
                ':peringkat' => $idx + 1,
                ':label_wp'  => $item['label_wp'],
            ]);
        }
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }

    return [
        'jumlah_kriteria' => count($kriteria),
        'jumlah_lokasi'   => count($lokasi),
        'batas_bawah'     => round($batas_bawah, 4),
        'batas_atas'      => round($batas_atas, 4),
    ];
}