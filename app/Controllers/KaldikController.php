<?php
// ==========================================
// FILE: app/Controllers/KaldikController.php
// FUNGSI: Mengatur semua logika penghubung (Controller) untuk Modul Kaldik
// ==========================================

require_once '../app/Models/KaldikModel.php';
// Memanggil model Pengaturan untuk integrasi data dinamis
require_once '../app/Models/PengaturanModel.php';

class KaldikController {
    
    private $model;
    private $pengaturanModel;

    // Menangkap koneksi database saat dipanggil oleh router
    public function __construct($db_connection) {
        $this->model = new KaldikModel($db_connection);
        $this->pengaturanModel = new PengaturanModel($db_connection);
    }

    // ==========================================
    // 1. FUNGSI UNTUK HALAMAN UTAMA (DATA KEGIATAN)
    // ==========================================

    public function index() {
        $daftar_kegiatan = $this->model->getAllKegiatan();
        require_once '../app/Views/kaldik/index.php';
    }

    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama_kegiatan'];
            $mulai = $_POST['tgl_mulai'];
            $selesai = $_POST['tgl_selesai'];
            $warna = $_POST['warna'];

            if (strtotime($selesai) < strtotime($mulai)) {
                echo "<script>alert('Error: Tanggal selesai tidak boleh lebih awal!'); window.history.back();</script>";
                return;
            }
            $this->model->tambahKegiatan($nama, $mulai, $selesai, $warna);
            header("Location: ?page=kaldik");
            exit();
        }
    }

    public function hapus() {
        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $this->model->hapusKegiatan($id);
            header("Location: ?page=kaldik");
            exit();
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $nama = $_POST['nama_kegiatan'];
            $mulai = $_POST['tgl_mulai'];
            $selesai = $_POST['tgl_selesai'];
            $warna = $_POST['warna'];

            if (strtotime($selesai) < strtotime($mulai)) {
                echo "<script>alert('Error: Tanggal selesai tidak boleh lebih awal!'); window.history.back();</script>";
                return;
            }
            $this->model->updateKegiatan($id, $nama, $mulai, $selesai, $warna);
            header("Location: ?page=kaldik");
            exit();
        }
    }

    // ==========================================
    // 2. FUNGSI UNTUK TINJAUAN & RINCIAN HE/ME
    // ==========================================

    public function preview() {
        $daftar_kegiatan = $this->model->getAllKegiatan();
        $data_heme = $this->model->getRekapHeMe();
        
        // Mengambil data pengaturan dinamis
        $pengaturan = $this->pengaturanModel->getPengaturan();
        
        require_once '../app/Views/kaldik/preview.php';
    }

    public function rincian() {
        $daftar_kegiatan = $this->model->getAllKegiatan();
        $data_heme = $this->model->getRekapHeMe();
        
        require_once '../app/Views/kaldik/rincian.php';
    }

    public function update_heme() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ids = $_POST['id'];
            $mes = $_POST['minggu_efektif'];
            $hes = $_POST['hari_efektif'];

            for ($i = 0; $i < count($ids); $i++) {
                $this->model->updateHeMe($ids[$i], $mes[$i], $hes[$i]);
            }
            
            header("Location: ?page=kaldik_rincian");
            exit();
        }
    }

    // ==========================================
    // 3. FUNGSI UNTUK EKSPOR PDF
    // ==========================================

    public function export_pdf() {
        $daftar_kegiatan = $this->model->getAllKegiatan();
        $data_heme = $this->model->getRekapHeMe();
        
        // Mengambil data pengaturan dinamis
        $pengaturan = $this->pengaturanModel->getPengaturan();
        
        require_once '../app/Views/kaldik/export.php';
    }
}
?>