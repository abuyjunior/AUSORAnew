<?php
/* AUSORA — jadwal_cetak.php
 * GET ?date=YYYY-MM-DD  ->  lembar jadwal penggunaan aula pada satu hari, dikelompokkan per aula
 * (untuk petugas yang menyiapkan aula). Hanya admin (TU / Kepala Unit); hanya permohonan Disetujui. */
require __DIR__ . '/bootstrap.php';
header('Content-Type: text/html; charset=utf-8');

$u = me();
if (!$u || !is_admin($u)) {
    http_response_code($u ? 403 : 401);
    echo '<p style="font-family:sans-serif;padding:24px">Halaman ini hanya untuk admin yang sudah login.</p>';
    exit;
}

$tgl = valid_date($_GET['date'] ?? '') ? $_GET['date'] : date('Y-m-d');

/* Permohonan disetujui pada tanggal itu, dikelompokkan per aula (urut jam mulai) */
$perAula = [];
foreach (q(BOOKING_SELECT . " WHERE p.status = 'Disetujui' AND p.tanggal_peminjaman = ? ORDER BY p.jam_mulai", [$tgl])->fetchAll() as $r) {
    $perAula[(int) $r['id_aula']][] = $r;
}
$daftarAula = q('SELECT id_aula, nama_aula FROM aula ORDER BY nama_aula')->fetchAll();

$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
          'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$t = strtotime($tgl);
$judulTgl = $hari[date('w', $t)] . ', ' . date('j', $t) . ' ' . $bulan[date('n', $t) - 1] . ' ' . date('Y', $t);
$jam = function ($s) { return str_replace(':', '.', substr($s, 0, 5)); };
$total = array_sum(array_map('count', $perAula));
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Jadwal Aula <?= $h($tgl) ?></title>
  <style>
    body { font-family: Arial, sans-serif; font-size: 14px; color: #111; margin: 0; background: #eee; }
    .kertas { max-width: 800px; margin: 20px auto; background: #fff; padding: 32px 40px; box-shadow: 0 2px 12px #0003; }
    h1 { margin: 0; font-size: 20px; }
    .sub { margin: 4px 0 18px; color: #444; }
    h2 { font-size: 16px; margin: 20px 0 8px; padding-bottom: 4px; border-bottom: 2px solid #16254a; }
    .acara { display: flex; gap: 16px; padding: 8px 0; border-bottom: 1px dashed #bbb; }
    .jam { width: 120px; font-weight: bold; flex-shrink: 0; }
    .acara small { display: block; color: #444; margin-top: 2px; }
    .kosong { color: #777; font-style: italic; padding: 4px 0; }
    .aksi { text-align: center; margin: 16px; }
    .aksi button { padding: 8px 20px; font-size: 14px; cursor: pointer; }
    @media print { body { background: #fff; } .kertas { box-shadow: none; margin: 0; padding: 0; max-width: none; } .aksi { display: none; } }
  </style>
</head>
<body>
  <div class="aksi"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
  <div class="kertas">
    <h1>Jadwal Penggunaan Aula</h1>
    <p class="sub"><?= $h($judulTgl) ?> &middot; <?= $total ?> kegiatan disetujui</p>

    <?php foreach ($daftarAula as $a): ?>
      <h2><?= $h($a['nama_aula']) ?></h2>
      <?php if (empty($perAula[(int) $a['id_aula']])): ?>
        <div class="kosong">Tidak ada kegiatan</div>
      <?php else: foreach ($perAula[(int) $a['id_aula']] as $r): ?>
        <div class="acara">
          <div class="jam"><?= $h($jam($r['jam_mulai']) . ' - ' . $jam($r['jam_selesai'])) ?></div>
          <div>
            <strong><?= $h($r['nama_kegiatan']) ?></strong> &mdash; <?= $h($r['nama_pemohon']) ?> (<?= $h($r['nama_unit'] ?? '-') ?>)
            <small><?= (int) $r['jumlah_peserta'] ?> peserta
              <?php if ($r['jumlah_kursi_disiapkan'] !== null): ?> &middot; siapkan <?= (int) $r['jumlah_kursi_disiapkan'] ?> kursi<?php endif; ?></small>
            <?php if (!empty($r['catatan'])): ?><small>Catatan TU: <?= $h($r['catatan']) ?></small><?php endif; ?>
          </div>
        </div>
      <?php endforeach; endif; ?>
    <?php endforeach; ?>
  </div>
</body>
</html>