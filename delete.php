<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

$kontak = json_decode(file_get_contents("kontak.json"), true);

if (isset($kontak[$id])) {
    unset($kontak[$id]);
    file_put_contents("kontak.json", json_encode(array_values($kontak), JSON_PRETTY_PRINT));
}

header("Location: dashboard.php");
exit();
