<?php
    include( __DIR__ . "/../../partials/db_conn.php");

    $select = "SELECT * FROM `fund_src`";
    $res = mysqli_query($conn, $select);

    if($res){
        if(mysqli_num_rows($res) > 0){
            while($row = mysqli_fetch_assoc($res)){
                $id = $row["id"];
                $src = $row["src"];

                ?>
                    <option value="<?=$id?>">
                        <?=$src?>
                    </option>
                <?php
            }
        }
    }
?>