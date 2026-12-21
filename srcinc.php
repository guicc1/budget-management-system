<option value="0" disabled selected>
    Select Income Source
</option>

<?php
    include(__DIR__ . "/partials/db_conn.php");

    if(isset($_POST["srcinc"])){
        if(!empty($_POST["srcinc"])){
            $src = $_POST["srcinc"];

            $select = "SELECT * FROM `income_src` WHERE `fund_src` = '$src' ORDER BY `title` ASC";
            $res = mysqli_query($conn, $select);

            if($res){
                if(mysqli_num_rows($res) > 0){
                    while($row = mysqli_fetch_assoc($res)){
                        $id = $row["id"];
                        $title = $row["title"];

                        ?>
                            <option value="<?=$id?>">
                                <?=$title?>
                            </option>
                        <?php
                    }
                }
            }
        }
    }
?>