<?php
    if(!isset($_SESSION["logid"])){
        header("Location: index.php?login=false");
        exit;
    }
?>