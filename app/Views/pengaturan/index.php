<!-- app/Views/pengaturan/index.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pengaturan Identitas Sekolah</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; color: #333; }
        .content { padding: 30px; max-width: 1000px; margin: 0 auto; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-bottom: 25px; }
        
        .card-header { font-weight: bold; font-size: 16px; border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px; display: flex; align-items: center; }
        .card-header span { margin-right: 10px; font-size: 20px; }

        .form-row { display: flex; gap: 20px; margin-bottom: 15px; }
        .form-col { flex: 1; }
        
        .form-group label { display: block; margin-bottom: 5px; font-size: 13px; font-weight: 600; color: #555; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #dcdde1; border-radius: 5px; box-sizing: border-box; font-size: 14px; background-color: #fff; }
        .form-control:focus { outline: none; border-color: #3498db; }
        
        .upload-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 15px; margin-top: 20px; }
        .upload-box { border: 2px dashed #bdc3c7; border-radius: 8px; padding: 15px; text-align: center; position: relative; background-color: #fafafa; }
        .upload-box p { font-size: 12px; margin: 0 0 10px 0; font-weight: bold; color: #7f8c8d; }
        .upload-box input[type="file"] { width: 100%; font-size: 12px; }
        .preview-img { max-width: 100px; max-height: 80px; margin-top: 10px; border-radius: 4px; border: 1px solid #ddd; }

        .btn-simpan { background-color: #2980b9; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 14px; display: block; width: 100%; }
        .btn-simpan:hover { background-color: #2471a3; }
    </style>
</head>
<body>

    <?php require_once '../app/Views/layout/navbar.php'; ?>

    <div class="content">
        <h2 style="margin-top: 0; margin-bottom: 25px;">Identitas & Kop Surat</h2>

        <form action="?page=simpan_pengaturan" method="POST" enctype="multipart/form-data">
            
            <div class="card">
                <div class="card-header"><span>📝</span> Kop Surat & Header Dokumen</div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label>Kop Baris 1 (Pemerintah/Yayasan)</label>
                            <input type="text" name="kop_1" class="form-control" value="<?= htmlspecialchars($pengaturan['kop_1'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label>Kop Baris 2 (Dinas/Instansi)</label>
                            <input type="text" name="kop_2" class="form-control" value="<?= htmlspecialchars($pengaturan['kop_2'] ?? '') ?>">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label>Kop Baris 3 (Nama Sekolah)</label>
                            <input type="text" name="kop_3" class="form-control" value="<?= htmlspecialchars($pengaturan['kop_3'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label>Kop Baris 4 (Alamat/Kontak Lengkap)</label>
                            <input type="text" name="kop_4" class="form-control" value="<?= htmlspecialchars($pengaturan['kop_4'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><span>📅</span> Pengaturan Sistem Kalender</div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label>Label Tahun</label>
                            <select name="label_tahun" class="form-control">
                                <option value="Tahun Pelajaran" <?= ($pengaturan['label_tahun'] == 'Tahun Pelajaran') ? 'selected' : '' ?>>Tahun Pelajaran</option>
                                <option value="Tahun Akademik" <?= ($pengaturan['label_tahun'] == 'Tahun Akademik') ? 'selected' : '' ?>>Tahun Akademik</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label>Tahun (Angka)</label>
                            <input type="text" name="tahun_angka" class="form-control" value="<?= htmlspecialchars($pengaturan['tahun_angka'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label>Sistem Hari Kerja</label>
                            <select name="sistem_hari_kerja" class="form-control">
                                <option value="5 Hari (Senin - Jumat)" <?= ($pengaturan['sistem_hari_kerja'] == '5 Hari (Senin - Jumat)') ? 'selected' : '' ?>>5 Hari (Senin - Jumat)</option>
                                <option value="6 Hari (Libur Minggu)" <?= ($pengaturan['sistem_hari_kerja'] == '6 Hari (Libur Minggu)') ? 'selected' : '' ?>>6 Hari (Libur Minggu)</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label>Jenjang Sekolah</label>
                            <select name="jenjang_sekolah" class="form-control">
                                <option value="SD/MI" <?= ($pengaturan['jenjang_sekolah'] == 'SD/MI') ? 'selected' : '' ?>>SD/MI</option>
                                <option value="SMP/MTs" <?= ($pengaturan['jenjang_sekolah'] == 'SMP/MTs') ? 'selected' : '' ?>>SMP/MTs</option>
                                <option value="SMA/MA" <?= ($pengaturan['jenjang_sekolah'] == 'SMA/MA') ? 'selected' : '' ?>>SMA/MA</option>
                                <option value="SMK/MAK" <?= ($pengaturan['jenjang_sekolah'] == 'SMK/MAK') ? 'selected' : '' ?>>SMK/MAK</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label>Tanggal Dokumen Ditetapkan</label>
                            <input type="date" name="tanggal_dokumen" class="form-control" value="<?= htmlspecialchars($pengaturan['tanggal_dokumen'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><span>🪪</span> Data Tanda Tangan (Kepala Sekolah) & Aset Visual</div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label>Nama Lengkap & Gelar</label>
                            <input type="text" name="kepsek_nama" class="form-control" value="<?= htmlspecialchars($pengaturan['kepsek_nama'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label>Jabatan Penandatangan</label>
                            <input type="text" name="kepsek_jabatan" class="form-control" value="<?= htmlspecialchars($pengaturan['kepsek_jabatan'] ?? '') ?>">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label>Tempat (Kota/Kab)</label>
                            <input type="text" name="tempat_terbit" class="form-control" value="<?= htmlspecialchars($pengaturan['tempat_terbit'] ?? '') ?>">
                        </div>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-col">
                        <div class="form-group">
                            <label>Tipe Identitas</label>
                            <?php
                            // Logika PHP untuk mengecek apakah data dari DB adalah opsi standar atau manual
                            $tipe_db = $pengaturan['tipe_identitas'] ?? '';
                            $opsi_standar = ['NIP', 'NIY'];
                            $is_lainnya = !in_array($tipe_db, $opsi_standar) && !empty($tipe_db);
                            ?>
                            
                            <!-- Dropdown Utama memanggil fungsi JS onchange -->
                            <select name="tipe_identitas" id="pilih_tipe" class="form-control" onchange="toggleManualInput()">
                                <option value="NIP" <?= ($tipe_db == 'NIP') ? 'selected' : '' ?>>NIP</option>
                                <option value="NIY" <?= ($tipe_db == 'NIY') ? 'selected' : '' ?>>NIY</option>
                                <option value="Lainnya" <?= $is_lainnya ? 'selected' : '' ?>>Lainnya (Ketik Manual)</option>
                            </select>

                            <!-- Input Teks Tambahan (Muncul dinamis) -->
                            <input type="text" name="tipe_identitas_manual" id="input_manual_tipe" class="form-control" 
                                   placeholder="Ketik tipe..." 
                                   style="margin-top: 8px; display: <?= $is_lainnya ? 'block' : 'none' ?>;" 
                                   value="<?= $is_lainnya ? htmlspecialchars($tipe_db) : '' ?>">
                        </div>
                    </div>
                    <div class="form-col">
                        <div class="form-group">
                            <label>Nomor Identitas</label>
                            <input type="text" name="nomor_identitas" class="form-control" value="<?= htmlspecialchars($pengaturan['nomor_identitas'] ?? '') ?>">
                        </div>
                    </div>
                </div>

                <div class="upload-grid">
                    <div class="upload-box">
                        <p>Logo Kiri (Dinas)</p>
                        <input type="file" name="logo_kiri" accept="image/png, image/jpeg">
                        <?php if(!empty($pengaturan['logo_kiri'])): ?>
                            <br><img src="uploads/<?= $pengaturan['logo_kiri'] ?>" class="preview-img">
                        <?php endif; ?>
                    </div>
                    <div class="upload-box">
                        <p>Logo Kanan (Sekolah)</p>
                        <input type="file" name="logo_kanan" accept="image/png, image/jpeg">
                        <?php if(!empty($pengaturan['logo_kanan'])): ?>
                            <br><img src="uploads/<?= $pengaturan['logo_kanan'] ?>" class="preview-img">
                        <?php endif; ?>
                    </div>
                    <div class="upload-box">
                        <p>Tanda Tangan</p>
                        <input type="file" name="ttd" accept="image/png">
                        <?php if(!empty($pengaturan['ttd'])): ?>
                            <br><img src="uploads/<?= $pengaturan['ttd'] ?>" class="preview-img">
                        <?php endif; ?>
                    </div>
                    <div class="upload-box">
                        <p>Stempel Sekolah</p>
                        <input type="file" name="stempel" accept="image/png">
                        <?php if(!empty($pengaturan['stempel'])): ?>
                            <br><img src="uploads/<?= $pengaturan['stempel'] ?>" class="preview-img">
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-simpan">💾 Simpan Seluruh Pengaturan</button>
        </form>
    </div>

    <!-- Script JavaScript untuk memunculkan/menyembunyikan kolom manual -->
    <script>
        function toggleManualInput() {
            var select = document.getElementById('pilih_tipe');
            var manualInput = document.getElementById('input_manual_tipe');
            
            if (select.value === 'Lainnya') {
                // Munculkan input dan jadikan wajib diisi
                manualInput.style.display = 'block';
                manualInput.setAttribute('required', 'true');
            } else {
                // Sembunyikan input, hapus status wajib, dan kosongkan nilainya
                manualInput.style.display = 'none';
                manualInput.removeAttribute('required');
                manualInput.value = '';
            }
        }
    </script>

</body>
</html>