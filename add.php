<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit();
}

$errors = [];
$data = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validasi nama
    if (empty($_POST["nama"])) {
        $errors[] = "Nama wajib diisi";
    } else {
        $data['nama'] = trim($_POST["nama"]);
        if (!preg_match("/^[a-zA-Z\s]+$/", $data['nama'])) {
            $errors[] = "Nama hanya boleh huruf dan spasi";
        }
    }

    // Validasi email
    if (empty($_POST["email"])) {
        $errors[] = "Email wajib diisi";
    } else {
        $data['email'] = trim($_POST["email"]);
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Format email tidak valid";
        }
    }

    // Validasi hp
    if (empty($_POST["hp"])) {
        $errors[] = "Nomor HP wajib diisi";
    } else {
        $data['hp'] = trim($_POST["hp"]);
        if (!preg_match("/^[0-9]+$/", $data['hp'])) {
            $errors[] = "Nomor HP hanya boleh angka";
        }
    }

    // Jika valid
    if (empty($errors)) {
        $kontak = json_decode(file_get_contents("kontak.json"), true);
        $kontak[] = $data;

        file_put_contents("kontak.json", json_encode($kontak, JSON_PRETTY_PRINT));

        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Kontak</title>
</head>
<body>

<h2>TAMBAH KONTAK</h2>

<?php if ($errors): ?>
<div style="color:red;">
    <ul>
        <?php foreach ($errors as $e): ?>
            <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<form method="POST">
    Nama:<br>
    <input type="text" name="nama" value="<?= $data['nama'] ?? '' ?>"><br><br>

    Email:<br>
    <input type="email" name="email" value="<?= $data['email'] ?? '' ?>"><br><br>

    Nomor HP:<br>
    <input type="text" name="hp" value="<?= $data['hp'] ?? '' ?>"><br><br>

    <input type="submit" value="Simpan">
</form>

<p><a href="dashboard.php">Kembali</a></p>

</body>
</html>
