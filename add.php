<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"]);
    $email = trim($_POST["email"]);
    $hp = trim($_POST["hp"]);

    if (empty($nama)) $errors[] = "Nama wajib diisi!";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid!";
    if (!preg_match("/^[0-9]+$/", $hp)) $errors[] = "Nomor HP hanya angka!";

    if (!$errors) {
        $contacts = json_decode(file_get_contents("contacts.json"), true) ?? [];
        $contacts[] = [
            "nama" => $nama,
            "email" => $email,
            "hp" => $hp
        ];

        file_put_contents("contacts.json", json_encode($contacts, JSON_PRETTY_PRINT));
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kontak</title>
</head>
<body>
    <h2>Tambah Kontak Baru</h2>

    <?php if ($errors): ?>
        <ul style="color:red;">
            <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
        </ul>
    <?php endif; ?>

    <form method="POST">
        Nama: <input type="text" name="nama" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        No HP: <input type="text" name="hp" required><br><br>
        <input type="submit" value="Simpan">
    </form>

    <br>
    <a href="dashboard.php">⬅ Kembali</a>
</body>
</html>
