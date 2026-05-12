<?php
// includes/db.php

//$host = '127.0.0.1';
//$dbname = 'career_guide';
//$username = 'root';
//$password = ''; // Default XAMPP password is empty

//try {
 //   $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // Set the PDO error mode to exception
 //   $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Set default fetch mode to associative array
 //   $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
//} catch(PDOException $e) {
 //   die("ERROR: Could not connect. " . $e->getMessage());
//}




$host = '127.0.0.1'; 
$dbname = 'career_guide';
$username = 'root';
$password = ''; 
$port = '3308'; // Since your MySQL is on 3308

try {
    // Make sure it is exactly $pdo (lowercase)
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}


?>
