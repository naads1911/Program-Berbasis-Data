<?php
include 'koneksi.php';

$nama_mahasiswa = $_POST['nama_mahasiswa'];
$npm       = $_POST['npm'];
$kelas      = $_POST['kelas'];
$status_kehadiran       = $_POST['status_kehadiran'];
$gambar      = $_FILES['bukti_foto']['name'];

if($gambar != "") {
    $ekstensi_diperbolehkan = array('png','jpg','jpeg');
    $x = explode('.', $gambar);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['bukti_foto']['tmp_name'];
    $angka_acak = rand(1,999);
    $nama_gambar_foto = $angka_acak.'-'.$gambar;

    if(in_array($ekstensi, $ekstensi_diperbolehkan) === true)  {     
        move_uploaded_file($file_tmp, 'gambar/'.$nama_gambar_baru);
        
        // --- BAGIAN SECURE CODING (BIND PARAM) ---
        
        // 1. Siapkan query dengan tanda tanya (?)
        $query = "INSERT INTO absensi_ukri (nama_mahasiswa, npm, kelas, status_kehadiran, bukti_foto) VALUES (?, ?, ?, ?, ?)";
        
        // 2. Prepare statement
        $stmt = $koneksi->prepare($query);
        
        // 3. Bind parameter
        // "sssss" artinya: String (nama_mahasiswa), String (npm), String (kelas), String (status_kehadiran), String (bukti_foto)
        $stmt->bind_param("sssss", $nama_mahasiswa, $npm, $kelas, $status_kehadiran, $bukti_foto);
        
        // 4. Eksekusi
        if($stmt->execute()){
            echo "<script>alert('Data berhasil ditambah.');window.location='index.php';</script>";
        } else {
            die ("Query gagal dijalankan: " . $stmt->error);
        }
        
        // 5. Tutup statement
        $stmt->close();
        
    } else {     
        echo "<script>alert('Ekstensi bukti foto salah.');window.location='tambah.php';</script>";
    }
}
?>
