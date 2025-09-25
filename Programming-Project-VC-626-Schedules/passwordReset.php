<?php
    session_start();

    include("functions\databaseConnection.php");

    function ResetCodeDatabase($resetCode, $conn) {
        $stmt = $conn->prepare('SELECT active, password, salt, pwd_rst_expiry FROM users WHERE BINARY pwd_rst_code = ?');
        $stmt->bind_param('s', $resetCode);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        return $row;
    }

    // checking if a reset code is in the url to either show the password reset page if the code is valid or if the base password reset page is needed
    if(isset($_GET['resetCode'])) {
        $resetCode = $_GET['resetCode'];

        $row = ResetCodeDatabase($resetCode, $conn);

        // ensures that there is a not null response from the database and atleast something exists for it
        if($row) {
            $active = $row["active"];
            $password = $row["password"];
            $salt = $row["salt"];
            $pwd_rst_expiry = new DateTimeImmutable($row["pwd_rst_expiry"]);
            $currentTime = new DateTimeImmutable();

            if($active == 1 && $pwd_rst_expiry > $currentTime) {
                $showForm = true;
                // Because the password wont be set for the initial setup it will change the output for the header
                if($password == null) {
                    $newAccount = true;
                }
            }else {
                $error = "Inactive account or expired code";
            }

        }else {
            $error = "Incorrect reset code";
        }

    }

    // response from the form
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // This is the code for the actual password reset with password validation before it goes into the database
        if(isset($_POST['resetCode'])) {
            $resetCode = $_POST['resetCode'];

            // validating the reset code again 
            $stmt = $conn->prepare('SELECT id, active, password, salt, pwd_rst_expiry FROM users WHERE BINARY pwd_rst_code = ?');
            $stmt->bind_param('s', $resetCode); 
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();

            // ensures that there is a not null response from the database and atleast something exists for it
            if($row) {
                $password1 = $_POST["password1"];
                $password2 = $_POST["password2"];

                $passwordError = [];

                if(strlen($password1) < 8) {
                    $passwordError[] = "Password must be at least 8 characters long.";
                }
                if(!preg_match('/[A-Z]/', $password1)) {
                    $passwordError[] = "Password must contain at least one uppercase letter.";
                }
                if(!preg_match('/[a-z]/', $password1)) {
                    $passwordError[] = "Password must contain at least one lowercase letter.";
                }
                if(!preg_match('/[0-9]/', $password1)) {
                    $passwordError[] = "Password must contain at least one number.";
                }
                if(!preg_match('/[\W_]/', $password1)) {
                    $passwordError[] = "Password must contain at least one special character.";
                }
                if($password1 !== $password2) {
                    $passwordError[] = "Passwords do not match";
                }

                $id = $row["id"];
                $active = $row["active"];
                if(empty($passwordError)) {
                    $password = $_POST["password1"];
                    $salt = $row["salt"];
                    $pwd_rst_expiry = new DateTimeImmutable($row["pwd_rst_expiry"]);
                    $currentTime = new DateTimeImmutable();
                    $currentTimeStr = $currentTime->format('Y-m-d H:i:s');
                    if($salt == null) {
                        $bytes = random_bytes(32);
                        $salt = bin2hex($bytes);
                    }

                    $password = $password. $salt;

                    // hashing the password
                    $hashed = password_hash($password, PASSWORD_DEFAULT);

                    if($active == 1 && $pwd_rst_expiry > $currentTime) {
                        // setting the password, salt and the reset timeout in the database 
                        $stmt = $conn->prepare('UPDATE users SET password = ?, salt = ?, pwd_rst_expiry = ?  WHERE id = ? ');
                        $stmt->bind_param('ssss', $hashed, $salt, $currentTimeStr, $id);
                        $stmt->execute();

                        header("Location:login.php");

                    }else {
                        $passwordError = "Inactive account or expired code";
                    }
                }

            }else {
                $passwordError = "Incorrect reset code";
            }
        }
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
    <?php if(isset($showForm)) { 
        if(isset($newAccount)) {
            echo "<h1>Create Your Password</h1>";
            echo "<h2>Please create a secure password for your account</h2>";
        }else {
            echo "<h1>Reset your password</h1>";
        }
        ?>
        <form method="post">
            <input type="hidden" name="resetCode" value="<?php echo htmlspecialchars($resetCode); ?>">
            <label for="password1">Enter a password</label>
            <input type="password" name="password1" id="password1" required>
            <label for="password2">Re-enter a password</label>
            <input type="password" name="password2" id="password2" required>
            <?php if(!empty($passwordError)) {
                foreach($passwordError as $error) { 
                    // outputting the errors
                    echo "<label>". $error. "</label>";
                }
            } ?>

            <input type="submit" value="Submit">
        </form>
    <?php }else { ?>
        <form method="post">
            <label for="username">Enter the username for the account you want to reset the password</label>
            <input type="text" name="username" id="username" required>
            <?php if(!empty($passwordError)) {
                foreach($passwordError as $error) { 
                    // outputting the errors
                    echo "<label>". $error. "</label>";
                }
            } ?>
            <input type="submit" value="Submit">
        </form>
    <?php } ?>
</div>


</body>
</html>