<?php
include 'koneksi.php';

$id          = $_POST['id'];
$nama_mahasiswa = $_POST['nama_mahasiswa'];
$npm       = $_POST['npm'];
$kelas      = $_POST['kelas'];
$status_kehadiran     = $_POST['status_kehadiran'];
$gambar      = $_FILES['bukti_foto']['name'];

// KONDISI 1: Jika user mengganti bukti_foto
if($gambar != "") {
    $ekstensi_diperbolehkan = array('png','jpg','jpeg');
    $x = explode('.', $gambar);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['bukti_foto']['tmp_name'];
    $angka_acak = rand(1,999);
    $nama_gambar_foto_baru = $angka_acak.'-'.$gambar; 

    if(in_array($ekstensi, $ekstensi_diperbolehkan) === true)  {
        move_uploaded_file($file_tmp, 'bukti_foto/'.$nama_gambar_baru);
        
        // Query Update dengan bukti_foto
        $query = "UPDATE absensi_ukri SET nama_mahasiswa = ?, npm = ?, kelas = ?, status_kehadiran = ?, bukti_foto = ? WHERE id = ?";
        $stmt = $koneksi->prepare($query);
        
        // "sssss" = String (nama_mahasiswa), String (npm), String (kelas), Integer (id)
        $stmt->bind_param("sssssi", $nama_mahasiswa, $npm, $kelas, $status_kehadiran, $bukti_foto, $id);
        
        if($stmt->execute()){
            echo "<script>alert('Data berhasil diubah.');window.location='index.php';</script>";
        } else {
            die ("Gagal update: " . $stmt->error);
        }
    } else {     
        echo "<script>alert('Ekstensi salah.');window.location='index.php';</script>";
    }
} 
// KONDISI 2: Jika user TIDAK mengganti bukti_foto
else {
    // Query Update TANPA bukti_foto
    $query = "UPDATE absensi_ukri SET nama_mahasiswa = ?, npm = ?, kelas = ?, status_kehadiran = ?, bukti_foto = ? WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    
    $stmt->bind_param("sssssi", $nama_mahasiswa, $npm,  $kelas,  $status_kehadiran, $bukti_foto_bukti_foto,);
    
    if($stmt->execute()){
        echo "<script>alert('Data berhasil diubah.');window.location='index.php';</script>";
    } else {
        die ("Gagal update: " . $stmt->error);
    }
}

// Jangan lupa tutup statement
if(isset($stmt)) $stmt->close();
?>
