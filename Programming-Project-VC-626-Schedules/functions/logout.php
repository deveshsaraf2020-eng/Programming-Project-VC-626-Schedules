<?php

    $fileReference = true;
    include("../functions/databaseConnection.php");

    session_start();

    // setting how long the code will be available, it will last 1 hour from when it is set

    $id = $_SESSION['userID'];

    $currentTime = new DateTimeImmutable();
    $currentTimeStr = $currentTime->format('Y-m-d H:i:s');

    // setting the login timeout in the database 
    $stmt = $conn->prepare('UPDATE users SET login_expiry = ? WHERE id = ? ');
    $stmt->bind_param('ss', $currentTimeStr, $id);
    $stmt->execute();

    session_unset();
    header('location:../login.php');
    exit();

?>