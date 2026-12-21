<?php
    include(__DIR__ . "/partials/db_conn.php");

    $sel = "SELECT `id`, `bdown` FROM `receipts` WHERE `status` = '0'";
    $res = mysqli_query($conn, $sel);

    if($res){
        if(mysqli_num_rows($res) > 0){
            while($row = mysqli_fetch_assoc($res)){
                ?>
                    <textarea name="bdown" data-id="<?=$row["id"]?>" placeholder="Enter breakdown here..."><?=htmlspecialchars(trim($row["bdown"]));?></textarea>
                <?php
            }
        }
    }
?>

<p>
    <button type="button">Close</button>
    <input type="submit" name="update" value="Update">
</p>