<!-- ==========================================
// FILE: app/Views/kaldik/preview.php
// FUNGSI: Preview Kalender, Total HE/ME, & Rincian Kegiatan
// ========================================== -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Preview Kalender Pendidikan</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; color: #333; }
        .content { padding: 30px; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        
        /* Grid untuk 12 Bulan */
        .calendar-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 15px; margin-top: 20px; }
        .month-box { border: 1px solid #1a252f; overflow: hidden; }
        .month-header { background-color: #1a252f; color: white; text-align: center; padding: 8px; font-weight: bold; font-size: 14px; text-transform: uppercase; }
        .month-table { width: 100%; border-collapse: collapse; text-align: center; font-size: 12px; }
        .month-table th { background-color: #ecf0f1; padding: 6px 0; color: #2c3e50; border: 1px solid #bdc3c7; }
        .month-table td { padding: 6px 0; border: 1px solid #bdc3c7; font-weight: 500; height: 25px; }
        .month-table th:last-child, .month-table td:last-child { color: #e74c3c; } /* Hari Minggu di kanan */
        
        /* Highlight Kegiatan */
        .event-highlight { color: white !important; font-weight: bold; }

        /* Kotak Info Bawah */
        .info-box { border: 2px solid #2c3e50; padding: 15px; margin-top: 25px; text-align: center; font-size: 16px; font-weight: bold; }
        .info-box span.blue { color: #2980b9; font-size: 18px; }
        
        /* Daftar Rincian */
        .rincian-box { border: 2px solid #2c3e50; margin-top: 15px; }
        .rincian-header { background-color: #f8f9fa; padding: 10px 15px; font-weight: bold; border-bottom: 2px solid #2c3e50; }
        .rincian-list { padding: 15px; }
        .rincian-item { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; font-size: 14px; }
        .color-box { display: inline-block; width: 16px; height: 16px; border: 1px solid #333; vertical-align: middle; margin-right: 10px; border-radius: 3px; }
        
        /* Tanda Tangan */
        .signature-area { margin-top: 50px; text-align: right; padding-right: 50px; font-size: 14px; font-weight: bold; }
        .signature-area p { margin-bottom: 80px; }
    </style>
</head>
<body>

    <?php require_once '../app/Views/layout/navbar.php'; ?>

    <div class="content">
        <div class="card">
            <div class="calendar-grid">
                <?php
                // Algoritma Kalender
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
                    // 1 = Senin, 7 = Minggu (Penyesuaian format ISO)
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

            <?php
            // Hitung Total HE & ME
            $tot_me = 0; $tot_he = 0;
            if(!empty($data_heme)) {
                foreach($data_heme as $h) { $tot_me += $h['minggu_efektif']; $tot_he += $h['hari_efektif']; }
            }
            ?>

            <!-- Kotak Total ME & HE -->
            <div class="info-box">
                MINGGU EFEKTIF (ME): <span class="blue"><?= $tot_me ?> Minggu</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                HARI EFEKTIF (HE): <span class="blue"><?= $tot_he ?> Hari</span>
            </div>

            <!-- Daftar Rincian Kegiatan -->
            <div class="rincian-box">
                <div class="rincian-header">DAFTAR RINCIAN KEGIATAN</div>
                <div class="rincian-list">
                    <?php if (!empty($daftar_kegiatan)): ?>
                        <?php $no = 1; foreach ($daftar_kegiatan as $keg): ?>
                            <div class="rincian-item">
                                <div>
                                    <span class="color-box" style="background-color: <?= $keg['warna'] ?>;"></span>
                                    <strong><?= $no++ ?>. <?= htmlspecialchars($keg['nama_kegiatan']) ?></strong>
                                </div>
                                <div>
                                    <?= date('j F Y', strtotime($keg['tgl_mulai'])) ?> s.d <?= date('j F Y', strtotime($keg['tgl_selesai'])) ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="text-align: center; color: #7f8c8d;">Belum ada kegiatan.</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Area Tanda Tangan -->
            <div class="signature-area">
                <p>Kepala Sekolah,</p>
                <div>___________________________</div>
                <div style="font-weight: normal; margin-top: 5px;">NIP. -</div>
            </div>

        </div>
    </div>
</body>
</html>