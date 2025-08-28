<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP SYSTEM</title>
    <link rel="stylesheet" href="sign.css">
</head>
<body>
    <div class="container">
        <!-- SIGN-UP  -->
        <div class="signup">
            <h4>SIGN-UP FORM</h4>


            <form action="checking.php" method="post" enctype="multipart/form-data">
                <input type="text" name="username" id="" placeholder="Enter your Name">
                
                <input type="email" name="email" id="" placeholder="Enter your Email">

                <input type="number" name="phone" id="" placeholder="Enter your Phone">

                <input type="password" name="password" id="" placeholder="Enter your Password">

                <input type="file" name="profil" id="" placeholder="Enter your Profil">

                <div class="hidden">
                    <input type="hidden" class="OTP" name="otp" maxLength="6" readonly>
                    <input type="hidden" name="subject" id="subject" value="OTP received" readonly>
                </div>

                <button type="submit" name="signup">SIGN-UP</button>

                <div>
                    <p>Already have an account<a  class="login-link">Login</a> </p>
                </div>
            </form>
        </div>

        <!-- LOGIN FORM  -->
        <div class="login active">
            <h4>LOGIN FORM</h4>

            <form action="checking.php" method="post">
                <input type="text" name="name" id="" placeholder="Enter your Name">
                
                <input type="email" name="email" id="" placeholder="Enter your Email">

                <input type="password" name="password" id="" placeholder="Enter your Password">

                <select name="select" id="">
                    <option value="User">User</option>
                    <option value="Admin">Admin</option>
                </select>

                <button type="submit" name="login">LOGIN</button>
                <div>
                    <p>Not yet have an account<a  class="register-link">Register</a> </p>
                </div>
                
            </form>
        </div>




    </div>
    <script src="sign.js"></script>
</body>
</html>