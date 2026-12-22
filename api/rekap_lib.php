<?php
/* AUSORA — rekap_lib.php
 * Pembantu rekap peminjaman, dipakai bersama oleh rekap_csv.php dan rekap_cetak.php.
 * File ini hanya berisi fungsi (tidak menampilkan apa pun bila dibuka langsung). */
require_once __DIR__ . '/bootstrap.php';

/* Hanya Kepala Unit yang boleh membuka rekap */
function rekap_guard(): array
{
    $u = need_login();
    if ($u['peran'] !== 'Kepala_Unit')
        fail('Hanya Kepala Unit yang dapat membuka rekap.', 403);
    return $u;
}

/* Filter dari alamat (?from=&to=&unit=). Tanggal yang tidak valid diabaikan. */
function rekap_params(): array
{
    $from = valid_date($_GET['from'] ?? '') ? $_GET['from'] : '';
    $to   = valid_date($_GET['to'] ?? '') ? $_GET['to'] : '';
    $unit = str($_GET['unit'] ?? '', 100);
    return [$from, $to, $unit];
}

/* Permohonan yang sudah diteruskan TU, sesuai filter, urut tanggal */
function rekap_rows(string $from, string $to, string $unit): array
{
    $where = ['p.waktu_diteruskan IS NOT NULL'];
    $args  = [];
    if ($from !== '') { $where[] = 'p.tanggal_peminjaman >= ?'; $args[] = $from; }
    if ($to !== '')   { $where[] = 'p.tanggal_peminjaman <= ?'; $args[] = $to; }
    if ($unit !== '') { $where[] = 'un.nama_unit = ?';           $args[] = $unit; }
    return q(BOOKING_SELECT . ' WHERE ' . implode(' AND ', $where) . ' ORDER BY p.tanggal_peminjaman', $args)->fetchAll();
}

/* [id_aula => nama_aula] */
function rekap_aula(): array
{
    return array_column(q('SELECT id_aula, nama_aula FROM aula')->fetchAll(), 'nama_aula', 'id_aula');
}