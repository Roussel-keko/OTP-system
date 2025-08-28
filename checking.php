<!-- checking signup  -->
 <?php
    session_start();
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\Exception;

     include "connection.php";

     require 'PHPMailer/PHPMailer/src/Exception.php';
     require 'PHPMailer/PHPMailer/src/PHPMailer.php';
     require 'PHPMailer/PHPMailer/src/SMTP.php';

    include ("connection.php");

    if (isset($_POST['signup'])){

        $username = $_POST['username'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $password = $_POST['password'];
        $hastpassword = password_hash($password, PASSWORD_DEFAULT);
        $profil = $_FILES['profil'];
        $otp = $_POST['otp'];
        $ip_address = $_SERVER['REMOTE_ADDR'];

        // handling file profil picture 
         $Pname = $_FILES['profil']['name'];
         $Ptype = $_FILES['profil']['type'];
         $Psize = $_FILES['profil']['size'];
         $Perror = $_FILES['profil']['error'];
         $Ptmp_name = $_FILES['profil']['tmp_name'];


        $_SESSION['email'] = $email;
        $_SESSION['OTP_code'] = $otp;
                    
        
        $error = array('username' => '', 'email' => '', 'phone' => '', 'password' => '', 'profil' => '', 'empty' => '');

        if (empty($username) || empty($email) || empty($phone) || empty($password) || empty($profil)){
            header("Location: sign-in.php?empty_filled");
            exit();
        } else{
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
                $error['email'] = "Invalid email";
            }
            // files 
            $tempExtension = explode('.', $Pname);
            $fileExtension = strtolower(end($tempExtension));
            $image = time() . "." . $fileExtension;

            // allowed files 
            $allowedfile = array('jpg', 'png', 'jpeg', 'bmp');

            if (in_array($fileExtension, $allowedfile)){
                if($Perror === 0){
                    if($Psize < (5*1024*1024)){
                        if(move_uploaded_file($Ptmp_name, 'uploads/' . $image)){
                            $sql01 = "SELECT * FROM utilisateur WHERE email = '$email'";
                            $inject = mysqli_query($connection, $sql01);
                            $checking = mysqli_num_rows($inject);
                            if($checking > 0){
                                header("Location: sign-in.php?email_already_present");
                                exit();
                            } else {

                                
                                

                                $sql = "INSERT INTO `utilisateur`(`username`, `email`, `phone`, `password`, `profil`, `OTP_code`, `verify_OTP`, `ip_address`, `status`) VALUES ('$username','$email','$phone','$hastpassword','$image', '$otp', '', '$ip_address' , 'pending')";
                                $result = mysqli_query($connection, $sql);
                                if(!$result){
                                    header("Location: sign-in.php?injection_failed");
                                    exit();
                                } else{

                                    $mail = new PHPMailer(true);

                                    try {
                                        $mail->isSMTP();
                                        $mail->Host = 'smtp.gmail.com';
                                        $mail->SMTPAuth = true;
                                        $mail->Username = 'rousselkeko123@gmail.com';
                                        $mail->Password = 'zuooutyafrztxoov';
                                        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
                                        $mail->Port = 465;

                                        $mail->setFrom('rousselkeko123@gmail.com', 'BIG_BOSS');
                                        $mail->addAddress ($email);
                                        $mail->isHTML(true);
                                        $mail->Subject = $_POST['subject'];
                                        $mail->Body = 'Your OTP verification code is ' . $otp;

                                        $mail->send();
                                        echo "
                                        <script>
                                        alert('OTP code has been send to your email');
                                        document.location.href='otp.php?okay';
                                        </script>
                                        ";





                                    } catch (Exception $e) {
                                        //throw $th;

                                        echo "
                                        <script>
                                        alert('Error : ($email->ErrorInfo)');
                                        document.location.href='sign-in.php?loser';
                                        </script>
                                        ";

                                    }

                                    // header("Location: otp.php?success");
                                    // exit();
                                }

                            }
                            

                        } else {
                            header("Location: sign-in.php?an_error_when_uploading");
                            exit();
                        }
                    } else{
                        header("Location: sign-in.php?file_size_is_too_big");
                        exit();
                    }
                } else {
                    header("Location: sign-in.php?an_error_has_occured");
                    exit();
                }
            } else {
                header("Location: sign-in.php?your_file_type_is_not_accepted");
                exit();
            }
            
        }
    };

    // handling the login form 
    if (isset($_POST['login'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $select = $_POST['select'];

        if(empty($name) || empty($password) || empty($password)){
            header("Location: sign-in.php?empty_filled");
            exit();
        } else {
            $result = $connection->query("SELECT * FROM utilisateur WHERE  username = '$name' AND email = '$email'" );

                if ($result->num_rows > 0) {
                    $user = $result->fetch_assoc();
                    if (password_verify($password, $user['password'])){
                        // just some variables declared using the $_SESSION superglobal  
                        $_SESSION['name'] = $user['username'];
                        $_SESSION['profil'] = $user['profil'];

                        if ($user['Role'] === $select){
                            header('Location: landing-page.php');
                        } else {
                            header("Location: sign-in.php?Access_denied");
                        }

                        exit();
                    }
                } else {
                    header("Location: sign-in.php?user_not_in_the_database");
                    exit();
                }

                
        }
    }
?>