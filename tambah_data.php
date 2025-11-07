<?php
include 'koneksi.php';

$sql = "INSERT INTO mahasiswa (nama, nim, jurusan) VALUES ('Andi', '12345', 'TI')";
if (mysqli_query($conn, $sql)) {
    echo "Data berhasil ditambahkan!";
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
?>
