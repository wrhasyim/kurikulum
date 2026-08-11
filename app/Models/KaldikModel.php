<?php
// ==========================================
// FILE: app/Models/KaldikModel.php
// FUNGSI: Menangani semua interaksi database untuk Modul Kaldik
// ==========================================

class KaldikModel {
    private $conn;

    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    // ==========================================
    // BAGIAN 1: MANAJEMEN DATA KEGIATAN
    // ==========================================

    // READ: Ambil semua data kegiatan (Auto-sorting berdasarkan tanggal mulai)
    public function getAllKegiatan() {
        $sql = "SELECT * FROM kegiatan_kaldik ORDER BY tgl_mulai ASC";
        $result = $this->conn->query($sql);
        $kegiatan = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $kegiatan[] = $row;
            }
        }
        return $kegiatan;
    }

    // CREATE: Simpan kegiatan baru ke database
    public function tambahKegiatan($nama, $mulai, $selesai, $warna) {
        $nama = $this->conn->real_escape_string($nama);
        $warna = $this->conn->real_escape_string($warna);
        $sql = "INSERT INTO kegiatan_kaldik (nama_kegiatan, tgl_mulai, tgl_selesai, warna) 
                VALUES ('$nama', '$mulai', '$selesai', '$warna')";
        return $this->conn->query($sql);
    }

    // DELETE: Hapus data kegiatan berdasarkan ID
    public function hapusKegiatan($id) {
        $id = $this->conn->real_escape_string($id);
        $sql = "DELETE FROM kegiatan_kaldik WHERE id = '$id'";
        return $this->conn->query($sql);
    }

    // READ SINGLE: Ambil 1 data spesifik (digunakan untuk fitur Edit jika dibutuhkan)
    public function getKegiatanById($id) {
        $id = $this->conn->real_escape_string($id);
        $sql = "SELECT * FROM kegiatan_kaldik WHERE id = '$id'";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    // UPDATE: Simpan perubahan data kegiatan
    public function updateKegiatan($id, $nama, $mulai, $selesai, $warna) {
        $id = $this->conn->real_escape_string($id);
        $nama = $this->conn->real_escape_string($nama);
        $warna = $this->conn->real_escape_string($warna);
        $sql = "UPDATE kegiatan_kaldik 
                SET nama_kegiatan = '$nama', tgl_mulai = '$mulai', tgl_selesai = '$selesai', warna = '$warna' 
                WHERE id = '$id'";
        return $this->conn->query($sql);
    }

    // ==========================================
    // BAGIAN 2: MANAJEMEN HARI & MINGGU EFEKTIF (HE & ME)
    // ==========================================

    // READ: Mengambil data rekap HE & ME (12 Bulan)
    public function getRekapHeMe() {
        $sql = "SELECT * FROM rekap_he_me ORDER BY id ASC";
        $result = $this->conn->query($sql);
        $rekap = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $rekap[] = $row;
            }
        }
        return $rekap;
    }

    // UPDATE: Memperbarui data HE & ME secara massal dari tabel spreadsheet
    public function updateHeMe($id, $me, $he) {
        $id = $this->conn->real_escape_string($id);
        $me = $this->conn->real_escape_string($me);
        $he = $this->conn->real_escape_string($he);
        
        $sql = "UPDATE rekap_he_me SET minggu_efektif = '$me', hari_efektif = '$he' WHERE id = '$id'";
        return $this->conn->query($sql);
    }
}
?>