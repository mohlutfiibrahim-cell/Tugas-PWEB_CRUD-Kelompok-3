<?php
session_start();

// Jika belum login, arahkan paksa ke login.php
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>