<?php
include '../config/database.php';
session_start();

if($_SESSION['role'] !== 'admin'){ header("location: ../login.php"); exit(); }

$categories = mysqli_query($conn, "SELECT * FROM categories ORDER BY name ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori</title>
    <link rel="stylesheet" href="../assets/css/sidebar.css">
    <link rel="stylesheet" href="../assets/css/kelola_categori.css">
</head>
<body>
    <div class="wrapper">
    <?php include '../components/sidebar_admin.php'; ?>

    <div class="main-content">
        <h2 style="color: var(--ocean-blue); margin-bottom: 25px;">Kelola Kategori Produk</h2>

        <div class="category-flex">
            <div class="form-side">
                <h3>Tambah Baru</h3>
                <form action="../function/category_func.php" method="POST">
                    <div class="form-group" style="margin-top: 15px;">
                        <label>Nama Kategori</label>
                        <input type="text" name="name" placeholder="Misal: Elektronik, Pakaian" required>
                    </div>
                    <button type="submit" name="add_category" class="btn-save">Simpan</button>
                </form>
            </div>

            <div class="table-side">
                <h3>Daftar Kategori</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while($row = mysqli_fetch_assoc($categories)): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['name']; ?></td>
                            <td>
                                <a href="edit_categori.php?id=<?= $row['id']; ?>" 
                                    class="btn-edit-cat">Edit</a>
                                <a href="../function/category_func.php?delete=<?= $row['id']; ?>" 
                                   class="btn-delete-cat" onclick="return confirm('Hapus kategori ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>