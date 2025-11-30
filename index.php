<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8"> <!-- Mengatur karakter encoding -->
    <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Responsif untuk HP -->
    <title>Form Pendaftaran Anggota</title> <!-- Judul halaman -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"> <!-- Import Bootstrap CSS -->
</head>

<body class="bg-light"> <!-- Memberi warna background -->

<div class="container mt-4"> <!-- Container bootstrap dengan margin atas -->
    <h4 class="mb-4 text-center">CRUD Sederhana dengan PHP dan Bootstrap</h4> <!-- Judul halaman -->

<?php
    include "koneksi.php"; // Menghubungkan ke database

    // Mengecek apakah ada permintaan hapus (delete)
    if (isset($_GET['id_anggota'])) {                 // Cek jika URL membawa id_anggota
        $id_anggota = htmlspecialchars($_GET["id_anggota"]); // Mengamankan input

        $sql = "DELETE FROM anggota WHERE id_anggota='$id_anggota'"; // Query hapus data
        $hasil = mysqli_query($kon, $sql);             // Eksekusi query

        if ($hasil) {                                  // Jika berhasil
            header("Location:index.php");              // Redirect ke halaman utama
        } else {
            echo "<div class='alert alert-danger'> Data Gagal dihapus.</div>"; // Pesan jika gagal
        }
    }
?>

<div class="card shadow-sm"> <!-- Card Bootstrap untuk tabel -->
    <div class="card-body">

        <table class="table table-bordered table-hover"> <!-- Tabel Bootstrap -->
            <thead class="table-dark"> <!-- Header tabel warna gelap -->
                <tr>
                    <th>No</th>           <!-- Nomor urut -->
                    <th>Username</th>     <!-- Kolom Username -->
                    <th>Nama</th>         <!-- Kolom Nama -->
                    <th>Alamat</th>       <!-- Kolom Alamat -->
                    <th>Email</th>        <!-- Kolom Email -->
                    <th>No HP</th>        <!-- Kolom Nomor HP -->
                    <th colspan="2">Aksi</th> <!-- Update & Delete -->
                </tr>
            </thead>

            <?php
            include "koneksi.php";                 // Koneksi ke database
            $sql = "SELECT * FROM anggota ORDER BY id_anggota DESC"; // Query ambil data
            $hasil = mysqli_query($kon, $sql);     // Eksekusi query
            $no = 0;                               // Inisialisasi nomor urut

            while ($data = mysqli_fetch_array($hasil)) { // Loop data satu per satu
                $no++;                               // Tambah nomor urut
            ?>
            <tbody>
                <tr>
                    <td><?php echo $no; ?></td>                     <!-- Menampilkan nomor urut -->
                    <td><?php echo $data["username"]; ?></td>       <!-- Menampilkan username -->
                    <td><?php echo $data["nama"]; ?></td>           <!-- Menampilkan nama -->
                    <td><?php echo $data["alamat"]; ?></td>         <!-- Menampilkan alamat -->
                    <td><?php echo $data["email"]; ?></td>          <!-- Menampilkan email -->
                    <td><?php echo $data["no_hp"]; ?></td>          <!-- Menampilkan nomor HP -->

                    <td>
                        <!-- Tombol update -->
                        <a href="update.php?id_anggota=<?php echo htmlspecialchars($data['id_anggota']); ?>" 
                           class="btn btn-warning btn-sm">Update</a>

                        <!-- Tombol delete -->
                        <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?id_anggota=<?php echo $data['id_anggota']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus data?');">Delete</a>
                    </td>
                </tr>
            </tbody>
            <?php } ?>
        </table>

        <!-- Tombol tambah data -->
        <a href="create.php" class="btn btn-primary">Tambah Data</a>
    </div>
</div>

</div> <!-- Penutup container -->
</body>
</html>
