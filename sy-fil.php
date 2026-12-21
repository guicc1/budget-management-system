<?php
    include(__DIR__ . "/partials/db_conn.php");


    if(isset($_POST["sy"])){

        $sy = $_POST["sy"];

        $sel = mysqli_query($conn, "SELECT `sy` FROM `sy` WHERE `sy` = '$sy'");

        if(mysqli_num_rows($sel)){
            mysqli_query($conn, "UPDATE `sy` SET `status` = '0' WHERE `status` = '3'");

            $upd = mysqli_query($conn, "UPDATE `sy` SET `status` = '3' WHERE `sy` = '$sy' AND `status` = '0'");

            if($upd){
                $sel1 = mysqli_query($conn, "SELECT `sy` FROM `sy` WHERE `sy` = '$sy'");
                $s = mysqli_fetch_assoc($sel1);

                $_SESSION["syfil"] = $s["sy"];
            }
        }
    }
?>