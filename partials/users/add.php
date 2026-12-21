<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_POST["add"])){
        if(!empty($_POST["add"])){

            $form = json_decode($_POST["add"], true);

            $user = $form["user"];
            $pass = hash("SHA256", $form["pass"]);
            $dept = $form["dept"];
            $last = ucwords($form["last"]);
            $first = ucwords($form["first"]);
            $mid = ucwords($form["mid"]);

            $sel = mysqli_query($conn, "SELECT `user` FROM `users` WHERE `user` = '$user' AND `status` IN ('1', '0')");

            if(mysqli_num_rows($sel) > 0){
                echo json_encode(["r" => "Username must be unique. Please try again.", "a" => false]);
                exit;
            }else{
                $ins = mysqli_query($conn, "INSERT INTO `users` (`user`, `pass`, `first`, `last`, `mid`, `dept`) VALUES ('$user', '$pass', '$first', '$last', '$mid', '$dept')");

                if($ins){
                    echo json_encode(["r" => "User $user - $last has been added successfully!", "a" => true]);
                    exit;
                }else{
                    echo json_encode(["r" => "An error occured. Please contact technical support."]);
                    exit;
                }
            }
        }
    }

    if(isset($_POST["del"])){
        if(!empty($_POST["del"])){
            $id = json_decode($_POST["del"], true);
            $curr = $_SESSION["logid"];

            $sel = mysqli_query($conn, "SELECT `user` FROM `users` WHERE `id` = '$id'");
            $user = mysqli_fetch_assoc($sel);

            if($user["user"] === $curr){
                echo json_encode(["r" => "You cannot delete this account."]);
                exit;
            }else{
                $del = mysqli_query($conn, "UPDATE `users` SET `status` = '2' WHERE `id` = '$id'");

                if($del){
                    echo json_encode(["r" => "User account has been archived."]);
                    exit;
                }
            }
        }
    }

    if(isset($_POST["save"], $_POST["sid"])){
        if(!empty($_POST["save"]) && !empty($_POST["sid"])){

            $form = json_decode($_POST["save"], true);
            $id = $_POST["sid"];
            $pass = "";

            $user = $form["user"];
            $curr = $form["pass"];
            $dept = $form["dept"];
            $last = ucwords($form["last"]);
            $first = ucwords($form["first"]);
            $mid = ucwords($form["mid"]);
            $stat = "";

            $sel = mysqli_query($conn, "SELECT * FROM `users` WHERE `id` = '$id'");
            $p = mysqli_fetch_assoc($sel);

            if($p["pass"] === $curr){
                $pass = $curr;
                $stat = "1";
            }else{
                $pass = hash("SHA256", $form["pass"]);
                $stat = "0";
            }

            if($p["user"] === $_SESSION["logid"] && $p["level"] !== $level){
                echo json_encode(["r" => "You cannot modify this account's credentials while logged-in."]);
                exit;
            }else{
                $input = [
                    "user" => trim($user),
                    "dept" => trim($dept),
                    "last" => trim($last),
                    "first" => trim($first),
                    "mid" => trim($mid),
                    "pass" => trim($pass)
                ];

                $db = [
                    "user" => trim($p["user"]),
                    "dept" => trim($p["dept"]),
                    "last" => trim($p["last"]),
                    "first" => trim($p["first"]),
                    "mid" => trim($p["mid"]),
                    "pass" => trim($p["pass"])
                ];

                if($input === $db){
                    echo json_encode(["r" => "No changes were made to this account.", "a" => false]);
                    exit;
                }

                $sel = mysqli_query($conn, "SELECT * FROM `users` WHERE `user` = '$user' AND `id` != '$id'");

                if(mysqli_num_rows($sel) > 0){
                    echo json_encode(["r" => "Same username already exist. Try a different one instead.", "u" => false]);
                    exit;
                }

                $upd = mysqli_query($conn,
                                    "UPDATE `users` SET `user` = '$user',
                                    `pass` = '$pass', `first` = '$first', `mid` = '$mid', `last` = '$last', `dept` = '$dept', `status` = '$stat'
                                    WHERE `id` = '$id'");
                if($upd){
                    echo json_encode(["r" => "User account credentials updated successfully!", "a" => true]);
                    exit;
                }
            }
        }
    }

    if(isset($_POST["depts"])){
        $dept = $_POST["depts"];

        $dept = ucwords(strtolower($dept));

        $sel = mysqli_query($conn, "SELECT * FROM `depts` WHERE `dept` = '$dept' AND `status` = '0'");

        if(mysqli_num_rows($sel) > 0){
            $row = mysqli_fetch_assoc($sel);
            $id = $row["id"];

            echo json_encode(["r" => "This department is already existing", "h" => $id]);
            exit;
        }

        $ins = mysqli_query($conn, "INSERT INTO `depts` (`dept`) VALUES ('$dept')");

        if($ins){
            echo json_encode(["r" => "Department list updated."]);
            exit;
        }else{
            echo json_encode(["r" => "An error occured when deleting data."]);
            exit;
        }
    }

    if(isset($_POST["deldep"])){
        $dept = $_POST["deldep"];

        $ins = mysqli_query($conn, "UPDATE `depts` SET `status` = '1' WHERE `id` = '$dept'");

        if($ins){
            mysqli_query($conn, "UPDATE `users` SET `dept` = NULL WHERE `dept` = '$dept' AND `id` != '1'");

            echo json_encode(["r" => "The department has been deleted."]);
            exit;
        }else{
            echo json_encode(["r" => "An error occured when deleting data."]);
            exit;
        }
    }

    if(isset($_POST["save"])){
        $id = $_POST["save"]["id"];
        $dept = ucwords(strtolower($_POST["save"]["dept"]));

        $sel = mysqli_query($conn, "SELECT * FROM `depts` WHERE `id` = '$id'");
        $r = mysqli_fetch_assoc($sel);

        if($dept === $r["dept"]){
            echo json_encode(["r" => "No changes were made. Close this window or make changes.", "a" => false]);
            exit;
        }

        $sel1 = mysqli_query($conn, "SELECT * FROM `depts` WHERE `dept` = '$dept'");
        $r1 = mysqli_fetch_assoc($sel1);

        if(mysqli_num_rows($sel1) > 0){
            echo json_encode(["r" => "This department has been existing already and ready to use.", "a" => false]);
            exit;
        }

        $ins = mysqli_query($conn, "UPDATE `depts` SET `dept` = '$dept' WHERE `id` = '$id'");

        if($ins){
            echo json_encode(["r" => "The department has been updated to $dept", "a" => true]);
            exit;
        }else{
            echo json_encode(["r" => "An error occured when deleting data."]);
            exit;
        }
    }
?>