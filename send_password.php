<?php
if (isset($_POST['btn'])) {
    $name = $_POST['name'];
    $city = $_POST['city'];
    $email = $_POST['email'];


    $pass = substr(str_shuffle("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789"), 0, 6);

    $conn = mysqli_connect("localhost", "root", "", "mydb");

    $sel = "SELECT * FROM otptbl where email='$email'";
    $r = mysqli_query($conn, $sel);

    if (mysqli_num_rows($r) > 0) {
        echo "User already registered.";
    } else {
        $ins = "INSERT INTO otptbl (name,city,email,password)values ('$name','$city','$email','$pass')";
        $res = mysqli_query($conn, $ins);
        if ($res) {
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

            $mail->setFrom('students@digitalcoders.in', 'Shreyash Srivastava');
            $mail->addAddress($email, 'User');     // Add a recipient
            // $mail->addAddress('ellen@example.com');               // Name is optional
            // $mail->addReplyTo('info@example.com', 'Information');
            // $mail->addCC('cc@example.com');
            // $mail->addBCC('bcc@example.com');

            // $mail->addAttachment('/var/tmp/file.tar.gz');         // Add attachments
            // $mail->addAttachment('picture/'.$d);    // Optional name
            $mail->isHTML(true);                                  // Set email format to HTML

            $mail->Subject = "Your Login Password";
            $mail->Body    = "Hello $name,<br><br>Your password is: <b>$pass</b><br><br>Use this to login.";
            $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

            if (!$mail->send()) {
                echo 'Message could not be sent.';
                echo 'Mailer Error: ' . $mail->ErrorInfo;
            } else {
                // echo 'Message has been sent to Your Email.';
                header("location:login.php");
            }
        } else {
            echo "User not inserted.";
        }
    }
} else {
    header("location:signup.php");
}
