<!-- ==========================================
// FILE: app/Views/kaldik/rincian.php
// FUNGSI: Tabel Rekapitulasi Alokasi Waktu (ME & HE)
// ========================================== -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rincian Alokasi ME & HE</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; color: #333; }
        .content { padding: 30px; }
        
        /* Kotak Info Mode */
        .mode-box { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); border-left: 5px solid #f39c12; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .mode-text h3 { margin: 0 0 5px 0; color: #2c3e50; }
        .mode-text p { margin: 0; font-size: 13px; color: #7f8c8d; }
        .mode-select { padding: 10px; border-radius: 5px; border: 1px solid #bdc3c7; font-weight: bold; outline: none; cursor: pointer; }
        
        /* Tabel Utama */
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .table-title { text-align: center; font-weight: bold; font-size: 16px; margin-bottom: 20px; text-transform: uppercase; }
        
        table { width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 30px; }
        th, td { padding: 12px; border: 1px solid #2c3e50; text-align: center; }
        th { background-color: #ecf0f1; font-weight: bold; }
        .semester-title { font-weight: bold; text-align: center; margin-bottom: 10px; font-size: 15px; text-transform: uppercase; }
        
        .col-left { text-align: left !important; padding-left: 20px !important; }
        .row-total { background-color: #ecf0f1; font-weight: bold; }
        
        .input-he-me { width: 80px; padding: 6px; text-align: center; border: 1px solid #ccc; border-radius: 4px; background-color: #f9f9f9; }
        .input-he-me:read-only { border: none; background-color: transparent; outline: none; }
        
        .btn-simpan { background-color: #3498db; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; float: right; display: none; }
        .btn-simpan:hover { background-color: #2980b9; }
    </style>
</head>
<body>

    <?php require_once '../app/Views/layout/navbar.php'; ?>

    <div class="content">
        <!-- Kotak Mode Perhitungan -->
        <div class="mode-box">
            <div class="mode-text">
                <h3>📝 Mode Perhitungan ME & HE</h3>
                <p>Gunakan <strong>Mode Edit Manual</strong> untuk mengubah angka pada tabel secara bebas (seperti Excel). Total akan dijumlahkan otomatis. Mode ini sangat berguna untuk menyesuaikan kebijakan lokal.</p>
            </div>
            <div>
                <select class="mode-select" id="modeHitung" onchange="toggleMode()">
                    <option value="otomatis">🤖 Mode Otomatis</option>
                    <option value="manual">✍️ Mode Edit Manual</option>
                </select>
            </div>
        </div>

        <div class="card">
            <div class="table-title">REKAP ALOKASI WAKTU DAN MINGGU EFEKTIF</div>
            
            <form action="?page=update_heme" method="POST">
                
                <!-- TABEL SEMESTER 1 -->
                <div class="semester-title">SEMESTER 1</div>
                <table>
                    <thead>
                        <tr>
                            <th width="5%">NO</th>
                            <th width="25%" class="col-left">BULAN</th>
                            <th width="20%">JUMLAH MINGGU</th>
                            <th width="25%">MINGGU EFEKTIF (ME)</th>
                            <th width="25%">HARI EFEKTIF (HE)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_jm_1 = 0; $total_me_1 = 0; $total_he_1 = 0;
                        $no = 1;
                        foreach ($data_heme as $heme): 
                            if ($heme['semester'] == 1):
                                // Asumsi standar jumlah minggu = minggu efektif + 1 libur (Hanya untuk visual statis jika diperlukan)
                                $jumlah_minggu = $heme['minggu_efektif'] > 0 ? $heme['minggu_efektif'] + 1 : 4; 
                                $total_jm_1 += $jumlah_minggu;
                                $total_me_1 += $heme['minggu_efektif'];
                                $total_he_1 += $heme['hari_efektif'];
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="col-left"><?= strtoupper($heme['bulan']) ?></td>
                            <td><?= $jumlah_minggu ?></td>
                            <td>
                                <input type="hidden" name="id[]" value="<?= $heme['id'] ?>">
                                <input type="number" name="minggu_efektif[]" class="input-he-me calc-me-1" value="<?= $heme['minggu_efektif'] ?>" readonly>
                            </td>
                            <td>
                                <input type="number" name="hari_efektif[]" class="input-he-me calc-he-1" value="<?= $heme['hari_efektif'] ?>" readonly>
                            </td>
                        </tr>
                        <?php endif; endforeach; ?>
                        <tr class="row-total">
                            <td colspan="2">JUMLAH SEMESTER 1</td>
                            <td><?= $total_jm_1 ?></td>
                            <td id="tot-me-1"><?= $total_me_1 ?></td>
                            <td id="tot-he-1"><?= $total_he_1 ?></td>
                        </tr>
                    </tbody>
                </table>

                <!-- TABEL SEMESTER 2 -->
                <div class="semester-title">SEMESTER 2</div>
                <table>
                    <thead>
                        <tr>
                            <th width="5%">NO</th>
                            <th width="25%" class="col-left">BULAN</th>
                            <th width="20%">JUMLAH MINGGU</th>
                            <th width="25%">MINGGU EFEKTIF (ME)</th>
                            <th width="25%">HARI EFEKTIF (HE)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $total_jm_2 = 0; $total_me_2 = 0; $total_he_2 = 0;
                        foreach ($data_heme as $heme): 
                            if ($heme['semester'] == 2):
                                $jumlah_minggu = $heme['minggu_efektif'] > 0 ? $heme['minggu_efektif'] + 1 : 4;
                                $total_jm_2 += $jumlah_minggu;
                                $total_me_2 += $heme['minggu_efektif'];
                                $total_he_2 += $heme['hari_efektif'];
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td class="col-left"><?= strtoupper($heme['bulan']) ?></td>
                            <td><?= $jumlah_minggu ?></td>
                            <td>
                                <input type="hidden" name="id[]" value="<?= $heme['id'] ?>">
                                <input type="number" name="minggu_efektif[]" class="input-he-me calc-me-2" value="<?= $heme['minggu_efektif'] ?>" readonly>
                            </td>
                            <td>
                                <input type="number" name="hari_efektif[]" class="input-he-me calc-he-2" value="<?= $heme['hari_efektif'] ?>" readonly>
                            </td>
                        </tr>
                        <?php endif; endforeach; ?>
                        <tr class="row-total">
                            <td colspan="2">JUMLAH SEMESTER 2</td>
                            <td><?= $total_jm_2 ?></td>
                            <td id="tot-me-2"><?= $total_me_2 ?></td>
                            <td id="tot-he-2"><?= $total_he_2 ?></td>
                        </tr>
                    </tbody>
                </table>
                
                <button type="submit" id="btnSimpan" class="btn-simpan">💾 Simpan Perubahan Manual</button>
                <div style="clear: both;"></div>
            </form>
        </div>
    </div>

    <!-- Logika JavaScript untuk Mode Toggle & Kalkulasi Live -->
    <script>
        function toggleMode() {
            const mode = document.getElementById('modeHitung').value;
            const inputs = document.querySelectorAll('.input-he-me');
            const btnSimpan = document.getElementById('btnSimpan');

            if (mode === 'manual') {
                // Hapus atribut readonly dan tampilkan border/background via CSS, lalu munculkan tombol simpan
                inputs.forEach(input => input.removeAttribute('readonly'));
                btnSimpan.style.display = 'block';
            } else {
                // Kembalikan ke readonly dan sembunyikan tombol simpan
                inputs.forEach(input => input.setAttribute('readonly', 'true'));
                btnSimpan.style.display = 'none';
            }
        }

        // Fitur Live Calculation saat angka diketik di Mode Manual
        const allInputs = document.querySelectorAll('.input-he-me');
        allInputs.forEach(input => {
            input.addEventListener('input', updateTotals);
        });

        function updateTotals() {
            let me1 = 0, he1 = 0, me2 = 0, he2 = 0;
            
            document.querySelectorAll('.calc-me-1').forEach(i => me1 += Number(i.value) || 0);
            document.querySelectorAll('.calc-he-1').forEach(i => he1 += Number(i.value) || 0);
            document.querySelectorAll('.calc-me-2').forEach(i => me2 += Number(i.value) || 0);
            document.querySelectorAll('.calc-he-2').forEach(i => he2 += Number(i.value) || 0);

            document.getElementById('tot-me-1').innerText = me1;
            document.getElementById('tot-he-1').innerText = he1;
            document.getElementById('tot-me-2').innerText = me2;
            document.getElementById('tot-he-2').innerText = he2;
        }
    </script>
</body>
</html>