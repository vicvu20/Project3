
<?php
// MySQLi connection for codd.cs.gsu.edu
session_start();

$DB_HOST = "localhost";
$DB_USER = "vvu20";           // your codd username
$DB_PASS = "vvu20";       // TODO: put your real MySQL password here
$DB_NAME = "vvu20";

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
