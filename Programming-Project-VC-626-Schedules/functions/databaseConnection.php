<?php

if(isset($fileReference)) {
    $creds = new SplFileObject("..\data\credentials.csv", "r");
}else {
    $creds = new SplFileObject("data\credentials.csv", "r");
}
$creds->setFlags(SplFileObject::READ_CSV | SplFileObject::READ_AHEAD | SplFileObject::SKIP_EMPTY);


$credArray = $creds->fgetcsv(',', '"', '\\');

$DBServerName = $credArray[0];
$DBUser = $credArray[1];
$DBPass = $credArray[2];
$DBName = $credArray[3];

// For XAMPP, we need to specify the socket path
$conn = new mysqli($DBServerName, $DBUser, $DBPass, $DBName, 3306, '/Applications/XAMPP/xamppfiles/var/mysql/mysql.sock');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset('utf8mb4');
?>