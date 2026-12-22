<?php
/* AUSORA — laporan_bulanan.php
 * GET ?tahun=YYYY  ->  laporan statistik peminjaman aula per bulan, per aula, dan per unit (Kepala Unit).
 * Memakai fungsi bersama di rekap_lib.php. */
require __DIR__ . '/rekap_lib.php';
header('Content-Type: text/html; charset=utf-8');

rekap_guard();
$tahun = (int) ($_GET['tahun'] ?? date('Y'));
if ($tahun < 2000 || $tahun > 2100) $tahun = (int) date('Y');

$rows = rekap_rows("$tahun-01-01", "$tahun-12-31", '');
$aula = rekap_aula();
$bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
          'Agustus', 'September', 'Oktober', 'November', 'Desember'];

/* Kumpulkan angka: per bulan (semua status), per aula (hanya yang disetujui), per unit */
$perBulan = array_fill(1, 12, ['total' => 0, 'Disetujui' => 0, 'Ditolak' => 0, 'Dibatalkan' => 0, 'Diproses' => 0]);
$perAula = [];
$perUnit = [];
foreach ($rows as $r) {
    $m = (int) substr($r['tanggal_peminjaman'], 5, 2);
    $s = in_array($r['status'], ['Disetujui', 'Ditolak', 'Dibatalkan'], true) ? $r['status'] : 'Diproses';
    $perBulan[$m]['total']++;
    $perBulan[$m][$s]++;
    if ($r['status'] === 'Disetujui') {
        $nm = $aula[$r['id_aula']] ?? '-';
        $menit = to_min(substr($r['jam_selesai'], 0, 5)) - to_min(substr($r['jam_mulai'], 0, 5));
        $perAula[$nm]['kegiatan'] = ($perAula[$nm]['kegiatan'] ?? 0) + 1;
        $perAula[$nm]['menit'] = ($perAula[$nm]['menit'] ?? 0) + $menit;
    }
    $un = $r['nama_unit'] ?? '-';
    $perUnit[$un] = ($perUnit[$un] ?? 0) + 1;
}
arsort($perUnit);
$maks = max(1, max(array_column($perBulan, 'total')));
$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$jamFmt = function ($menit) { return floor($menit / 60) . ' jam' . ($menit % 60 ? ' ' . ($menit % 60) . ' mnt' : ''); };
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laporan Bulanan <?= $tahun ?></title>
  <style>
    body { font-family: Arial, sans-serif; font-size: 13px; color: #111; margin: 0; background: #eee; }
    .kertas { max-width: 900px; margin: 20px auto; background: #fff; padding: 32px 40px; box-shadow: 0 2px 12px #0003; }
    h1 { margin: 0; font-size: 20px; }
    .sub { margin: 4px 0 6px; color: #444; }
    .nav a { color: #16254a; text-decoration: none; margin-right: 12px; }
    h2 { font-size: 15px; margin: 22px 0 8px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #999; padding: 5px 8px; text-align: left; }
    th { background: #e8edf5; }
    td.n { text-align: right; width: 70px; }
    .bar { background: #e5e9f0; height: 12px; border-radius: 6px; overflow: hidden; }
    .bar span { display: block; height: 100%; background: #3d6c9e; }
    .aksi { text-align: center; margin: 16px; }
    .aksi button { padding: 8px 20px; font-size: 14px; cursor: pointer; }
    @media print { body { background: #fff; } .kertas { box-shadow: none; margin: 0; padding: 0; max-width: none; } .aksi, .nav { display: none; } }
  </style>
</head>
<body>
  <div class="aksi"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
  <div class="kertas">
    <h1>Laporan Bulanan Peminjaman Aula <?= $tahun ?></h1>
    <p class="sub">AUSORA &middot; <?= count($rows) ?> permohonan yang sudah diteruskan TU &middot; Dicetak <?= $h(date('d/m/Y H:i')) ?> WIB</p>
    <p class="nav"><a href="?tahun=<?= $tahun - 1 ?>">&laquo; <?= $tahun - 1 ?></a> <a href="?tahun=<?= $tahun + 1 ?>"><?= $tahun + 1 ?> &raquo;</a></p>

    <h2>Per bulan</h2>
    <table>
      <tr><th>Bulan</th><th>Grafik</th><th>Total</th><th>Disetujui</th><th>Ditolak</th><th>Dibatalkan</th><th>Diproses</th></tr>
      <?php foreach ($perBulan as $m => $p): ?>
      <tr>
        <td><?= $bulan[$m - 1] ?></td>
        <td><div class="bar"><span style="width:<?= round(100 * $p['total'] / $maks) ?>%"></span></div></td>
        <td class="n"><?= $p['total'] ?></td><td class="n"><?= $p['Disetujui'] ?></td><td class="n"><?= $p['Ditolak'] ?></td>
        <td class="n"><?= $p['Dibatalkan'] ?></td><td class="n"><?= $p['Diproses'] ?></td>
      </tr>
      <?php endforeach; ?>
    </table>

    <h2>Pemakaian per aula (kegiatan disetujui)</h2>
    <table>
      <tr><th>Aula</th><th>Jumlah kegiatan</th><th>Total jam pemakaian</th></tr>
      <?php if (!$perAula): ?><tr><td colspan="3">Belum ada kegiatan disetujui pada tahun ini.</td></tr><?php endif; ?>
      <?php foreach ($perAula as $nm => $a): ?>
      <tr><td><?= $h($nm) ?></td><td class="n"><?= $a['kegiatan'] ?></td><td><?= $h($jamFmt($a['menit'])) ?></td></tr>
      <?php endforeach; ?>
    </table>

    <h2>Permohonan per unit</h2>
    <table>
      <tr><th>Unit</th><th>Jumlah permohonan</th></tr>
      <?php if (!$perUnit): ?><tr><td colspan="2">Belum ada data.</td></tr><?php endif; ?>
      <?php foreach ($perUnit as $un => $n): ?>
      <tr><td><?= $h($un) ?></td><td class="n"><?= $n ?></td></tr>
      <?php endforeach; ?>
    </table>
  </div>
</body>
</html>