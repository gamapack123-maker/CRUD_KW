<?php
// Koneksi ke database MySQL (db_coldplay)
$conn = new mysqli("127.0.0.1", "root", "", "db_coldplay");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data dari form
$nama     = $_POST['nama'];
$email    = $_POST['email'];
$telepon  = $_POST['telepon'];
$kategori = $_POST['kategori'];
$kursi    = $_POST['kursi'];
$tanggal  = $_POST['tanggal'];
$harga    = $_POST['harga'];
$kode     = $_POST['kode'];

// Simpan pembeli
$conn->query("INSERT INTO pembeli (nama, email, telepon) 
              VALUES ('$nama', '$email', '$telepon')");
$pembeli_id = $conn->insert_id;

// Simpan tiket
$sql = "INSERT INTO tiket (pembeli_id, kursi, kategori, tanggal_konser, kode_tiket)
        VALUES ($pembeli_id, '$kursi', '$kategori', '2025-11-15', '$kode')";
if ($conn->query($sql) === TRUE) {
    echo "<h2>Tiket berhasil dipesan!</h2>";
    echo "<p>Nama: $nama</p>";
    echo "<p>Email: $email</p>";
    echo "<p>Kategori: $kategori</p>";
    echo "<p>Kursi: $kursi</p>";
    echo "<p>Kode Tiket: <b>$kode</b></p>";
    echo "<a href='index.html'>Pesan lagi</a>";
} else {
    echo "Error: " . $conn->error;
}
?>
