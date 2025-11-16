<?php
session_start();
date_default_timezone_set("Asia/Jakarta");

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] == true) {
    header("Location: dashboard.php");
    exit();
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = "Paduka Raja Atmin";
        $_SESSION['login_time'] = date('d/m/Y H:i:s') . " WIB"; 
        header('Location: dashboard.php');
        exit();
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Login - Sistem Kontak</title>
</head>
<body>

<h2>LOGIN SISTEM KONTAK</h2>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST" action="index.php">
    Username:<br>
    <input type="text" name="username" required><br><br>

    Password:<br>
    <input type="password" name="password" required><br><br>

    <input type="submit" value="Login">
</form>

<br>
<hr style="width:250px;" align="left">

<b>Informasi Login x</b><br>
• Username : <b>admin</b><br>
• Password : <b>admin</b><br>

</body>
</html>
