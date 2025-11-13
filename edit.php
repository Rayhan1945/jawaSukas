<?php
// ...existing code...
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'koneksi.php';

$id = 0;
$row = null;

// Ambil id dari GET dan muat data awal
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = mysqli_prepare($connect, "SELECT id, food_item, harga, stok FROM menu WHERE id = ?");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($res);
        mysqli_stmt_close($stmt);
    } else {
        echo "Query error: " . mysqli_error($connect);
        exit;
    }

    if (!$row) {
        echo "Data tidak ditemukan.";
        exit;
    }
} else {
    echo "ID tidak diberikan.";
    exit;
}

// Proses update (POST)
if (isset($_POST['submit'])) {
    $id_post = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $food_item = isset($_POST['food_item']) ? trim($_POST['food_item']) : '';
    $harga = isset($_POST['harga']) ? (int)$_POST['harga'] : 0;
    $stok  = isset($_POST['stok']) ? (int)$_POST['stok'] : 0;

    if ($food_item === '') {
        echo "Nama makanan tidak boleh kosong.";
    } else {
        $stmt = mysqli_prepare($connect, "UPDATE menu SET food_item = ?, harga = ?, stok = ? WHERE id = ?");
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "siii", $food_item, $harga, $stok, $id_post);
            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: web.php");
                exit;
            } else {
                echo "Update error: " . mysqli_error($connect);
            }
        } else {
            echo "Prepare error: " . mysqli_error($connect);
        }
    }

    // jika gagal, isi ulang $row agar form menampilkan input user
    $row['food_item'] = $food_item;
    $row['harga'] = $harga;
    $row['stok'] = $stok;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Menu</h2>
    <form method="post">
        <input type="hidden" name="id" value="<?php echo isset($row['id']) ? (int)$row['id'] : ''; ?>">

        <label>Food Item</label><br>
        <input type="text" name="food_item" required value="<?php echo isset($row['food_item']) ? htmlspecialchars($row['food_item'], ENT_QUOTES) : ''; ?>"><br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" min="0" value="<?php echo isset($row['harga']) ? (int)$row['harga'] : 0; ?>"><br><br>

        <label>Stock</label><br>
        <input type="number" name="stok" min="0" value="<?php echo isset($row['stok']) ? (int)$row['stok'] : 0; ?>"><br><br>

        <div class="button-center">
            <button type="submit" name="submit">Update</button>
        </div>
    </form>

    <a href="web.php" class="back-link">Kembali</a>
</body>
</html>