<?php
// app/Models/PengaturanModel.php

class PengaturanModel {
    private $conn;

    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    // Mengambil data pengaturan (hanya ada 1 baris, yaitu ID = 1)
    public function getPengaturan() {
        $sql = "SELECT * FROM pengaturan WHERE id = 1";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    // Memperbarui teks pengaturan
    public function updatePengaturan($data) {
        // Kita menggunakan prepared statement sederhana atau sanitasi string
        $k1 = $this->conn->real_escape_string($data['kop_1']);
        $k2 = $this->conn->real_escape_string($data['kop_2']);
        $k3 = $this->conn->real_escape_string($data['kop_3']);
        $k4 = $this->conn->real_escape_string($data['kop_4']);
        $lt = $this->conn->real_escape_string($data['label_tahun']);
        $ta = $this->conn->real_escape_string($data['tahun_angka']);
        $js = $this->conn->real_escape_string($data['jenjang_sekolah']);
        $td = $this->conn->real_escape_string($data['tanggal_dokumen']);
        $sh = $this->conn->real_escape_string($data['sistem_hari_kerja']);
        $kn = $this->conn->real_escape_string($data['kepsek_nama']);
        $kj = $this->conn->real_escape_string($data['kepsek_jabatan']);
        $tt = $this->conn->real_escape_string($data['tempat_terbit']);
        $ti = $this->conn->real_escape_string($data['tipe_identitas']);
        $ni = $this->conn->real_escape_string($data['nomor_identitas']);

        $sql = "UPDATE pengaturan SET 
                kop_1='$k1', kop_2='$k2', kop_3='$k3', kop_4='$k4', label_tahun='$lt', tahun_angka='$ta',
                jenjang_sekolah='$js', tanggal_dokumen='$td', sistem_hari_kerja='$sh', kepsek_nama='$kn',
                kepsek_jabatan='$kj', tempat_terbit='$tt', tipe_identitas='$ti', nomor_identitas='$ni' 
                WHERE id = 1";
        
        return $this->conn->query($sql);
    }

    // Memperbarui nama file gambar di database (jika ada file baru yang diunggah)
    public function updateGambar($kolom, $nama_file) {
        $kolom = $this->conn->real_escape_string($kolom); // logo_kiri, logo_kanan, ttd, atau stempel
        $nama_file = $this->conn->real_escape_string($nama_file);
        $sql = "UPDATE pengaturan SET $kolom = '$nama_file' WHERE id = 1";
        return $this->conn->query($sql);
    }
}
?>