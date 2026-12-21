<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    if(isset($_POST["subid"], $_POST["code"], $_POST["serv"])){

        $id = $_POST["subid"];
        $code = ucwords(strtolower($_POST["code"]));
        $serv = ucwords(strtolower($_POST["serv"]));
        $class = "";

        $sel1 = mysqli_query($conn, "SELECT `class` FROM `uacs` WHERE `id` = '$id'");
        
        if($sel1){
            $p = mysqli_fetch_assoc($sel1);
            $class = $p["class"];
        }

        $sel = mysqli_query($conn, "SELECT * FROM `uacs` WHERE `class` = '$class' AND (`code` = '$code' OR `serv` = '$serv') AND `id` != '$id'");

        if(mysqli_num_rows($sel) > 0){
            echo json_encode(["r" => "No update made. Maybe code or name exists or no changes made.", "a" => false]);
            exit;
        }

        $upd = mysqli_query($conn, "UPDATE `uacs` SET `code` = '$code', `serv` = '$serv' WHERE `id` = $id");

        if($upd){
            echo json_encode(["r" => "Sub-class $serv successfully updated"]);
            exit;
        }else{
            echo json_encode(["r" => "Sub-class $serv update failed"]);
            exit;
        }
    }

    if(isset($_POST["addsub"], $_POST["clsid"])){
        $addsub = $_POST["addsub"];

        $clsid = $_POST["clsid"];
        $code = ucwords(strtolower($addsub["code"]));
        $serv = ucwords(strtolower($addsub["serv"]));

        $sel = mysqli_query($conn, "SELECT * FROM `uacs` WHERE `class` = '$clsid' AND (`code` = '$code' OR `serv` = '$serv')");

        if(mysqli_num_rows($sel) > 0){
            echo json_encode(["r" => "This sub-class is already existing on the same expense class and ready to use.", "a" => false]);
            exit;
        }

        $ins = mysqli_query($conn, "INSERT INTO `uacs` (`class`, `code`, `serv`)  VALUES ('$clsid', '$code', '$serv')");

        if($ins){
            echo json_encode(["r" => "Sub-class $code - $serv has been added"]);
            exit;
        }else{
            echo json_encode(["r" => "An error occured. Contact administrator or technical support."]);
            exit;
        }
    }

    if(isset($_POST["bgt"], $_POST["bgtid"])){

        $bgt = $_POST["bgt"];
        $id = $_POST["bgtid"];

        $sel = mysqli_query($conn, "SELECT * FROM `bgt_class` WHERE `class` = '$bgt' AND `id` != '$id'");
        
        if(mysqli_num_rows($sel)){
            echo json_encode(["r" => "A budget class named $bgt already exist and ready to use.", "a" => false]);
            exit;
        }

        $upd = mysqli_query($conn, "UPDATE `bgt_class` SET `class` = '$bgt' WHERE `id` = $id");

        if($upd){
            echo json_encode(["r" => "Budget class $bgt successfully updated"]);
            exit;
        }else{
            echo json_encode(["r" => "Budget class $bgt update failed"]);
            exit;
        }
    }

    if(isset($_POST["addbgt"])){

        $bgt = $_POST["addbgt"]["bgt"];

        $sel = mysqli_query($conn, "SELECT * FROM `bgt_class` WHERE `class` = '$bgt'");
        
        if(mysqli_num_rows($sel)){
            echo json_encode(["r" => "A budget class named $bgt already exist and ready to use.", "a" => false]);
            exit;
        }

        $upd = mysqli_query($conn, "INSERT INTO `bgt_class` (`class`) VALUES ('$bgt')");

        if($upd){
            echo json_encode(["r" => "Budget class $bgt successfully added"]);
            exit;
        }else{
            echo json_encode(["r" => "An error occured. Contact administrator or technical support."]);
            exit;
        }
    }

    if(isset($_POST["delsub"])){
        $id = $_POST["delsub"];

        $delsub = mysqli_query($conn, "DELETE a, b FROM `uacs` a LEFT JOIN `receipts` b ON a.id = b.uacs WHERE a.id = '$id'");

        if($delsub){
            echo json_encode(["r" => "Sub-class deleted successfully"]);
            exit;
        }else{
            echo json_encode(["r" => "An error occured. Contact administrator or technical support."]);
            exit;
        }
    }

    if(isset($_POST["delbgt"])){
        $id = $_POST["delbgt"];

        $delsub = mysqli_query($conn, "DELETE a, b FROM `bgt_class` a LEFT JOIN `receipts` b ON a.id = b.bgt_class WHERE a.id = '$id'");

        if($delsub){
            echo json_encode(["r" => "Budget class deleted successfully."]);
            exit;
        }else{
            echo json_encode(["r" => "An error occured. Contact administrator or technical support."]);
            exit;
        }
    }
?>