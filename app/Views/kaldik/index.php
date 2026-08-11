<!-- ==========================================
// FILE: app/Views/kaldik/index.php
// FUNGSI: Antarmuka Utama Modul Kaldik (Dilengkapi Popup Edit)
// ========================================== -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Kaldik - SMK Taruna Karya Mandiri</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; color: #333; }
        .content { padding: 30px; display: flex; gap: 20px; }
        .card { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .form-section { flex: 1; }
        .table-section { flex: 2; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; }
        .form-control { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn-submit { background-color: #3498db; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        .btn-submit:hover { background-color: #2980b9; }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 14px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #ecf0f1; font-weight: bold; border-bottom: 2px solid #bdc3c7; }
        tr:hover { background-color: #f9f9f9; }
        .color-box { display: inline-block; width: 20px; height: 20px; border-radius: 4px; vertical-align: middle; box-shadow: 0 1px 3px rgba(0,0,0,0.2); }
        
        /* Tombol Aksi */
        .btn-hapus { color: white; background-color: #e74c3c; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 12px; transition: 0.3s; display: inline-block;}
        .btn-hapus:hover { background-color: #c0392b; }
        .btn-edit { color: white; background-color: #f39c12; padding: 6px 12px; border: none; border-radius: 4px; font-size: 12px; cursor: pointer; transition: 0.3s; margin-right: 5px; }
        .btn-edit:hover { background-color: #d68910; }

        /* ==========================================
           CSS UNTUK POPUP MODAL EDIT
           ========================================== */
        .modal {
            display: none; /* Disembunyikan secara default */
            position: fixed; 
            z-index: 1000; /* Selalu di atas */
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            background-color: rgba(0,0,0,0.5); /* Efek gelap di latar belakang */
            backdrop-filter: blur(2px);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto; /* Jarak dari atas dan ditengah */
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            position: relative;
        }
        .close-btn {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            margin-top: -10px;
        }
        .close-btn:hover { color: #333; }
        .btn-update { background-color: #27ae60; color: white; border: none; padding: 12px; width: 100%; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 10px;}
        .btn-update:hover { background-color: #2ecc71; }
    </style>
</head>
<body>

    <?php require_once '../app/Views/layout/navbar.php'; ?>

    <div class="content">
        <!-- Kolom Kiri: Formulir Input -->
        <div class="card form-section">
            <h3 style="margin-top: 0; border-bottom: 2px solid #3498db; padding-bottom: 10px;">Input Kegiatan Baru</h3>
            <form action="?page=simpan_kaldik" method="POST">
                <div class="form-group">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" class="form-control" placeholder="Contoh: Libur Semester Ganjil" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tgl_mulai" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tgl_selesai" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Pilih Warna Penanda (Modern Palette)</label>
                    <input type="color" name="warna" class="form-control" style="padding: 2px; height: 40px;" value="#3498db">
                </div>
                <button type="submit" class="btn-submit">Simpan Kegiatan</button>
            </form>
        </div>

        <!-- Kolom Kanan: Tabel Data -->
        <div class="card table-section">
            <h3 style="margin-top: 0; border-bottom: 2px solid #2ecc71; padding-bottom: 10px;">Daftar Kegiatan Tersimpan</h3>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Penanda</th>
                        <th>Nama Kegiatan</th>
                        <th>Mulai</th>
                        <th>Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($daftar_kegiatan)): ?>
                        <?php $no = 1; foreach ($daftar_kegiatan as $kegiatan): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="color-box" style="background-color: <?= htmlspecialchars($kegiatan['warna']) ?>;"></span></td>
                                <td><?= htmlspecialchars($kegiatan['nama_kegiatan']) ?></td>
                                <td><?= date('d-m-Y', strtotime($kegiatan['tgl_mulai'])) ?></td>
                                <td><?= date('d-m-Y', strtotime($kegiatan['tgl_selesai'])) ?></td>
                                <td>
                                    <!-- Tombol Edit memanggil fungsi JavaScript dengan mengirimkan data baris ini -->
                                    <button class="btn-edit" onclick="bukaPopupEdit(
                                        '<?= $kegiatan['id'] ?>', 
                                        '<?= addslashes(htmlspecialchars($kegiatan['nama_kegiatan'])) ?>', 
                                        '<?= $kegiatan['tgl_mulai'] ?>', 
                                        '<?= $kegiatan['tgl_selesai'] ?>', 
                                        '<?= $kegiatan['warna'] ?>'
                                    )">Edit</button>
                                    
                                    <a href="?page=hapus_kaldik&id=<?= $kegiatan['id'] ?>" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus kegiatan ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align: center; padding: 20px; color: #7f8c8d;">Belum ada data kegiatan yang ditambahkan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ==========================================
         KOTAK POPUP (MODAL) UNTUK EDIT DATA
         ========================================== -->
    <div id="popupEdit" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="tutupPopupEdit()">&times;</span>
            <h3 style="margin-top: 0; border-bottom: 2px solid #f39c12; padding-bottom: 10px;">Edit Data Kegiatan</h3>
            
            <form action="?page=update_kaldik" method="POST">
                <!-- Input hidden untuk menyimpan ID -->
                <input type="hidden" name="id" id="edit_id">
                
                <div class="form-group">
                    <label>Nama Kegiatan</label>
                    <input type="text" name="nama_kegiatan" id="edit_nama" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Mulai</label>
                    <input type="date" name="tgl_mulai" id="edit_mulai" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Tanggal Selesai</label>
                    <input type="date" name="tgl_selesai" id="edit_selesai" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Pilih Warna Penanda</label>
                    <input type="color" name="warna" id="edit_warna" class="form-control" style="padding: 2px; height: 40px;">
                </div>
                
                <button type="submit" class="btn-update">Update Kegiatan</button>
            </form>
        </div>
    </div>

    <!-- ==========================================
         LOGIKA JAVASCRIPT UNTUK MENGONTROL POPUP
         ========================================== -->
    <script>
        // Fungsi untuk mengisi form popup dengan data dan menampilkannya
        function bukaPopupEdit(id, nama, mulai, selesai, warna) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama').value = nama;
            document.getElementById('edit_mulai').value = mulai;
            document.getElementById('edit_selesai').value = selesai;
            document.getElementById('edit_warna').value = warna;
            
            // Tampilkan kotak modal
            document.getElementById('popupEdit').style.display = 'block';
        }

        // Fungsi untuk menyembunyikan popup
        function tutupPopupEdit() {
            document.getElementById('popupEdit').style.display = 'none';
        }

        // Fitur tambahan: Menutup popup jika user mengklik area gelap di luar kotak putih
        window.onclick = function(event) {
            var modal = document.getElementById('popupEdit');
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>
</html>