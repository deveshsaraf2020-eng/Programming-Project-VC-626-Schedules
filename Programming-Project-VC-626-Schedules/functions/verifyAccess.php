<?php


// This is verifying account access, if it's a 1 it's an admin user, if it's a 2 it's a site manager, if it's a 3 it's a TV viewer
function VerifyAccess($accessLevel) {
    
    include("functions\databaseConnection.php");

    $stmt = $conn->prepare('SELECT role, active, login_expiry FROM users WHERE id = ?');
    $stmt->bind_param('s', $_SESSION['userID']);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $currentTime = new DateTimeImmutable();
    $logoutTimeStr = $currentTime->format('Y-m-d H:i:s');
    $loginExpiry = new DateTimeImmutable($row['login_expiry']);

    if($row['active'] == 1 && $loginExpiry > $currentTime && $row['role'] == $accessLevel){
        return true;
    }else {
        return false;
    }

    mysqli_close($conn);
    
}
?>