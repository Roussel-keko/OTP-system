<?php

    include "connection.php";

    session_start();

    $Semail = $_SESSION['email'];



    if (isset($_POST['verify'])){

        $VOTP = $_POST['verify_OTP'];

        $sql = "SELECT * FROM `utilisateur` WHERE email = " . "'$Semail'";
        $result = mysqli_query($connection, $sql);
        
        if($result){
            if($row =  mysqli_num_rows($result) > 0){
                $row = $result->fetch_assoc();
                $Vemail = $row['email'];
                $Sotp = $row['OTP_code'];

                if($VOTP === $Sotp){
                    $sql_2 = "UPDATE `utilisateur` SET `verify_OTP` = '$VOTP', `status` = 'Registered' WHERE email = " . "'$Vemail'";
                    $result_2 = mysqli_query($connection, $sql_2);

                    if($result_2){
                        header("Location: sign-in.php?Registered");
                        exit();
                    } else {
                        header("Location: otp.php?second_injection_failed");
                        exit();
                    }

                } else {
                    header("Location: otp.php?wrong_otp");
                    exit();
                }
            } else{
                header("Location: otp.php?email_not_found");
                exit();
            }
        } else {
            header("Location: otp.php?first_injection_failed");
            exit();
        }
    } else{ 
        header("Location: sign-in.php?isset_error");
        exit();
    }

    
?>