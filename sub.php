<?php
    include(__DIR__ . "/partials/db_conn.php");


    if(isset($_POST["xpn"])){

        $xpn = $_POST["xpn"];

        $select = "SELECT * FROM `uacs` WHERE `class` = '$xpn' ORDER BY `serv` ASC";
        $res = mysqli_query($conn, $select);

        if($res){
            while($rows = mysqli_fetch_assoc($res)){
                ?>
                    <option value="<?=$rows["id"]?>" data-id="<?=$rows["code"]?>">
                        <?=$rows["serv"]?>
                    </option>
                <?php
            }
        }
    }
?>