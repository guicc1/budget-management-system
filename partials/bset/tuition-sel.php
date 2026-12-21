<?php
    include( __DIR__ . "/../../partials/db_conn.php");

    $sel = "SELECT * FROM `sem`";
    $res = mysqli_query($conn, $sel);

    if($res){
        if(mysqli_num_rows($res) > 0){
            ?>

            <option value="0" disabled selected>
                Select a semester
            </option>
            
            <?php
            while($row = mysqli_fetch_assoc($res)){
                ?>
                    <option value="<?=$row["id"]?>">
                        <?=$row["sem"]?>
                    </option>
                <?php
            }
        }
    }
?>
