<?php
// app/Controllers/PengaturanController.php
require_once '../app/Models/PengaturanModel.php';

class PengaturanController {
    private $model;

    public function __construct($db_connection) {
        $this->model = new PengaturanModel($db_connection);
    }

    // Menampilkan halaman form pengaturan
    public function index() {
        $pengaturan = $this->model->getPengaturan();
        require_once '../app/Views/pengaturan/index.php';
    }

    // Memproses form saat tombol simpan ditekan
    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            
            // Menyalin data POST agar bisa kita modifikasi
            $data_post = $_POST;

            // Logika Input Manual "Lainnya"
            // Jika opsi dropdown yang dipilih adalah "Lainnya", ambil teks dari input manualnya
            if (isset($data_post['tipe_identitas']) && $data_post['tipe_identitas'] === 'Lainnya') {
                $data_post['tipe_identitas'] = $data_post['tipe_identitas_manual'];
            }
            
            // 1. Simpan data teks ke database menggunakan data yang sudah difilter
            $this->model->updatePengaturan($data_post);

            // 2. Logika untuk menangani Upload Gambar
            $direktori_upload = "uploads/"; 
            $daftar_file = ['logo_kiri', 'logo_kanan', 'ttd', 'stempel'];

            foreach ($daftar_file as $input_name) {
                if (isset($_FILES[$input_name]) && $_FILES[$input_name]['error'] === UPLOAD_ERR_OK) {
                    $tmp_name = $_FILES[$input_name]['tmp_name'];
                    $nama_file_asli = basename($_FILES[$input_name]['name']);
                    
                    $ekstensi = strtolower(pathinfo($nama_file_asli, PATHINFO_EXTENSION));
                    $nama_file_baru = $input_name . '_' . time() . '.' . $ekstensi;
                    $path_tujuan = $direktori_upload . $nama_file_baru;

                    $ekstensi_diizinkan = ['jpg', 'jpeg', 'png'];
                    if (in_array($ekstensi, $ekstensi_diizinkan)) {
                        if (move_uploaded_file($tmp_name, $path_tujuan)) {
                            $this->model->updateGambar($input_name, $nama_file_baru);
                        }
                    }
                }
            }

            echo "<script>alert('Pengaturan berhasil disimpan!'); window.location.href='?page=pengaturan';</script>";
            exit();
        }
    }
}
?>