<?php
// ...existing code...
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

if (isset($_POST['submit'])) {
    $food_item = trim($_POST['food_item']);
    $harga = isset($_POST['harga']) ? (int)$_POST['harga'] : 0;
    $stok  = isset($_POST['stok']) ? (int)$_POST['stok'] : 0;

    // Validasi sederhana
    if ($food_item === '') {
        echo "Nama makanan tidak boleh kosong.";
    } else {
        // Prepared statement untuk keamanan
        $stmt = mysqli_prepare($connect, "INSERT INTO menu (food_item, harga, stok) VALUES (?, ?, ?)");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sii", $food_item, $harga, $stok);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: web.php");
                exit;
            } else {
                echo "Insert error: " . mysqli_error($connect);
            }
        } else {
            echo "Prepare error: " . mysqli_error($connect);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form method="post">
        <label>Food Item</label><br>
        <input type="text" name="food_item" required><br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" min="0"><br><br>

        <label>Stock</label><br>
        <input type="number" name="stok" min="0"><br><br>

        <div class="button-center">
            <button type="submit" name="submit">Tambah Data</button>
        </div>
    </form>

    <a href="web.php" class="back-link">Kembali</a>
</body>
</html>
