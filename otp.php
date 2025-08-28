<?php
    session_start();

    $Semail = $_SESSION['email'];

    

    

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP SYSTEM</title>
    <link rel="stylesheet" href="otp.css">
</head>
<body>
    <div class="container">

        <!-- VERIFY OTP  -->
        <div class="verify">
            <form action="otpcheck.php" method="post">
                <div class="message">
                    <h4>OTP code has been send to <span><?php echo $Semail;?></span></h4> 
                </div>
                <input type="number" name="verify_OTP" id="" placeholder="Enter the OTP code">
                
                <button type="submit" name="verify">VERIFY</button>
            </form>
        </div>
    </div>
    <script src="otp.js"></script>
</body>
</html>