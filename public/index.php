<?php
// ==========================================
// FILE: public/index.php
// FUNGSI: Titik masuk dan Router Aplikasi
// ==========================================

require_once '../config/database.php';

$halaman = isset($_GET['page']) ? $_GET['page'] : 'kaldik';

// --- LOGIKA ROUTING KALDIK ---
if ($halaman === 'kaldik') {
    require_once '../app/Controllers/KaldikController.php';
    $kaldik = new KaldikController($conn);
    $kaldik->index();
} 
elseif ($halaman === 'simpan_kaldik') {
    require_once '../app/Controllers/KaldikController.php';
    $kaldik = new KaldikController($conn);
    $kaldik->simpan();
}
elseif ($halaman === 'hapus_kaldik') {
    require_once '../app/Controllers/KaldikController.php';
    $kaldik = new KaldikController($conn);
    $kaldik->hapus();
}
elseif ($halaman === 'update_kaldik') {
    require_once '../app/Controllers/KaldikController.php';
    $kaldik = new KaldikController($conn);
    $kaldik->update();
}
elseif ($halaman === 'kaldik_preview') {
    require_once '../app/Controllers/KaldikController.php';
    $kaldik = new KaldikController($conn);
    $kaldik->preview();
}
elseif ($halaman === 'kaldik_rincian') {
    require_once '../app/Controllers/KaldikController.php';
    $kaldik = new KaldikController($conn);
    $kaldik->rincian();
}
elseif ($halaman === 'update_heme') {
    require_once '../app/Controllers/KaldikController.php';
    $kaldik = new KaldikController($conn);
    $kaldik->update_heme();
}
elseif ($halaman === 'kaldik_export') {
    require_once '../app/Controllers/KaldikController.php';
    $kaldik = new KaldikController($conn);
    $kaldik->export_pdf();
}
elseif ($halaman === 'pengaturan') {
    require_once '../app/Controllers/PengaturanController.php';
    $pengaturan = new PengaturanController($conn);
    $pengaturan->index();
}
elseif ($halaman === 'simpan_pengaturan') {
    require_once '../app/Controllers/PengaturanController.php';
    $pengaturan = new PengaturanController($conn);
    $pengaturan->simpan();
}
// --- RUTE MODUL LAIN (JADWAL MENGAJAR & PIKET) AKAN DITAMBAHKAN DI SINI NANTI ---
else {
    echo "<h1 style='text-align:center; margin-top:50px; font-family:sans-serif;'>Halaman tidak ditemukan (404)</h1>";
}
?>