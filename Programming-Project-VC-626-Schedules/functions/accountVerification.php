<?php

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $connChecker = new mysqli($DBServerName, $DBUser, $DBPass, $DBName);
    $connChecker->set_charset('utf8mb4'); // setting a fixed charset to protect against some attacks.

    if(isset($_SESSION['userID'])) {
        $stmt = $connChecker->prepare('SELECT role, active, login_expiry FROM users WHERE id = ?');
        $stmt->bind_param('i', $_SESSION['userID']);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        if(!$row) {
            header('location:login.php');
            exit();
        }else {
            
            $currentTime = new DateTimeImmutable();
            $logoutTimeStr = $currentTime->format('Y-m-d H:i:s');
            $loginExpiry = new DateTimeImmutable($row['login_expiry']);
            
            if($row['active'] == 1 && $loginExpiry > $currentTime){
                // validating if the accounts role is within the correct range
                if($row['role'] >= 1 && $row['role'] <= 3) {
                    // for the login page
                    if($page == "login") {
                        // This is verifying account access, if it's a 1 it's an admin user, if it's a 2 it's a site manager, if it's a 3 it's a TV viewer
                        if($row['role'] == 1) {
                            // send the admin users to the admin page
                            header("Location:admin-portal.php");
                            exit();
                        }elseif($row['role'] == 2 || $row['role'] == 3) {
                            // redirects to the index page if the user is NOT an admin
                            header("Location:index.php");
                            exit();
                        }
                    

                    // for the admin page
                    }elseif($page == "admin") {
                        // This is verifying account access, if it's a 1 it's an admin user, if it's a 2 it's a site manager, if it's a 3 it's a TV viewer
                        if($row['role'] == 1) {
                            // admin accounts are allowed to be there so nothing will happen
                            
                        }elseif($row['role'] == 2 || $row['role'] == 3) {
                            // redirects to the index page if the user is NOT an admin
                            header("Location:index.php");
                            exit();
                        }
                    

                    // for the new Deliveries page
                    }elseif($page == "newDelivery") {
                        // This is verifying account access, if it's a 1 it's an admin user, if it's a 2 it's a site manager, if it's a 3 it's a TV viewer
                        if($row['role'] == 1) {
                            // admin accounts are NOT allowed to be there so they are redirected to the base admin page
                            header("Location:admin-portal.php");
                            exit();
                        }elseif($row['role'] == 2) {
                            // site manager accounts are allowed on to create deliveries so nothing happens

                        }elseif($row['role'] == 3) {
                            // This redirects the tv viewer accounts to the index page because they are not allowed to schedule deliveries
                            header("Location:index.php");
                            exit();
                        }
                    

                    // for the scheduler/index page
                    }elseif($page == "scheduler") {
                        // This is verifying account access, if it's a 1 it's an admin user, if it's a 2 it's a site manager, if it's a 3 it's a TV viewer
                        if($row['role'] == 1) {
                            // admin accounts are NOT allowed to be there so they are redirected to the base admin page
                            header("Location:admin-portal.php");
                            exit();
                        }elseif($row['role'] == 2 || $row['role'] == 3) {
                            // This is the base page for the site manager and the TV viewer accounts so nothing is done
                            
                        }
                        

                    // for the email admin reset page
                    }elseif($page == "adminPasswordReset") {
                        // This is verifying account access, if it's a 1 it's an admin user, if it's a 2 it's a site manager, if it's a 3 it's a TV viewer
                        if($row['role'] == 1) {
                            // admin accounts are allowed to be there so nothing will happen
                            
                        }elseif($row['role'] == 2 || $row['role'] == 3) {
                            // redirects to the index page if the user is NOT an admin
                            header("Location:index.php");
                            exit();
                        }
                    }
                }else{
                    session_unset();
                    $_SESSION['accountError'] = "User account role is incorrect contact IT support";
                    header('location:login.php');
                    exit();
                }
            }else {
                // unsetting the current session varible to either log out the user from the service and stop making sql calls when they attempt to access a page or just put the user on the login page
                session_unset();
                header('location:login.php');
                exit();
            }
        }

    }else {
        header('location:login.php');
        exit();
    }



    mysqli_close($connChecker);

?>
