<!-- ==========================================
// FILE: app/Views/kaldik/export.php
// FUNGSI: Halaman khusus cetak PDF (Print-Ready)
// ========================================== -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kalender Pendidikan</title>
    <style>
        /* Gaya Dasar Dokumen */
        body { margin: 0; font-family: 'Times New Roman', Times, serif; color: #000; background: #fff; font-size: 12px; }
        .container { width: 100%; padding: 20px; box-sizing: border-box; }
        
        /* Kop Surat Sederhana */
        .kop-surat { text-align: center; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .kop-surat h2, .kop-surat h3, .kop-surat p { margin: 2px 0; }
        
        /* Grid Kalender */
        .calendar-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 20px; }
        .month-box { border: 1px solid #000; page-break-inside: avoid; }
        .month-header { background-color: #f0f0f0; text-align: center; padding: 4px; font-weight: bold; font-size: 12px; border-bottom: 1px solid #000; text-transform: uppercase; }
        .month-table { width: 100%; border-collapse: collapse; text-align: center; }
        .month-table th { padding: 4px 0; border: 1px solid #000; font-size: 10px; }
        .month-table td { padding: 4px 0; border: 1px solid #000; height: 15px; font-size: 11px; }
        .month-table th:last-child, .month-table td:last-child { color: red; } /* Hari Minggu */
        
        .event-highlight { color: white !important; font-weight: bold; -webkit-print-color-adjust: exact; print-color-adjust: exact; }

        /* Rekapitulasi & Tanda Tangan */
        .bottom-section { display: flex; justify-content: space-between; margin-top: 20px; page-break-inside: avoid; }
        .rekap-box { width: 60%; border: 1px solid #000; padding: 10px; }
        .signature-box { width: 30%; text-align: right; padding-top: 20px; }
        
        table.rekap-table { width: 100%; border-collapse: collapse; font-size: 11px; }
        table.rekap-table th, table.rekap-table td { border: 1px solid #000; padding: 4px; text-align: center; }

        /* Tombol Aksi (Hanya terlihat di layar) */
        .action-buttons { text-align: center; margin: 20px 0; }
        .btn-print { background: #27ae60; color: white; border: none; padding: 10px 20px; font-size: 14px; cursor: pointer; border-radius: 5px; }
        .btn-back { background: #7f8c8d; color: white; text-decoration: none; padding: 10px 20px; font-size: 14px; border-radius: 5px; margin-left: 10px; }

        /* Pengaturan Khusus Saat Dicetak (Ctrl+P) */
        @media print {
            @page { size: A4 landscape; margin: 10mm; }
            .action-buttons { display: none; } /* Sembunyikan tombol saat dicetak */
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>

    <div class="action-buttons">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak / Simpan sebagai PDF</button>
        <a href="?page=kaldik" class="btn-back">⬅ Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <!-- Area Kop Surat -->
        <div class="kop-surat">
            <h3>PEMERINTAH PROVINSI JAWA BARAT</h3>
            <h2>SMK TARUNA KARYA MANDIRI</h2>
            <p>Tahun Pelajaran 2026/2027</p>
        </div>

        <!-- Area Kalender 12 Bulan -->
        <div class="calendar-grid">
            <?php
            $tahun_mulai = 2026; 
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

        <!-- Area Rekapitulasi & Tanda Tangan -->
        <div class="bottom-section">
            <div class="rekap-box">
                <div style="font-weight: bold; margin-bottom: 5px; text-align: center;">REKAPITULASI MINGGU DAN HARI EFEKTIF</div>
                <table class="rekap-table">
                    <tr>
                        <th width="33%">Semester</th>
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
                    <tr style="font-weight: bold; background-color: #f0f0f0;">
                        <td>TOTAL</td>
                        <td><?= $me_1 + $me_2 ?> Minggu</td>
                        <td><?= $he_1 + $he_2 ?> Hari</td>
                    </tr>
                </table>
            </div>

            <div class="signature-box">
                <p>Karawang, <?= date('d F Y') ?></p>
                <p style="margin-bottom: 60px;">Kepala Sekolah,</p>
                <p style="font-weight: bold; margin-bottom: 0;">___________________________</p>
                <p style="margin-top: 5px;">NIP. -</p>
            </div>
        </div>
    </div>

    <!-- Script untuk memicu cetak otomatis saat halaman dimuat (Opsional) -->
    <!-- <script> window.onload = function() { window.print(); } </script> -->

</body>
</html>