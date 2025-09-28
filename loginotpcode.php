 <?php
    if (isset($_POST['btn'])) {
        session_start();
        $email = $_SESSION['email'];
        $otp = $_POST['otp'];
        $conn = mysqli_connect("localhost", "root", "", "mydb");
        $sel = "SELECT * FROM users WHERE email='$email'";
        $res = mysqli_query($conn, $sel);
        $fetch = mysqli_fetch_array($res);
        if ($fetch['otp'] == $otp) {
            echo "login";
        } else {
            echo "Please enter correct otp";
        }
    } else {
        header(("location:loginotp.php"));
    }
    ?>