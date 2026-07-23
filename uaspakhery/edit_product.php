<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include 'koneksi.php';

if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header("Location: login.php");
    exit;
}

// ambil id produk dari URL
$id_produk = $_GET['id_produk'] ?? $_GET['id'] ?? 0;

$product = null;
$message = "";


// ambil data produk
if ($conn instanceof mysqli && $id_produk > 0) {

    $query = mysqli_query($conn, 
        "SELECT * FROM tbl_produk WHERE id_produk='$id_produk'"
    );

    if ($query) {
        $product = mysqli_fetch_assoc($query);
    }
}


// proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nama_produk = $_POST['nama_produk'];
    $harga = $_POST['harga'];
    $gambar = $_POST['gambar'];


    $update = mysqli_query($conn,
        "UPDATE tbl_produk SET
        nama_produk='$nama_produk',
        harga='$harga',
        gambar='$gambar'
        WHERE id_produk='$id_produk'"
    );


    if ($update) {
        $message = "Produk berhasil diperbarui.";

        // ambil ulang data setelah update
        $query = mysqli_query($conn,
            "SELECT * FROM tbl_produk WHERE id_produk='$id_produk'"
        );

        $product = mysqli_fetch_assoc($query);
    }
}

?>


<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Produk</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>


<body>


<div class="container mt-5">


<div class="card shadow">

<div class="card-body">


<h3>Edit Produk</h3>


<?php if($message != ""){ ?>

<div class="alert alert-success">
<?= $message ?>
</div>

<?php } ?>



<?php if($product){ ?>


<form method="POST">


<div class="mb-3">

<label>Nama Produk</label>

<input type="text" 
name="nama_produk"
class="form-control"
value="<?= $product['nama_produk']; ?>">

</div>



<div class="mb-3">

<label>Harga</label>

<input type="number"
name="harga"
class="form-control"
value="<?= $product['harga']; ?>">

</div>



<div class="mb-3">

<label>Gambar</label>

<input type="text"
name="gambar"
class="form-control"
value="<?= $product['gambar']; ?>">

</div>



<button class="btn btn-primary">
Simpan Perubahan
</button>


<a href="admin.php" class="btn btn-secondary">
Kembali
</a>


</form>


<?php }else{ ?>


<div class="alert alert-danger">

Produk tidak ditemukan.

<br>

ID yang diterima:
<?= $id_produk ?>

</div>


<?php } ?>


</div>

</div>

</div>


</body>
</html>