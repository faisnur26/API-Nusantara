<?php
include 'koneksimysql.php';

$email = $_POST['email'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$telp = $_POST['telp'];
$kodepos = $_POST['kodepos'];

$query = "UPDATE tbl_pelanggan SET nama='$nama', alamat='$alamat', telp='$telp', kodepos='$kodepos' WHERE email='$email'";
$result = mysqli_query($conn, $query);

if ($result) {
    echo json_encode(['kode' => 1, 'pesan' => 'Profil berhasil diperbarui']);
} else {
    echo json_encode(['kode' => 0, 'pesan' => 'Gagal memperbarui profil']);
}
?>
