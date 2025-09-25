<?php

    $Session = session_name();
    if (session_start()) {
        setcookie($Session, session_id(), null, '/', null, null, true); // creating a php session cookie that is http only
    }

    include("functions\databaseConnection.php");
    // setting the user verification required for the page
    $page = "adminPasswordReset";
    include("functions\accountVerification.php");
    include("sendEmail.php");
    include("functions\\verifyAccess.php");


    // Validating that the user is allowed to reset a users email
    if(isset($_SESSION['userID'])) {

        // verifying that the user has admin access
        if(VerifyAccess(1)) {
            
            if(isset($_POST['username'])) {
                // sending the reset email

                // setting the username to be reset can be hanged to make work with another page
                $username = $_POST['username'];

                $stmt = $conn->prepare('SELECT id, active, email, name FROM users WHERE username = ?');
                $stmt->bind_param('s', $username);
                $stmt->execute();
                $result = $stmt->get_result();
                $row = $result->fetch_assoc();
                
                if($row) {
                    if($row['active'] == 1) {

                        $email = $row['email'];
                        $name = $row['name'];
                        $id = $row["id"];

                        // creating and writing the passowrd reset code to the database
                        //opening the mySQL connection
                        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                        $conn = new mysqli($DBServerName, $DBUser, $DBPass, $DBName);
                        $conn->set_charset('utf8mb4');

                        // generate the 64 character long random alphanumeric reset code and converting it from bytes to hex
                        $bytes = random_bytes(64);
                        $resetCode = bin2hex($bytes);

                        // setting how long the code will be available, it will last 1 hour from when it is set
                        $resetCodeTimeout = new DateTimeImmutable("+1 hour");
                        $resetCodeTimeoutStr = $resetCodeTimeout->format('Y-m-d H:i:s');

                        // setting the Reset cose and the timeout in the database 
                        $stmt = $conn->prepare('UPDATE users SET pwd_rst_code = ?, pwd_rst_expiry = ? WHERE id = ? ');
                        $stmt->bind_param('sss', $resetCode, $resetCodeTimeoutStr, $id);
                        $stmt->execute();

                        mysqli_close($conn);


                        // creation of the link to be sent to the user including the get for the reset code
                        $verificationLink = "http://localhost/programming-project-vc-626/passwordReset.php?resetCode=" . $resetCode;

                        // creating message to be sent
                        $subject = "Your Password Reset Link";
                        $body = "Hi $name, \nHere is your link to reset your Acciona Delivery Pro account password. \n$verificationLink";

                        // sending the email
                        if(SendEmail($email, $subject, $body)) {
                            $resetError = "Email sent successfully";
                        }else {
                            $resetError = "Email couldn't send try again";
                        }

                    }else {
                        // providing an error for if the user account is deavtivated so the password wont be reset 
                        $resetError = "User Account is deactivated";
                    }
                }else {
                    $resetError = "user doesnt exist";
                }
            }else {
                $resetError = "Page not accessed correctly";
            }

        }else {
            // redirects to the index page if the user is NOT an admin
            header("Location:index.php");
        }
    }


    $_SESSION['resetError'] = $resetError;

    // echo $resetError;

    header("Location:admin-portal.php");
    exit();


    // // needs to be added to admin portal in some way
    // if(isset($_SESSION['resetError'])) {
    //     echo "<script> alert('" . $_SESSION['resetError']. "') </script>";
    //     unset($_SESSION['resetError']);
    // }
?>