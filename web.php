<?php
include 'koneksi.php';

$query = "SELECT * FROM menu";
$result = mysqli_query($connect, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Data Menu Makanan</h1>
    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Food Item</th>
            <th>Harga</th>
            <th>Stock</th>
            <th>Tools</th>
        </tr>

        <?php
        $id = 0;
        while ($row = mysqli_fetch_assoc($result)): $id++
        ?>
        <tr>
            <td> <?=$id ?> </td>
            <td> <?=$row['food_item']; ?> </td>
            <td> <?=$row['harga']; ?></td>
            <td> <?=$row['stok']; ?></td>

            <td>
                <a href="edit.php?id=<?=$row['id']?>">Edit</a> |
                <a href="delete.php?id=<?=$row['id']?>">Delete</a>
        </tr>
        <?php endwhile?>
    </table>
    <div class="button-center">
    <button><a href="create.php">Tambah Data</a></button>
</div>
 
</body>
</html>