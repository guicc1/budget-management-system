<?php
    include(__DIR__ . "/partials/db_conn.php");

    if(isset($_POST["fuser"])){
        $user = $_POST["fuser"];

        if(!empty($user)){
            $select = mysqli_query($conn, "SELECT `user` FROM `users` WHERE `user` = '$user'");

            if(mysqli_num_rows($select) > 0){
                echo json_encode(["r" => "Username exists. Please provide a new password.", "a" => true]);
                exit;
            }else{
                echo json_encode(["r" => "Username entered do not exist. Try another one.", "a" => false]);
                exit;
            }
        }
    }

    if(isset($_POST["fcpass"])){
        $pass = $_POST["fcpass"];
        $user = $_POST["fuser1"];

        if(!empty($pass)){
            $cpass = hash("SHA256", $pass);

            $select = mysqli_query($conn, "UPDATE `users` SET `pass` = '$cpass' WHERE `user` = '$user'");

            if($select){
                echo json_encode(["r" => "Password has been reset successfully. Redirecting...", "a" => true]);
                exit;
            }else{
                echo json_encode(["r" => "An error has occured. Please try again.", "a" => false]);
                exit;
            }
        }
    }
?>