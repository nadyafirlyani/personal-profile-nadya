<?php
session_start();

// Hapus variabel sessionnya
$_SESSION= array();

// Unset semua data session
session_unset();

// hancurkan session
session_destroy();

// Bak to login
header("location: ../pages/login/index.php");
exit();