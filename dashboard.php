<?php
session_start();
date_default_timezone_set("Asia/Jakarta"); // WIB

if (!isset($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit();
}

$uploads = __DIR__ . '/uploads';
if (!is_dir($uploads)) mkdir($uploads, 0777, true);

$errors = [];
$editMode = false;
$editFile = '';

// Hapus kontak
if (isset($_GET['delete'])) {
    $file = basename($_GET['delete']);
    $path = $uploads . '/' . $file;
    if (is_file($path)) {
        unlink($path);
        header('Location: dashboard.php');
        exit();
    }
}

// Mode edit
if (isset($_GET['edit'])) {
    $file = basename($_GET['edit']);
    $path = $uploads . '/' . $file;
    if (is_file($path)) {
        $editMode = true;
        $editFile = $file;
        $content = file_get_contents($path);
        list($e_nama,$e_email,$e_telp,$e_alamat) = explode('|', trim($content));
    }
}

// Tambah/Update kontak
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telp = trim($_POST['telp'] ?? '');
    $alamat = $_POST['alamat'] ?? '';

    // Validasi
    if (!preg_match('/^[a-zA-Z ]+$/', $nama)) {
        $errors[] = 'Nama hanya boleh huruf A-Z dan spasi!';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Format email tidak valid!';
    }
    if (!preg_match('/^[0-9]{11,13}$/', $telp)) {
        $errors[] = 'Nomor telepon harus 11–13 digit angka!';
    }
    if (!in_array($alamat, ['Bulan','Pahoman','Enggal'])) {
        $errors[] = 'Alamat harus Bulan, Pahoman, atau Enggal.';
    }

    if (empty($errors)) {
        $line = $nama . '|' . $email . '|' . $telp . '|' . $alamat;

        if (!empty($_POST['edit_file'])) {
            $file = basename($_POST['edit_file']);
            file_put_contents($uploads . '/' . $file, $line);
        } else {
            $fn = 'contact_' . time() . '_' . rand(1000,9999) . '.txt';
            file_put_contents($uploads . '/' . $fn, $line);
        }
        header('Location: dashboard.php');
        exit();
    }
}

// Ambil semua kontak
$contacts = [];
foreach (glob($uploads . '/contact_*.txt') as $file) {
    $base = basename($file);
    $content = trim(file_get_contents($file));
    if ($content === '') continue;
    $parts = explode('|', $content);
    $contacts[] = [
        'file' => $base,
        'nama' => $parts[0] ?? '',
        'email' => $parts[1] ?? '',
        'telp' => $parts[2] ?? '',
        'alamat' => $parts[3] ?? ''
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Dashboard Kontak</title>
<style>
table { border-collapse: collapse; width: 100%; max-width: 800px; }
th, td { border: 1px solid #000; padding: 6px; text-align: left; }
</style>
</head>
<body>

<h2>Halo, Paduka Raja Atmin !</h2>
<hr>

<h3><?php echo $editMode ? 'Edit Kontak' : 'Tambah Kontak'; ?></h3>

<?php if (!empty($errors)): ?>
    <ul style="color:red;">
        <?php foreach ($errors as $e) echo "<li>$e</li>"; ?>
    </ul>
<?php endif; ?>

<form method="POST" action="dashboard.php">
    <?php if ($editMode): ?>
    <input type="hidden" name="edit_file" value="<?php echo $editFile; ?>">
    <?php endif; ?>

    Nama :<br>
    <input type="text" name="nama" required value="<?php echo $editMode ? $e_nama : ''; ?>"><br><br>

    Email :<br>
    <input type="email" name="email" required value="<?php echo $editMode ? $e_email : ''; ?>"><br><br>

    Nomor Telepon :<br>
    <input type="text" name="telp" required value="<?php echo $editMode ? $e_telp : ''; ?>"><br><br>

    Pilih Alamat :<br>
    <input type="radio" name="alamat" value="Bulan"   <?php echo ($editMode && $e_alamat=='Bulan')?'checked':''; ?>> Bulan<br>
    <input type="radio" name="alamat" value="Pahoman" <?php echo ($editMode && $e_alamat=='Pahoman')?'checked':''; ?>> Pahoman<br>
    <input type="radio" name="alamat" value="Enggal"  <?php echo ($editMode && $e_alamat=='Enggal')?'checked':''; ?>> Enggal<br><br>

    <input type="submit" value="<?php echo $editMode ? 'Update' : 'Tambah'; ?>">
</form>

<hr>

<h3>Daftar Kontak</h3>

<?php if (empty($contacts)): ?>
<p>Belum ada kontak</p>
<?php else: ?>
<table>
    <tr>
        <th>Nama</th><th>Email</th><th>No Telepon</th><th>Alamat</th><th>Aksi</th>
    </tr>
    <?php foreach ($contacts as $c): ?>
    <tr>
        <td><?php echo $c['nama']; ?></td>
        <td><?php echo $c['email']; ?></td>
        <td><?php echo $c['telp']; ?></td>
        <td><?php echo $c['alamat']; ?></td>
        <td>
            <a href="dashboard.php?edit=<?php echo $c['file']; ?>">Edit</a> |
            <a href="dashboard.php?delete=<?php echo $c['file']; ?>" onclick="return confirm('Hapus kontak ini?')">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php endif; ?>

<hr>

<h3>Session Management</h3>
<p><strong>Username :</strong> <?php echo $_SESSION['username']; ?></p>
<p><strong>Login pada :</strong> <?php echo $_SESSION['login_time']; ?></p>
<p><strong>Session ID :</strong> <?php echo session_id(); ?></p>

<br><br>
<a href="logout.php"><button>Logout</button></a>

</body>
</html>
