<?php
/* AUSORA — surat.php
 * GET ?id=<nomor permohonan>  ->  halaman surat persetujuan peminjaman aula (siap cetak).
 * Hanya untuk permohonan berstatus Disetujui; dibuka oleh pemiliknya atau admin. */
require __DIR__ . '/bootstrap.php';
header('Content-Type: text/html; charset=utf-8');

/* Tampilkan pesan sederhana (bukan JSON) bila surat tidak bisa dibuka */
function tolak(string $pesan, int $kode)
{
    http_response_code($kode);
    echo '<p style="font-family:sans-serif;padding:24px">' . htmlspecialchars($pesan) . '</p>';
    exit;
}

$u = me();
if (!$u)
    tolak('Silakan login terlebih dahulu.', 401);

$b = get_booking((int) ($_GET['id'] ?? 0));
if (!$b)
    tolak('Permohonan tidak ditemukan.', 404);

/* Pemohon hanya boleh membuka suratnya sendiri; admin boleh semua */
if (!is_admin($u) && (int) $b['id_pemohon'] !== (int) $u['id_pengguna'])
    tolak('Anda tidak berhak membuka surat ini.', 403);
if ($b['status'] !== 'Disetujui')
    tolak('Surat hanya tersedia untuk permohonan yang sudah disetujui.', 409);

$aula = one('SELECT nama_aula FROM aula WHERE id_aula = ?', [(int) $b['id_aula']]);

/* Pembantu format */
$h = function ($s) {
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); };
$hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
$bulan = [
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember'
];
$tanggal = function ($d) use ($bulan) {
    $t = strtotime($d);
    return date('j', $t) . ' ' . $bulan[date('n', $t) - 1] . ' ' . date('Y', $t);
};
$tglPinjam = $hari[date('w', strtotime($b['tanggal_peminjaman']))] . ', ' . $tanggal($b['tanggal_peminjaman']);
$jam = str_replace(':', '.', substr($b['jam_mulai'], 0, 5)) . ' - ' . str_replace(':', '.', substr($b['jam_selesai'], 0, 5)) . ' WIB';
$kode = b_code($b['id_permohonan']);
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Surat Persetujuan
        <?= $h($kode) ?>
    </title>
    <style>
        body {
            font-family: "Times New Roman", serif;
            color: #111;
            background: #eee;
            margin: 0;
        }

        .kertas {
            max-width: 780px;
            margin: 24px auto;
            background: #fff;
            padding: 48px 56px;
            box-shadow: 0 2px 12px #0003;
        }

        .kop {
            text-align: center;
            border-bottom: 3px double #111;
            padding-bottom: 12px;
            margin-bottom: 24px;
        }

        .kop h1 {
            margin: 0;
            font-size: 22px;
            letter-spacing: 1px;
        }

        .kop p {
            margin: 2px 0 0;
            font-size: 13px;
        }

        h2 {
            text-align: center;
            font-size: 17px;
            text-decoration: underline;
            margin: 0 0 4px;
        }

        .nomor {
            text-align: center;
            margin: 0 0 24px;
            font-size: 14px;
        }

        table {
            margin: 12px 0 18px 24px;
            border-collapse: collapse;
        }

        td {
            padding: 3px 10px 3px 0;
            vertical-align: top;
        }

        td:first-child {
            width: 150px;
        }

        .ttd {
            margin-top: 40px;
            margin-left: 55%;
            text-align: left;
        }

        .ttd .nama {
            margin-top: 70px;
            font-weight: bold;
            text-decoration: underline;
        }

        .aksi {
            text-align: center;
            margin: 16px;
        }

        .aksi button {
            padding: 8px 20px;
            font-size: 14px;
            cursor: pointer;
        }

        @media print {
            body {
                background: #fff;
            }

            .kertas {
                box-shadow: none;
                margin: 0;
            }

            .aksi {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="aksi"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
    <div class="kertas">
        <div class="kop">
            <h1>AUSORA</h1>
            <p>Sistem Peminjaman Aula Sekolah</p>
        </div>

        <h2>SURAT PERSETUJUAN PEMINJAMAN AULA</h2>
        <p class="nomor">Nomor:
            <?= $h($kode) ?>
        </p>

        <p>Yang bertanda tangan di bawah ini menyatakan bahwa permohonan peminjaman aula berikut <strong>telah
                disetujui</strong>:</p>
        <table>
            <tr>
                <td>Pemohon</td>
                <td>:
                    <?= $h($b['nama_pemohon']) ?>
                </td>
            </tr>
            <tr>
                <td>Unit</td>
                <td>:
                    <?= $h($b['nama_unit'] ?? '-') ?>
                </td>
            </tr>
            <tr>
                <td>Kegiatan</td>
                <td>:
                    <?= $h($b['nama_kegiatan']) ?>
                </td>
            </tr>
            <tr>
                <td>Ruangan</td>
                <td>:
                    <?= $h($aula['nama_aula'] ?? '-') ?>
                </td>
            </tr>
            <tr>
                <td>Hari / Tanggal</td>
                <td>:
                    <?= $h($tglPinjam) ?>
                </td>
            </tr>
            <tr>
                <td>Waktu</td>
                <td>:
                    <?= $h($jam) ?>
                </td>
            </tr>
            <tr>
                <td>Jumlah peserta</td>
                <td>:
                    <?= (int) $b['jumlah_peserta'] ?> orang
                </td>
            </tr>
            <?php if ($b['jumlah_kursi_disiapkan'] !== null): ?>
                <tr>
                    <td>Kursi disiapkan</td>
                    <td>:
                        <?= (int) $b['jumlah_kursi_disiapkan'] ?> kursi
                    </td>
                </tr>
            <?php endif; ?>
        </table>
        <p>Mohon aula digunakan sesuai jadwal dan dijaga kebersihan serta kerapiannya setelah kegiatan selesai.</p>

        <div class="ttd">
            <div>
                <?= $h($tanggal($b['waktu_keputusan'] ?: date('Y-m-d'))) ?>
            </div>
            <div>Kepala Unit</div>
            <div class="nama">
                <?= $h($b['nama_kepala'] ?? '') ?>
            </div>
        </div>
    </div>
</body>

</html>