<?php
/* AUSORA — tanda_terima.php
 * GET ?id=<nomor permohonan>  ->  tanda terima pengajuan peminjaman aula (bukti bahwa permohonan sudah masuk).
 * Dibuka oleh pemiliknya atau admin; berlaku untuk semua status. */
require __DIR__ . '/bootstrap.php';
header('Content-Type: text/html; charset=utf-8');

function tolak(string $pesan, int $kode)
{
    http_response_code($kode);
    echo '<p style="font-family:sans-serif;padding:24px">' . htmlspecialchars($pesan) . '</p>';
    exit;
}

$u = me();
if (!$u) tolak('Silakan login terlebih dahulu.', 401);

$b = get_booking((int) ($_GET['id'] ?? 0));
if (!$b) tolak('Permohonan tidak ditemukan.', 404);
if (!is_admin($u) && (int) $b['id_pemohon'] !== (int) $u['id_pengguna'])
    tolak('Anda tidak berhak membuka tanda terima ini.', 403);

$aula = one('SELECT nama_aula FROM aula WHERE id_aula = ?', [(int) $b['id_aula']]);

$h = function ($s) { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$hari  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli',
          'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$tanggal = function ($d) use ($hari, $bulan) {
    $t = strtotime($d);
    return $hari[date('w', $t)] . ', ' . date('j', $t) . ' ' . $bulan[date('n', $t) - 1] . ' ' . date('Y', $t);
};
$jam = function ($s) { return str_replace(':', '.', substr($s, 0, 5)); };
$kode = b_code($b['id_permohonan']);
$dikirim = date('d/m/Y H:i', strtotime($b['dibuat_pada'])) . ' WIB';

/* Keterangan di bagian bawah menyesuaikan status; yang batal/ditolak diberi cap agar tidak disalahgunakan */
$waktuBatal = $b['waktu_dibatalkan'] ? date('d/m/Y H:i', strtotime($b['waktu_dibatalkan'])) . ' WIB' : '';
$pesan = [
    'Menunggu'   => 'Permohonan telah diterima sistem dan menunggu diperiksa oleh TU.',
    'Diteruskan' => 'Permohonan sudah diperiksa TU dan menunggu keputusan Kepala Unit.',
    'Disetujui'  => 'Permohonan disetujui. Surat persetujuan dapat dicetak dari menu Riwayat Saya.',
    'Ditolak'    => 'Permohonan ditolak. Alasan: ' . ($b['alasan_penolakan'] ?: '-'),
    'Dibatalkan' => 'Permohonan dibatalkan' . ($waktuBatal ? ' pada ' . $waktuBatal : '') . '. Jadwal sudah tersedia kembali dan dokumen ini tidak berlaku sebagai bukti peminjaman.',
];
$keterangan = $pesan[$b['status']] ?? '';
$cap = in_array($b['status'], ['Ditolak', 'Dibatalkan'], true) ? strtoupper($b['status']) : '';

?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tanda Terima <?= $h($kode) ?></title>
  <style>
    body { font-family: Arial, sans-serif; font-size: 14px; color: #111; margin: 0; background: #eee; }
    .kertas { position: relative; overflow: hidden; max-width: 640px; margin: 24px auto; background: #fff; padding: 36px 44px; box-shadow: 0 2px 12px #0003; }
    .kop { border-bottom: 3px solid #16254a; padding-bottom: 10px; margin-bottom: 20px; }
    .kop h1 { margin: 0; font-size: 22px; letter-spacing: 2px; color: #16254a; }
    .kop p { margin: 2px 0 0; color: #444; }
    h2 { font-size: 16px; margin: 0 0 4px; }
    .kode { font-size: 22px; font-weight: bold; letter-spacing: 1px; margin: 4px 0 16px; }
    table { width: 100%; border-collapse: collapse; }
    td { padding: 6px 0; border-bottom: 1px solid #ddd; vertical-align: top; }
    td:first-child { width: 160px; color: #555; }
    .status { display: inline-block; padding: 2px 10px; border: 1px solid #16254a; border-radius: 12px; font-weight: bold; }
    .catatan { margin-top: 18px; padding: 10px 12px; background: #f3f6fb; border-left: 4px solid #16254a; font-size: 13px; }
    .ada-cap::after { content: attr(data-cap); position: absolute; top: 42%; left: 50%; transform: translate(-50%, -50%) rotate(-25deg);
      font-size: 56px; font-weight: bold; letter-spacing: 4px; padding: 4px 24px; color: rgba(180, 0, 0, .2);
      border: 6px solid rgba(180, 0, 0, .2); pointer-events: none; }
    .aksi { text-align: center; margin: 16px; }
    .aksi button { padding: 8px 20px; font-size: 14px; cursor: pointer; }
    @media print { body { background: #fff; } .kertas { box-shadow: none; margin: 0; } .aksi { display: none; } }
  </style>
</head>
<body>
  <div class="aksi"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
    <div class="kertas<?= $cap ? ' ada-cap' : '' ?>" data-cap="<?= $h($cap) ?>">
    <div class="kop">
      <h1>AUSORA</h1>
      <p>Sistem Peminjaman Aula Sekolah</p>
    </div>
    <h2>Tanda Terima Pengajuan Peminjaman</h2>
    <div class="kode"><?= $h($kode) ?></div>
    <table>
      <tr><td>Diajukan pada</td><td><?= $h($dikirim) ?></td></tr>
      <tr><td>Pemohon</td><td><?= $h($b['nama_pemohon']) ?> (<?= $h($b['nama_unit'] ?? '-') ?>)</td></tr>
      <tr><td>Kegiatan</td><td><?= $h($b['nama_kegiatan']) ?></td></tr>
      <tr><td>Ruangan</td><td><?= $h($aula['nama_aula'] ?? '-') ?></td></tr>
      <tr><td>Tanggal</td><td><?= $h($tanggal($b['tanggal_peminjaman'])) ?></td></tr>
      <tr><td>Waktu</td><td><?= $h($jam($b['jam_mulai']) . ' - ' . $jam($b['jam_selesai'])) ?> WIB</td></tr>
      <tr><td>Jumlah peserta</td><td><?= (int) $b['jumlah_peserta'] ?> orang</td></tr>
      <tr><td>Dokumen pendukung</td><td><?= $h($b['nama_dokumen'] ?: 'Tidak ada') ?></td></tr>
      <tr><td>Status saat dicetak</td><td><span class="status"><?= $h($b['status']) ?></span></td></tr>
    </table>
    <div class="catatan">
      <?= $h($keterangan) ?><br>
      Dokumen ini adalah bukti pengajuan. Peminjaman baru sah setelah berstatus <strong>Disetujui</strong>.
    </div>
  </div>
</body>
</html>