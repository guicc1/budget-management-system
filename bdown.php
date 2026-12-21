<?php 
    include(__DIR__ . "/partials/db_conn.php");

    if(isset($_POST["bdown"])){
        $bdown = json_decode($_POST["bdown"], true);

        if(!empty($bdown)){
            $cont = $bdown["cont"];
            $id = $bdown["id"];

            $update = "UPDATE `receipts` SET `bdown`='$cont' WHERE `id`='$id'";
            $res = mysqli_query($conn, $update);

            if($res){
                echo json_encode(["r" => "Breakdown for $id has been updated."]);
                exit;
            }
        }
    }
?>