<?php
include 'visitor/database/connection.php';

$hero = mysqli_query($conn, "SELECT * FROM portofolio_section ORDER BY id DESC");
$data = mysqli_fetch_assoc($hero);
