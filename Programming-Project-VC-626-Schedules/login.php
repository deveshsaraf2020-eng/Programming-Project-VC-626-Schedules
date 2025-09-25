<?php
session_start();

include("functions\databaseConnection.php");

$page = "login";
if(isset($_SESSION['userID'])) {
    include("functions\accountVerification.php");
}

    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $conn->prepare('SELECT id, password, salt, role, active FROM users WHERE username = ?');
        $stmt->bind_param('s', $username); // 's' specifies variable type 'string' and if you want to add multiple variables to the query add more ? in the query and add more s in ths s field
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if(!$row) {
            $passwordError = "Incorrect username or password";
        }else {
            // password checking, including salting 
            $hashed = $row['password'];
            $saltedPassword = $password . $row['salt'];
            if(password_verify($saltedPassword, $hashed)) {
                // checking if the account is active
                if($row['active'] == 1) {
                    // setting the account id 
                    $_SESSION['userID'] = $row['id'];

                    // setting logout time for 24 hours from initial login
                    $logoutTime = new DateTimeImmutable("+24 hours");
                    $logoutTimeStr = $logoutTime->format('Y-m-d H:i:s');

                    // setting the logout time in the database 
                    $stmt = $conn->prepare('UPDATE users SET login_expiry = ? WHERE id = ? ');
                    $stmt->bind_param('ss', $logoutTimeStr, $row['id']);
                    $stmt->execute();
                    
                    // This is verifying account access, if it's a 1 it's an admin user, if it's a 2 it's a site manager, if it's a 3 it's a TV viewer
                    if($row['role'] == 1) {
                        // redirects the admin users to the admin portal
                        header("Location:admin-portal.php");
                    }elseif($row['role'] == 2 || $row['role'] == 3) {
                        // redirects to the index page if the user is NOT an admin
                        header("Location:tv-daily-view.php");
                    }
                }else {
                    $passwordError = "Your account has been deactivated";
                }
            }else {
                // providing a vague error for password incorrect
                $passwordError = "Incorrect username or password";
            }
        }
        // for setting a new password to be saved
        // $hashed = password_hash($password, PASSWORD_DEFAULT);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/loginStyle.css">
    <title>Acciona Delivery Pro Login</title>
</head>
<body>
    <div class="loginBody">
        <h1>Acciona Delivery Pro</h1>
        <h2>Sign in to access the delivery management system</h2>
        <form action="login.php" method="post">
            <label for="username">Username</label>
            <input type="text" name="username" id="username">
            <label for="password">Password</label>
            <input type="password" name="password" id="password">
            <?php if(isset($passwordError)){echo $passwordError;} ?>
            <input type="submit" value="Log in">
        </form>
    </div>
    

</body>
</html>


<?php
    mysqli_close($conn);
?>