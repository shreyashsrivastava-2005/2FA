<?php
if (isset($_POST['btn'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $conn = mysqli_connect("localhost", "root", "", "mydb");
    $sel = "SELECT * FROM otptbl WHERE email='$email'";
    $res = mysqli_query($conn, $sel);
    $fetch = mysqli_fetch_array($res, MYSQLI_BOTH);
    if ($fetch) {
        if (password_verify($pass, $fetch['password'])) {
            // echo "You login";
            $rand = rand(1000, 9999);

            require 'PHPMailer-5.2-stable/PHPMailerAutoload.php';

            $mail = new PHPMailer;

            //$mail->SMTPDebug = 3;                               // Enable verbose debug output

            $mail->isSMTP();                                      // Set mailer to use SMTP
            $mail->Host = 'mail.digitalcoders.in';  // Specify main and backup SMTP servers
            $mail->SMTPAuth = true;                               // Enable SMTP authentication
            $mail->Username = 'students@digitalcoders.in';                 // SMTP username
            $mail->Password = ']QK}I[3=6Y0y';                           // SMTP password
            $mail->SMTPSecure = 'tls';                            // Enable TLS encryption, ssl also accepted
            $mail->Port = 587;                                    // TCP port to connect to

            $mail->setFrom('students@digitalcoders.in', 'Shreyash');
            $mail->addAddress($email, 'User');     // Add a recipient
            // $mail->addAddress('ellen@example.com');               // Name is optional
            // $mail->addReplyTo('info@example.com', 'Information');
            // $mail->addCC('cc@example.com');
            // $mail->addBCC('bcc@example.com');

            // $mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
            // $mail->addAttachment('picture/'.$d);    // Optional name
            $mail->isHTML(true);                                  // Set email format to HTML

            $mail->Subject = "otp for login";
            $mail->Body    = "One Time Password is:" . $rand;
            $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

            if (!$mail->send()) {
                echo 'Message could not be sent.';
                echo 'Mailer Error: ' . $mail->ErrorInfo;
            } else {
                // echo 'Message has been sent';
                $up="UPDATE otptbl SET otp='$rand' WHERE email='$email'";
                if(mysqli_query($conn,$up)){
                    session_start();
                    $_SESSION['email']=$email;
                    header("location:loginotp.php");
                }
            }
        } else {
            echo "Wrong Password!";
        }
    } else {
        echo "Email not found!";
    }
} else {
    header("location:login.php");
}
