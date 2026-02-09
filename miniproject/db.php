<?php
// db.php - Database connection file

$host = 'localhost';
$dbname = 'sport_booking';
$username = 'root'; // Change this to your MySQL username
$password = 'kangjie4990';   // Change this to your MySQL password

try {
$db = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);

  $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
  die("Connection failed: " . $e->getMessage());
}
?>  