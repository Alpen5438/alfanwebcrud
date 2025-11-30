<?php

$host="localhost";   // Nama server database (biasanya 'localhost')
$user="root";        // Username database
$password="";        // Password database (kosong karena default XAMPP)
$db="alfancrud";     // Nama database yang ingin dihubungkan


$kon = mysqli_connect($host,$user,$password,$db);  // Membuat koneksi ke MySQL
if (!$kon){                                        // Jika koneksi gagal
	  die("Koneksi gagal:".mysqli_connect_error()); // Tampilkan pesan error dan hentikan program
}
?>

