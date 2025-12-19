<?php
// === UPDATE THESE WITH YOUR INFINITYFREE DATABASE DETAILS ===
$host = 'sql300.infinityfree.com';          // Example: sql200.epizy.com (check your control panel)
$db   = 'if0_40700182_XXX';    // Your database name
$user = 'if0_40700182';         // Your database username
$pass = 'Joseph1200';        // Your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>