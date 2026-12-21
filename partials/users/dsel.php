<option value="0" selected disabled>Departments Option</option>

<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    $sel_src = "SELECT * FROM `depts` WHERE `status` = '0' AND `id` != '1'";
    $res = mysqli_query($conn, $sel_src);

    if(!isset($dept)){
        $dept = 0;
    }

    if ($res) {
        while ($drow = mysqli_fetch_assoc($res)) {

            $selected = ($drow["id"] == $dept) ? 'selected' : '';

            ?>
                <option value="<?= $drow["id"]; ?>" <?=$selected;?>>
                    <?= htmlspecialchars($drow["dept"]); ?>
                </option>
            <?php
        }
    }
?>