<?php
// InfinityFree MySQL Details
$host = "sqlXXX.infinityfree.com"; // আপনার Hostname দিন
$user = "if0_XXXXXX";             // আপনার Username দিন
$pass = "YourPassword";           // আপনার Password দিন
$dbname = "if0_XXXXXX_db";        // আপনার Database Name দিন

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>