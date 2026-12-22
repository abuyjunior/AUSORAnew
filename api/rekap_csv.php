<?php
/* AUSORA — rekap_csv.php
 * GET ?from=YYYY-MM-DD&to=YYYY-MM-DD&unit=Nama Unit  ->  unduh file CSV rekap peminjaman (Kepala Unit). */
require __DIR__ . '/rekap_lib.php';

rekap_guard();
[$from, $to, $unit] = rekap_params();
$rows = rekap_rows($from, $to, $unit);
$aula = rekap_aula();

$nama = 'rekap-peminjaman-' . ($from ?: 'awal') . '_' . ($to ?: 'akhir') . '.csv';
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $nama . '"');
echo "\xEF\xBB\xBF";                       // BOM agar Excel membaca UTF-8 dengan benar

$out = fopen('php://output', 'w');
fputcsv($out, ['Kode', 'Pemohon', 'Unit', 'Tanggal', 'Jam', 'Ruangan', 'Peserta', 'Kegiatan',
               'Status', 'Diputuskan oleh', 'Waktu keputusan (WIB)', 'Alasan penolakan']);
foreach ($rows as $r) {
    fputcsv($out, [
        b_code($r['id_permohonan']),
        $r['nama_pemohon'],
        $r['nama_unit'],
        $r['tanggal_peminjaman'],
        substr($r['jam_mulai'], 0, 5) . ' - ' . substr($r['jam_selesai'], 0, 5),
        $aula[$r['id_aula']] ?? '-',
        $r['jumlah_peserta'],
        $r['nama_kegiatan'],
        $r['status'],
        $r['nama_kepala'] ?? '',
        $r['waktu_keputusan'] ? date('d/m/Y H:i', strtotime($r['waktu_keputusan'])) . ' WIB' : '',
        $r['alasan_penolakan'] ?? '',
    ]);
}
fclose($out);