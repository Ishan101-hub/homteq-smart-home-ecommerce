<?php
// ─────────────────────────────────────────────────────────────────
// db.sample.php  —  Database connection template
// ─────────────────────────────────────────────────────────────────
// HOW TO USE:
//   1. Copy this file and rename the copy to  db.php
//   2. Fill in your local database credentials below
//   3. db.php is listed in .gitignore — it will never be committed
// ─────────────────────────────────────────────────────────────────

$dbhost = "localhost";       // usually localhost for XAMPP
$dbuser = "your_db_user";   // e.g. root
$dbpass = "your_db_pass";   // leave empty "" for default XAMPP root
$dbname = "your_db_name";   // e.g. homteq_db

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_select_db($conn, $dbname);
?>
