<?php
/* AUSORA — rekap_cetak.php
 * GET ?from=&to=&unit=  ->  halaman rekap peminjaman siap cetak (Kepala Unit). */
require __DIR__ . '/rekap_lib.php';
header('Content-Type: text/html; charset=utf-8');

rekap_guard();
[$from, $to, $unit] = rekap_params();
$rows = rekap_rows($from, $to, $unit);
$aula = rekap_aula();

$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$tgl = function ($d) use ($bulan) {
    $t = strtotime($d);
    return date('j', $t) . ' ' . $bulan[date('n', $t) - 1] . ' ' . date('Y', $t);
};
$periode = ($from ? $tgl($from) : 'awal') . ' s.d. ' . ($to ? $tgl($to) : 'akhir');

/* Hitung ringkasan per status, seluruhnya dan per unit */
$statusList = ['Disetujui', 'Ditolak', 'Dibatalkan'];
$hitung = function (array $data) use ($statusList) {
    $c = ['total' => count($data), 'Diproses' => 0];
    foreach ($statusList as $s) $c[$s] = 0;
    foreach ($data as $r) {
        if (isset($c[$r['status']])) $c[$r['status']]++;
        else $c['Diproses']++;               // Menunggu / Diteruskan
    }
    return $c;
};
$semua = $hitung($rows);
$perUnit = [];
foreach ($unit !== '' ? [$unit] : unit_names() as $un) {
    $perUnit[$un] = $hitung(array_filter($rows, function ($r) use ($un) { return $r['nama_unit'] === $un; }));
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rekap Peminjaman Aula</title>
  <style>
    body { font-family: Arial, sans-serif; font-size: 13px; color: #111; margin: 0; background: #eee; }
    .kertas { max-width: 1000px; margin: 20px auto; background: #fff; padding: 32px 40px; box-shadow: 0 2px 12px #0003; }
    h1 { margin: 0; font-size: 20px; }
    .sub { margin: 4px 0 18px; color: #444; }
    h2 { font-size: 15px; margin: 22px 0 8px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #999; padding: 5px 8px; text-align: left; vertical-align: top; }
    th { background: #e8edf5; }
    tr.total td { font-weight: bold; background: #f3f3f3; }
    .aksi { text-align: center; margin: 16px; }
    .aksi button { padding: 8px 20px; font-size: 14px; cursor: pointer; }
    @media print { body { background: #fff; } .kertas { box-shadow: none; margin: 0; padding: 0; max-width: none; } .aksi { display: none; } }
  </style>
</head>
<body>
  <div class="aksi"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
  <div class="kertas">
    <h1>Rekap Peminjaman Aula — AUSORA</h1>
    <p class="sub">Periode: <?= $h($periode) ?> &middot; Unit: <?= $h($unit !== '' ? $unit : 'Semua unit') ?> &middot; Dicetak: <?= $h(date('d/m/Y H:i')) ?> WIB</p>

    <h2>Ringkasan per unit</h2>
    <table>
      <tr><th>Unit</th><th>Total</th><th>Disetujui</th><th>Ditolak</th><th>Dibatalkan</th><th>Diproses</th></tr>
      <?php foreach ($perUnit as $un => $c): ?>
      <tr><td><?= $h($un) ?></td><td><?= $c['total'] ?></td><td><?= $c['Disetujui'] ?></td><td><?= $c['Ditolak'] ?></td><td><?= $c['Dibatalkan'] ?></td><td><?= $c['Diproses'] ?></td></tr>
      <?php endforeach; ?>
      <tr class="total"><td>Seluruh unit</td><td><?= $semua['total'] ?></td><td><?= $semua['Disetujui'] ?></td><td><?= $semua['Ditolak'] ?></td><td><?= $semua['Dibatalkan'] ?></td><td><?= $semua['Diproses'] ?></td></tr>
    </table>

    <h2>Daftar permohonan</h2>
    <table>
      <tr><th>Kode</th><th>Pemohon</th><th>Unit</th><th>Tanggal</th><th>Ruangan</th><th>Status</th></tr>
      <?php if (!$rows): ?>
      <tr><td colspan="6">Tidak ada data pada periode ini.</td></tr>
      <?php endif; ?>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= $h(b_code($r['id_permohonan'])) ?></td>
        <td><?= $h($r['nama_pemohon']) ?><br><small><?= $h($r['nama_kegiatan']) ?></small></td>
        <td><?= $h($r['nama_unit'] ?? '-') ?></td>
        <td><?= $h($tgl($r['tanggal_peminjaman'])) ?><br><small><?= $h(str_replace(':', '.', substr($r['jam_mulai'], 0, 5)) . ' - ' . str_replace(':', '.', substr($r['jam_selesai'], 0, 5))) ?></small></td>
        <td><?= $h($aula[$r['id_aula']] ?? '-') ?></td>
        <td><?= $h($r['status']) ?></td>
      </tr>
      <?php endforeach; ?>
    </table>
  </div>
</body>
</html>