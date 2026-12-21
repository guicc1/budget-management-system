<?php
    include(__DIR__ . "/partials/db_conn.php");

    $userid = $_SESSION["logid"];

    if(isset($_POST["accs"])){

        $accs = $_POST["accs"];

        if(!empty($accs)){
            $cpass = hash("SHA256", $accs);

            $upd = "UPDATE `users` SET `pass`='$cpass', `status` = '1' WHERE `user` = '$userid'";
            $res = mysqli_query($conn, $upd);

            if($res){
                if(mysqli_affected_rows($conn) > 0){
                    echo json_encode(["r" => "Account password has been updated successfully!"]);
                    exit;
                }
            }
        }
    }

    if(isset($_POST["user"], $_POST["cpass"])){

        $user = $_POST["user"];
        $cpass = $_POST["cpass"];

        if(!empty($user) && !empty($cpass)){
            $cpass = hash("SHA256", $accs);

            $upd = "UPDATE `users` SET `pass`='$cpass' WHERE `user` = '$user'";
            $res = mysqli_query($conn, $upd);

            if($res){
                if(mysqli_affected_rows($conn) > 0){
                    echo json_encode(["r" => "Account password has been updated successfully!"]);
                    exit;
                }
            }
        }
    }

    if(isset($_POST["curr"])){
        $curr = hash("SHA256", $_POST["curr"]);

        if(!empty($curr)){
            $sel = "SELECT `pass` FROM `users` WHERE `user` = '$userid'";
            $res = mysqli_query($conn, $sel);

            if($res){
                if(mysqli_num_rows($res) > 0){
                    $rows = mysqli_fetch_assoc($res);

                    if($curr !== $rows["pass"]){
                        echo json_encode(["r" => "The password you entered do not match with current password.", "a" => false]);
                        exit;
                    }else{
                        echo json_encode(["a" => true]);
                        exit;
                    }
                }
            }
        }
    }

    if(isset($_POST["forgot"])){
        $curr = $_POST["forgot"];

        if(!empty($curr)){
            $sel = "SELECT `user` FROM `users` WHERE `user` = '$curr'";
            $res = mysqli_query($conn, $sel);

            if($res){
                if(mysqli_num_rows($res) > 0){
                    $rows = mysqli_fetch_assoc($res);

                        echo json_encode(["r" => "Username exists. Provide a new password.", "a" => true]);
                        exit;
                }else{
                    echo json_encode(["r" => "Username entered do not exist. Try another username.", "a" => false]);
                    exit;
                }
            }
        }
    }

    if(isset($_POST["names"])){

        $last = trim($_POST["names"]["last"] ?? "");
        $first = trim($_POST["names"]["first"] ?? "");
        $mid = trim($_POST["names"]["mid"] ?? "");
        $cpass = trim($_POST["names"]["acc"] ?? "");
        $curr = trim($_POST["names"]["curr"] ?? "");
        $user = trim($_POST["names"]["user"] ?? "");
        $new = false;

        if($user === ""){
            $user = $userid;
            $new = true;
        }

        $sel = mysqli_query($conn, "SELECT * FROM `users` WHERE `user` = '$userid'");

        if(mysqli_num_rows($sel) > 0){
            $p = mysqli_fetch_assoc($sel);

            if($cpass === ""){
                $npass = $p["pass"];
            }else{
                $npass = hash("SHA256", $cpass);
            }

            $input = [
                "user" => trim($user),
                "last" => trim($last),
                "first" => trim($first),
                "mid" => trim($mid),
                "pass" => trim($npass)
            ];

            $db = [
                "user" => trim($p["user"]),
                "last" => trim($p["last"]),
                "first" => trim($p["first"]),
                "mid" => trim($p["mid"]),
                "pass" => trim($p["pass"])
            ];

            if($input === $db){
                echo json_encode(["r" => "Seems no changes were made to this account.", "a" => false]);
                exit;
            }

            if($curr === ""){
                echo json_encode(["r" => "You must enter your password to confirm changes.", "a" => false]);
                exit;
            }else{
                $cur = hash("SHA256", $curr);
            }

            if($cur !== $p["pass"]){
                echo json_encode(["r" => "The password you entered is incorrect. Please try again.", "a" => false]);
                exit;
            }
            
            if($cur === $p["pass"] && $new === true && $cpass === ""){
                echo json_encode(["r" => "Current password entered has been verified", "a" => false]);
                exit;
            }

            $passChange = ($npass !== $p["pass"]);
            $infoChange = ($last !== "" && $last !== $p["last"]) || ($first !== "" && $first !== $p["first"]) || ($mid !== "" && $mid !== $p["mid"]) ||  ($user !== $userid);

            if($passChange && !$infoChange){
                $upd = mysqli_query($conn, "UPDATE `users` SET `pass` = '$npass', `status` = '1' WHERE `user` = '$user'");

                if($upd){
                    echo json_encode(["r" => "Password has been updated successfully. You'll be logged-out."]);
                    exit;
                }

                echo json_encode(["r" => "Cannot proceed. Double check your input please."]);
                exit;

            }else if(!$passChange && $infoChange){
                $upd = mysqli_query($conn, "UPDATE `users` SET `last` = '$last', `first` = '$first', `mid` = '$mid', `user` = '$user' WHERE `user` = '$userid'");

                if($upd){
                    echo json_encode(["r" => "Account information has been updated successfully. You'll be logged-out."]);
                    exit;
                }else{
                    echo json_encode(["r" => "Something went wrong, please try again or contact administrator."]);
                    exit;
                }

                echo json_encode(["r" => "Something went wrong, please try again or contact administrator."]);
                exit;
            }else if($passChange && $infoChange){
                $upd = mysqli_query($conn, "UPDATE `users` SET `pass` = '$npass', `last` = '$last', `first` = '$first', `mid` = '$mid', `user` = '$user' WHERE `user` = '$userid'");

                if($upd){
                    echo json_encode(["r" => "Account credentials has been updated successfully. You'll be logged-out."]);
                    exit;
                }else{
                    echo json_encode(["r" => "Something went wrong, please try again or contact administrator."]);
                    exit;
                }

                echo json_encode(["r" => "Something went wrong, please try again or contact administrator."]);
                exit;
            }
        }
    }
?>

