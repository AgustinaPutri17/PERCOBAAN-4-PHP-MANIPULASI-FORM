<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}

$contacts = json_decode(file_get_contents("contacts.json"), true) ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Kontak</title>
</head>
<body>
    <h2>Daftar Kontak</h2>

    <a href="add.php">➕ Tambah Kontak</a> |
    <a href="logout.php">Logout</a>
    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>Nama</th>
            <th>Email</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>

        <?php foreach ($contacts as $index => $c): ?>
            <tr>
                <td><?php echo htmlspecialchars($c['nama']); ?></td>
                <td><?php echo htmlspecialchars($c['email']); ?></td>
                <td><?php echo htmlspecialchars($c['hp']); ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $index; ?>">Edit</a> |
                    <a href="delete.php?id=<?php echo $index; ?>" onclick="return confirm('Hapus kontak ini?')">Hapus</a>
                </td>
            </tr>
        <?php endforeach; ?>

    </table>
</body>
</html>
