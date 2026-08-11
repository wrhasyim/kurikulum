<!-- ==========================================
// FILE: app/Views/kaldik/export.php
// FUNGSI: Halaman khusus cetak PDF (Print-Ready) Pro UI
// ========================================== -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kalender Pendidikan</title>
    <style>
        body { margin: 0; font-family: 'Times New Roman', Times, serif; color: #000; background: #fff; font-size: 12px; }
        .container { width: 100%; padding: 15px 25px; box-sizing: border-box; }
        
        /* Kop Surat Proporsional */
        .kop-surat-table { width: 100%; border-bottom: 4px solid #000; padding-bottom: 10px; margin-bottom: 15px; text-align: center; }
        .kop-surat-table td { vertical-align: middle; }
        .kop-surat-table h2, .kop-surat-table h3, .kop-surat-table p { margin: 2px 0; }
        .logo-img { max-width: 80px; max-height: 80px; object-fit: contain; }
        
        .judul-kalender { text-align: center; margin-bottom: 15px; }
        .judul-kalender h3 { margin: 0; font-size: 16px; }
        .judul-kalender h4 { margin: 2px 0 0 0; font-size: 14px; font-weight: normal; text-transform: uppercase; }

        /* Grid 4 Kolom */
        .calendar-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 15px; }
        .month-box { border: 2px solid #000; page-break-inside: avoid; }
        .month-header { background-color: #f0f0f0; text-align: center; padding: 4px; font-weight: bold; font-size: 11px; border-bottom: 2px solid #000; text-transform: uppercase; }
        .month-table { width: 100%; border-collapse: collapse; text-align: center; }
        .month-table th { padding: 3px 0; border: 1px solid #000; font-size: 10px; background-color: #f9f9f9;}
        .month-table td { padding: 3px 0; border: 1px solid #000; height: 16px; font-size: 11px; font-weight: bold;}
        .month-table th:last-child, .month-table td:last-child { color: red; } 
        
        .event-highlight { color: white !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

        /* Bagian Bawah */
        .bottom-section { display: flex; justify-content: space-between; margin-top: 15px; page-break-inside: avoid; align-items: flex-start; }
        .rekap-box { width: 55%; border: 2px solid #000; padding: 8px; }
        table.rekap-table { width: 100%; border-collapse: collapse; font-size: 11px; margin-top: 5px;}
        table.rekap-table th, table.rekap-table td { border: 1px solid #000; padding: 4px; text-align: center; }
        table.rekap-table th { background-color: #f0f0f0; }

        /* Tanda Tangan & Stempel */
        .signature-box { width: 40%; text-align: center; position: relative; font-size: 12px; }
        .stempel-img { position: absolute; left: 15px; top: 35px; max-height: 80px; opacity: 0.85; z-index: 1; }
        .ttd-img { position: absolute; right: 50px; top: 25px; max-height: 70px; z-index: 2; }
        .nama-kepsek { font-weight: bold; text-decoration: underline; position: relative; z-index: 10; margin-bottom: 0; margin-top: 60px; }

        .action-buttons { text-align: center; margin: 15px 0; }
        .btn-print { background: #27ae60; color: white; border: none; padding: 10px 20px; font-size: 14px; cursor: pointer; border-radius: 5px; font-family: sans-serif;}
        .btn-back { background: #7f8c8d; color: white; text-decoration: none; padding: 10px 20px; font-size: 14px; border-radius: 5px; margin-left: 10px; font-family: sans-serif;}

        @media print {
            @page { size: F4 landscape; margin: 8mm; }
            .action-buttons { display: none; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="action-buttons">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Dokumen / Save as PDF</button>
        <a href="?page=kaldik" class="btn-back">⬅ Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <!-- Kop Surat -->
        <table class="kop-surat-table">
            <tr>
                <td width="15%" style="text-align: left;">
                    <?php if(!empty($pengaturan['logo_kiri'])): ?>
                        <img src="uploads/<?= $pengaturan['logo_kiri'] ?>" class="logo-img">
                    <?php endif; ?>
                </td>
                <td width="70%">
                    <h3 style="font-size: 14px;"><?= htmlspecialchars($pengaturan['kop_1'] ?? '') ?></h3>
                    <h2 style="font-size: 16px;"><?= htmlspecialchars($pengaturan['kop_2'] ?? '') ?></h2>
                    <h2 style="font-size: 20px;"><?= htmlspecialchars($pengaturan['kop_3'] ?? '') ?></h2>
                    <p style="font-size: 11px; margin-top: 3px;"><?= htmlspecialchars($pengaturan['kop_4'] ?? '') ?></p>
                </td>
                <td width="15%" style="text-align: right;">
                    <?php if(!empty($pengaturan['logo_kanan'])): ?>
                        <img src="uploads/<?= $pengaturan['logo_kanan'] ?>" class="logo-img">
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <!-- Judul -->
        <div class="judul-kalender">
            <h3>KALENDER PENDIDIKAN</h3>
            <h4>
                <?= htmlspecialchars($pengaturan['label_tahun'] ?? 'TAHUN PELAJARAN') ?> 
                <?= htmlspecialchars($pengaturan['tahun_angka'] ?? '') ?>
            </h4>
        </div>

        <!-- Kalender 4 Kolom -->
        <div class="calendar-grid">
            <?php
            $tahun_input = $pengaturan['tahun_angka'] ?? date('Y');
            $tahun_mulai = (int) substr($tahun_input, 0, 4); 

            $bulan_akademik = [
                ['bln' => 7, 'thn' => $tahun_mulai, 'nama' => 'Juli'], ['bln' => 8, 'thn' => $tahun_mulai, 'nama' => 'Agustus'],
                ['bln' => 9, 'thn' => $tahun_mulai, 'nama' => 'September'], ['bln' => 10, 'thn' => $tahun_mulai, 'nama' => 'Oktober'],
                ['bln' => 11, 'thn' => $tahun_mulai, 'nama' => 'November'], ['bln' => 12, 'thn' => $tahun_mulai, 'nama' => 'Desember'],
                ['bln' => 1, 'thn' => $tahun_mulai + 1, 'nama' => 'Januari'], ['bln' => 2, 'thn' => $tahun_mulai + 1, 'nama' => 'Februari'],
                ['bln' => 3, 'thn' => $tahun_mulai + 1, 'nama' => 'Maret'], ['bln' => 4, 'thn' => $tahun_mulai + 1, 'nama' => 'April'],
                ['bln' => 5, 'thn' => $tahun_mulai + 1, 'nama' => 'Mei'], ['bln' => 6, 'thn' => $tahun_mulai + 1, 'nama' => 'Juni']
            ];
            $nama_hari = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];

            foreach ($bulan_akademik as $b) {
                echo '<div class="month-box"><div class="month-header">' . $b['nama'] . ' ' . $b['thn'] . '</div><table class="month-table"><tr>';
                foreach ($nama_hari as $hari) echo '<th>' . $hari . '</th>';
                echo '</tr><tr>';

                $jml_hari = cal_days_in_month(CAL_GREGORIAN, $b['bln'], $b['thn']);
                $hari_pertama = date('N', strtotime($b['thn'] . '-' . $b['bln'] . '-01'));

                for ($i = 1; $i < $hari_pertama; $i++) echo '<td></td>';

                for ($tgl = 1; $tgl <= $jml_hari; $tgl++) {
                    $tgl_full = date('Y-m-d', strtotime($b['thn'] . '-' . $b['bln'] . '-' . $tgl));
                    $bg = ''; $class = '';
                    foreach ($daftar_kegiatan as $keg) {
                        if ($tgl_full >= $keg['tgl_mulai'] && $tgl_full <= $keg['tgl_selesai']) {
                            $bg = 'background-color: ' . $keg['warna'] . ';';
                            $class = 'event-highlight';
                            break;
                        }
                    }
                    echo '<td class="' . $class . '" style="' . $bg . '">' . $tgl . '</td>';
                    if (($hari_pertama - 1 + $tgl) % 7 == 0) echo '</tr><tr>';
                }
                echo '</tr></table></div>';
            }
            ?>
        </div>

        <div class="bottom-section">
            <div class="rekap-box">
                <div style="font-weight: bold; margin-bottom: 5px; text-align: center; font-size: 11px;">REKAPITULASI MINGGU DAN HARI EFEKTIF</div>
                <table class="rekap-table">
                    <tr>
                        <th width="34%">Semester</th>
                        <th width="33%">Total Minggu Efektif (ME)</th>
                        <th width="33%">Total Hari Efektif (HE)</th>
                    </tr>
                    <?php 
                    $me_1 = 0; $he_1 = 0; $me_2 = 0; $he_2 = 0;
                    foreach($data_heme as $h) {
                        if($h['semester'] == 1) { $me_1 += $h['minggu_efektif']; $he_1 += $h['hari_efektif']; }
                        if($h['semester'] == 2) { $me_2 += $h['minggu_efektif']; $he_2 += $h['hari_efektif']; }
                    }
                    ?>
                    <tr>
                        <td>Semester 1 (Ganjil)</td>
                        <td><?= $me_1 ?> Minggu</td>
                        <td><?= $he_1 ?> Hari</td>
                    </tr>
                    <tr>
                        <td>Semester 2 (Genap)</td>
                        <td><?= $me_2 ?> Minggu</td>
                        <td><?= $he_2 ?> Hari</td>
                    </tr>
                    <tr style="font-weight: bold;">
                        <td>TOTAL</td>
                        <td><?= $me_1 + $me_2 ?> Minggu</td>
                        <td><?= $he_1 + $he_2 ?> Hari</td>
                    </tr>
                </table>
            </div>

            <div class="signature-box">
                <?php
                    $tanggal = $pengaturan['tanggal_dokumen'] ?? date('Y-m-d');
                    $bulan_indo = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                    $tgl_pecah = explode('-', $tanggal);
                    $tgl_terbit = $tgl_pecah[2] . ' ' . $bulan_indo[(int)$tgl_pecah[1] - 1] . ' ' . $tgl_pecah[0];
                ?>
                <p style="margin:0 0 5px 0;"><?= htmlspecialchars($pengaturan['tempat_terbit'] ?? 'Karawang') ?>, <?= $tgl_terbit ?></p>
                <p style="margin:0;"><?= htmlspecialchars($pengaturan['kepsek_jabatan'] ?? 'Kepala Sekolah') ?>,</p>
                
                <?php if(!empty($pengaturan['stempel'])): ?>
                    <img src="uploads/<?= $pengaturan['stempel'] ?>" class="stempel-img">
                <?php endif; ?>
                <?php if(!empty($pengaturan['ttd'])): ?>
                    <img src="uploads/<?= $pengaturan['ttd'] ?>" class="ttd-img">
                <?php endif; ?>

                <p class="nama-kepsek"><?= htmlspecialchars($pengaturan['kepsek_nama'] ?? 'Nama Kepala Sekolah') ?></p>
                <p style="margin-top: 3px; position: relative; z-index: 10;">
                    <?= htmlspecialchars($pengaturan['tipe_identitas'] ?? 'NIP') ?>. <?= htmlspecialchars($pengaturan['nomor_identitas'] ?? '-') ?>
                </p>
            </div>
        </div>
    </div>
</body>
</html>