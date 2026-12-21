<option value="0" disabled selected>
    Select School Year
</option>

<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    $select = "SELECT * FROM `sy` WHERE `status` IN ('0', '3')";

    $res = mysqli_query($conn, $select);

    if($res){
        if(mysqli_num_rows($res) > 0){
            while ($row = mysqli_fetch_assoc($res)) {
                $src = $row["sy"];
                $selected = ($row["status"] == '3') ? 'selected' : '';
                ?>
                    <option value="<?= $src ?>" <?= $selected ?>>
                        <?= $src ?>
                    </option>
                <?php
            }
        }
    }
?>