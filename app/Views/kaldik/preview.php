<!-- ==========================================
// FILE: app/Views/kaldik/preview.php
// FUNGSI: Preview Kalender, Total HE/ME, & Rincian Kegiatan (Dinamis & Pro UI)
// ========================================== -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Preview Kalender Pendidikan</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; color: #333; }
        .content { padding: 30px; }
        .card { background: white; padding: 35px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        
        /* Banner Tips */
        .alert-info { background-color: #ebf5ff; border-left: 4px solid #3b82f6; color: #1e3a8a; padding: 15px 20px; border-radius: 6px; margin-bottom: 25px; font-size: 14px; text-align: center;}
        
        /* Kop Surat Pro */
        .kop-surat-table { width: 100%; border-bottom: 3px solid #1a252f; padding-bottom: 15px; margin-bottom: 20px; text-align: center; }
        .kop-surat-table td { vertical-align: middle; }
        .kop-surat-table h2, .kop-surat-table h3, .kop-surat-table p { margin: 3px 0; color: #111; }
        .logo-img { max-width: 90px; max-height: 90px; object-fit: contain; }
        
        .judul-kalender { text-align: center; margin-bottom: 30px; }
        .judul-kalender h2 { margin: 0; font-size: 20px; letter-spacing: 1px; }
        .judul-kalender h3 { margin: 5px 0 0 0; font-size: 16px; font-weight: normal; text-transform: uppercase;}

        /* Grid 4 Kolom */
        .calendar-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-top: 20px; }
        .month-box { border: 2px solid #1a252f; overflow: hidden; background: #fff; }
        .month-header { background-color: #1a252f; color: white; text-align: center; padding: 8px; font-weight: bold; font-size: 13px; text-transform: uppercase; }
        .month-table { width: 100%; border-collapse: collapse; text-align: center; font-size: 12px; }
        .month-table th { background-color: #f8f9fa; padding: 6px 0; color: #2c3e50; border: 1px solid #bdc3c7; font-size: 11px;}
        .month-table td { padding: 8px 0; border: 1px solid #bdc3c7; font-weight: 600; height: 25px; }
        .month-table th:last-child, .month-table td:last-child { color: #e74c3c; } 
        
        .event-highlight { color: white !important; font-weight: bold; }

        .info-box { border: 2px solid #1a252f; padding: 15px; margin-top: 25px; text-align: center; font-size: 14px; font-weight: bold; }
        .info-box span.blue { color: #2980b9; font-size: 16px; }
        
        .rincian-box { border: 2px solid #1a252f; margin-top: 15px; }
        .rincian-header { background-color: #f8f9fa; padding: 10px 15px; font-weight: bold; border-bottom: 2px solid #1a252f; font-size: 14px; }
        .rincian-list { padding: 15px; }
        .rincian-item { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; font-size: 13px; }
        .color-box { display: inline-block; width: 14px; height: 14px; border: 1px solid #333; vertical-align: middle; margin-right: 10px; border-radius: 2px; }
        
        .signature-area { margin-top: 40px; text-align: right; padding-right: 30px; font-size: 14px; }
    </style>
</head>
<body>

    <?php require_once '../app/Views/layout/navbar.php'; ?>

    <div class="content">
        
        <div class="alert-info">
            💡 <strong>TIPS INTERAKTIF:</strong> Anda dapat mengklik tanggal apa saja pada tabel kalender di bawah untuk mengubahnya secara manual antara status "Libur" atau "Efektif". Total ME & HE akan ikut menyesuaikan. (Fitur Segera Hadir)
        </div>

        <div class="card">
            
            <!-- Kop Surat Pro -->
            <table class="kop-surat-table">
                <tr>
                    <td width="15%" style="text-align: left;">
                        <?php if(!empty($pengaturan['logo_kiri'])): ?>
                            <img src="uploads/<?= $pengaturan['logo_kiri'] ?>" class="logo-img">
                        <?php endif; ?>
                    </td>
                    <td width="70%">
                        <h3 style="font-size: 16px; font-weight: 600;"><?= htmlspecialchars($pengaturan['kop_1'] ?? '') ?></h3>
                        <h2 style="font-size: 18px; font-weight: bold;"><?= htmlspecialchars($pengaturan['kop_2'] ?? '') ?></h2>
                        <h2 style="font-size: 22px; font-weight: bold;"><?= htmlspecialchars($pengaturan['kop_3'] ?? '') ?></h2>
                        <p style="font-size: 13px;"><?= htmlspecialchars($pengaturan['kop_4'] ?? '') ?></p>
                    </td>
                    <td width="15%" style="text-align: right;">
                        <?php if(!empty($pengaturan['logo_kanan'])): ?>
                            <img src="uploads/<?= $pengaturan['logo_kanan'] ?>" class="logo-img">
                        <?php endif; ?>
                    </td>
                </tr>
            </table>

            <!-- Judul Kalender -->
            <div class="judul-kalender">
                <h2>KALENDER PENDIDIKAN</h2>
                <h3>
                    <?= htmlspecialchars($pengaturan['label_tahun'] ?? 'TAHUN PELAJARAN') ?> 
                    <?= htmlspecialchars($pengaturan['tahun_angka'] ?? '') ?>
                </h3>
            </div>

            <!-- Matriks 4 Kolom -->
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

            <?php
            $tot_me = 0; $tot_he = 0;
            if(!empty($data_heme)) {
                foreach($data_heme as $h) { $tot_me += $h['minggu_efektif']; $tot_he += $h['hari_efektif']; }
            }
            ?>

            <div class="info-box">
                MINGGU EFEKTIF (ME): <span class="blue"><?= $tot_me ?> Minggu</span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                HARI EFEKTIF (HE): <span class="blue"><?= $tot_he ?> Hari</span>
            </div>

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

            <!-- Tanda Tangan Dinamis -->
            <div class="signature-area">
                <p style="margin: 0;"><?= htmlspecialchars($pengaturan['kepsek_jabatan'] ?? 'Kepala Sekolah') ?>,</p>
                <div style="height: 70px;"></div> 
                <div style="font-weight: bold; text-decoration: underline;">
                    <?= htmlspecialchars($pengaturan['kepsek_nama'] ?? 'Nama Kepala Sekolah') ?>
                </div>
                <div style="margin-top: 3px;">
                    <?= htmlspecialchars($pengaturan['tipe_identitas'] ?? 'NIP') ?>. <?= htmlspecialchars($pengaturan['nomor_identitas'] ?? '-') ?>
                </div>
            </div>

        </div>
    </div>
</body>
</html>