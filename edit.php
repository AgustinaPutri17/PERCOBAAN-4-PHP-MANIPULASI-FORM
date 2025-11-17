<?php
session_start();
if (!isset($_SESSION['login'])) { header("Location: index.php"); exit; }

$id = $_GET['id'];
$contacts = json_decode(file_get_contents("contacts.json"), true);

if (!isset($contacts[$id])) {
    die("Kontak tidak ditemukan!");
}

$contact = $contacts[$id];

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama"]);
    $email = trim($_POST["email"]);
    $hp = trim($_POST["hp"]);

    if (empty($nama)) $errors[] = "Nama wajib diisi!";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email tidak valid!";
    if (!preg_match("/^[0-9]+$/", $hp)) $errors[] = "Nomor HP hanya angka!";

    if (!$errors) {
        $contacts[$id] = ["nama"=>$nama, "email"=>$email, "hp"=>$hp];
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
    <title>Edit Kontak</title>
</head>
<body>
    <h2>Edit Kontak</h2>

    <?php if ($errors): ?>
        <ul style="color:red;">
            <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
        </ul>
    <?php endif; ?>

    <form method="POST">
        Nama: <input type="text" name="nama" value="<?php echo $contact['nama']; ?>"><br><br>
        Email: <input type="email" name="email" value="<?php echo $contact['email']; ?>"><br><br>
        No HP: <input type="text" name="hp" value="<?php echo $contact['hp']; ?>"><br><br>

        <input type="submit" value="Update">
    </form>

    <br>
    <a href="dashboard.php">⬅ Kembali</a>
</body>
</html>
