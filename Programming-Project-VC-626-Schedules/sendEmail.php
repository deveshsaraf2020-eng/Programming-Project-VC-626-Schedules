<?php
  
    // inluding the PHPMailer library to send emails easily
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;
    require_once __DIR__ . "/vendor/autoload.php";

// To use include the file from a main page and use the sendEmail($email,$name, $verificationLink) funtion
Function SendEmail($email, $subject, $body) {
    
    // getting credentials from the credentials file
    $creds = new SplFileObject("data/emailLogin.csv", "r");
    $creds->setFlags(SplFileObject::READ_CSV | SplFileObject::READ_AHEAD | SplFileObject::SKIP_EMPTY);

    $credArray = $creds->fgetcsv();

    $senderPassword = $credArray[0];
    $senderEmail = $credArray[1];
    $senderName = $credArray[2];


    // Code to send an email through the gmail SMTP server using PHPMailer
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = "smtp.gmail.com";
        $mail->SMTPAuth   = true;
        $mail->Username   = $senderEmail; // Email address
        $mail->Password   = $senderPassword; 
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom($senderEmail, $senderName); // Email address, Email name
        $mail->addAddress($email); // recipient

        $mail->isHTML(false);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        echo "Email Sent";
        return true;
    } catch (Exception $e) {
        error_log("Mailer Error: " . $mail->ErrorInfo);
        return false;
    }

}
?>