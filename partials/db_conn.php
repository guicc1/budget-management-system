<?php
    
    // $sname= "place your db server name here";
    // $uname= "place your db username here";
    // $password = "place your db password here";
    // $db_name = "place your db name here";

    $conn = mysqli_connect($sname, $uname, $password, $db_name);

    if (!$conn) {
        echo "Connection failed!";
    }

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    date_default_timezone_set("Asia/Manila");
?>