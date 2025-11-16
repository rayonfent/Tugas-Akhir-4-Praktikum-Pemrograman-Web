<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$kontak = json_decode(file_get_contents("kontak.json"), true);

if (!isset($kontak[$id])) {
    die("Kontak tidak ditemukan");
}

$errors = [];
$data = $kontak[$id];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $data['nama'] = trim($_POST["nama"]);
    $data['email'] = trim($_POST["email"]);
    $data['hp'] = trim($_POST["hp"]);

    if (empty($data['nama']) || !preg_match("/^[a-zA-Z\s]+$/", $data['nama'])) {
        $errors[] = "Nama tidak valid.";
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email tidak valid.";
    }

    if (!preg_match("/^[0-9]+$/", $data['hp'])) {
        $errors[] = "Nomor HP tidak valid.";
    }

    if (empty($errors)) {
        $kontak[$id] = $data;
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
    <title>Edit Kontak</title>
</head>
<body>

<h2>EDIT KONTAK</h2>

<?php if ($errors): ?>
<ul style="color:red;">
    <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
</ul>
<?php endif; ?>

<form method="POST">
    Nama:<br>
    <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>"><br><br>

    Email:<br>
    <input type="email" name="email" value="<?= htmlspecialchars($data['email']) ?>"><br><br>

    Nomor HP:<br>
    <input type="text" name="hp" value="<?= htmlspecialchars($data['hp']) ?>"><br><br>

    <input type="submit" value="Update">
</form>

<p><a href="dashboard.php">Kembali</a></p>

</body>
</html>
