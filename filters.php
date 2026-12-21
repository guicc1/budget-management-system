<?php
    include(__DIR__ . "/partials/db_conn.php");

    if(isset($_SESSION["syfil"])){
        $sy = $_SESSION["syfil"];
    }else{
        $sy = date("Y") - 1 . "-" . date("Y");
    }

    if(isset($_POST["src"], $_POST["cls"], $_POST["xpn"])){
        
        $src = $_POST["src"];
        $cls = $_POST["cls"];
        $xpn = $_POST["xpn"];

        if($src !== "" || $cls !== "" || $xpn !== ""){

            if($src !== "0" && $cls === "0" && $xpn === "0"){
                $select = "SELECT *, a.id AS `rid`, c.class AS `xpn`, e.class AS `bgt` FROM `receipts` a
                            INNER JOIN `fund_src` b ON a.fund_src = b.id
                            INNER JOIN `xpn_class` c ON a.xpn_class = c.id
                            INNER JOIN `uacs` d ON a.uacs = d.id
                            INNER JOIN `bgt_class` e ON a.bgt_class = e.id
                            WHERE a.fund_src = '$src' AND a.status = '0' AND `sy` = '$sy'
                            ORDER BY a.id DESC, a.sy DESC";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0){
                        while($rows = mysqli_fetch_assoc($result)){
                            ?>
                                <tr>
                                    <td><?=$rows["rid"]?></td>
                                    <td><?=$rows["sy"]?></td>
                                    <td><?=$rows["src"]?></td>
                                    <td><?=$rows["campus"]?></td>
                                    <td><?=$rows["xpn"]?></td>
                                    <td><?=$rows["serv"]?></td>
                                    <td><?=$rows["code"]?></td>
                                    <td><?=$rows["bgt"]?></td>
                                    <td><?=number_format($rows["total"], 2)?></td>
                                    <td><?=date("n/j/Y h:i:s A", strtotime($rows["added"]))?></td>
                                    <td>
                                        <button id="edit" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/see.png" title="View Breakdown">
                                        </button>
                                        <button id="del" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/archive.png" title="Archive">
                                        </button>
                                    </td>
                                </tr>
                            <?php
                        }
                    }else{
                        ?>
                            <tr>
                                <td colspan="11" style="text-align: center"> No data available.</td>
                            </tr>
                        <?php
                    }
                }
            }else if($src === "0" && $cls !== "0" && $xpn === "0"){
                $select = "SELECT *, a.id AS `rid`, c.class AS `xpn`, e.class AS `bgt` FROM `receipts` a
                            INNER JOIN `fund_src` b ON a.fund_src = b.id
                            INNER JOIN `xpn_class` c ON a.xpn_class = c.id
                            INNER JOIN `uacs` d ON a.uacs = d.id
                            INNER JOIN `bgt_class` e ON a.bgt_class = e.id
                            WHERE a.bgt_class = '$cls' AND a.status = '0' AND `sy` = '$sy'
                            ORDER BY a.id DESC, a.sy DESC";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0){
                        while($rows = mysqli_fetch_assoc($result)){
                            ?>
                                <tr>
                                    <td><?=$rows["rid"]?></td>
                                    <td><?=$rows["sy"]?></td>
                                    <td><?=$rows["src"]?></td>
                                    <td><?=$rows["campus"]?></td>
                                    <td><?=$rows["xpn"]?></td>
                                    <td><?=$rows["serv"]?></td>
                                    <td><?=$rows["code"]?></td>
                                    <td><?=$rows["bgt"]?></td>
                                    <td><?=number_format($rows["total"], 2)?></td>
                                    <td><?=date("n/j/Y h:i:s A", strtotime($rows["added"]))?></td>
                                    <td>
                                        <button id="edit" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/see.png" title="View Breakdown">
                                        </button>
                                        <button id="del" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/archive.png" title="Archive">
                                        </button>
                                    </td>
                                </tr>
                            <?php
                        }
                    }else{
                        ?>
                            <tr>
                                <td colspan="11" style="text-align: center"> No data available.</td>
                            </tr>
                        <?php
                    }
                }
            }else if($src === "0" && $cls === "0" && $xpn !== "0"){
                $select = "SELECT *, a.id AS `rid`, c.class AS `xpn`, e.class AS `bgt` FROM `receipts` a
                            INNER JOIN `fund_src` b ON a.fund_src = b.id
                            INNER JOIN `xpn_class` c ON a.xpn_class = c.id
                            INNER JOIN `uacs` d ON a.uacs = d.id
                            INNER JOIN `bgt_class` e ON a.bgt_class = e.id
                            WHERE a.xpn_class = '$xpn' AND a.status = '0' AND `sy` = '$sy'
                            ORDER BY a.id DESC, a.sy DESC";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0){
                        while($rows = mysqli_fetch_assoc($result)){
                            ?>
                                <tr>
                                    <td><?=$rows["rid"]?></td>
                                    <td><?=$rows["sy"]?></td>
                                    <td><?=$rows["src"]?></td>
                                    <td><?=$rows["campus"]?></td>
                                    <td><?=$rows["xpn"]?></td>
                                    <td><?=$rows["serv"]?></td>
                                    <td><?=$rows["code"]?></td>
                                    <td><?=$rows["bgt"]?></td>
                                    <td><?=number_format($rows["total"], 2)?></td>
                                    <td><?=date("n/j/Y h:i:s A", strtotime($rows["added"]))?></td>
                                    <td>
                                        <button id="edit" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/see.png" title="View Breakdown">
                                        </button>
                                        <button id="del" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/archive.png" title="Archive">
                                        </button>
                                    </td>
                                </tr>
                            <?php
                        }
                    }else{
                        ?>
                            <tr>
                                <td colspan="11" style="text-align: center"> No data available.</td>
                            </tr>
                        <?php
                    }
                }
            }else if($src !== "0" && $cls !== "0" && $xpn === "0"){
                $select = "SELECT *, a.id AS `rid`, c.class AS `xpn`, e.class AS `bgt` FROM `receipts` a
                            INNER JOIN `fund_src` b ON a.fund_src = b.id
                            INNER JOIN `xpn_class` c ON a.xpn_class = c.id
                            INNER JOIN `uacs` d ON a.uacs = d.id
                            INNER JOIN `bgt_class` e ON a.bgt_class = e.id
                            WHERE a.fund_src = '$src' AND a.bgt_class = '$cls' AND a.status = '0' 
                            AND `sy` = '$sy'
                            ORDER BY a.id DESC, a.sy DESC";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0){
                        while($rows = mysqli_fetch_assoc($result)){
                            ?>
                                <tr>
                                    <td><?=$rows["rid"]?></td>
                                    <td><?=$rows["sy"]?></td>
                                    <td><?=$rows["src"]?></td>
                                    <td><?=$rows["campus"]?></td>
                                    <td><?=$rows["xpn"]?></td>
                                    <td><?=$rows["serv"]?></td>
                                    <td><?=$rows["code"]?></td>
                                    <td><?=$rows["bgt"]?></td>
                                    <td><?=number_format($rows["total"], 2)?></td>
                                    <td><?=date("n/j/Y h:i:s A", strtotime($rows["added"]))?></td>
                                    <td>
                                        <button id="edit" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/see.png" title="View Breakdown">
                                        </button>
                                        <button id="del" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/archive.png" title="Archive">
                                        </button>
                                    </td>
                                </tr>
                            <?php
                        }
                    }else{
                        ?>
                            <tr>
                                <td colspan="11" style="text-align: center"> No data available.</td>
                            </tr>
                        <?php
                    }
                }
            }else if($src !== "0" && $cls === "0" && $xpn !== "0"){
                $select = "SELECT *, a.id AS `rid`, c.class AS `xpn`, e.class AS `bgt` FROM `receipts` a
                            INNER JOIN `fund_src` b ON a.fund_src = b.id
                            INNER JOIN `xpn_class` c ON a.xpn_class = c.id
                            INNER JOIN `uacs` d ON a.uacs = d.id
                            INNER JOIN `bgt_class` e ON a.bgt_class = e.id
                            WHERE a.xpn_class = '$xpn' AND a.fund_src = '$src' AND a.status = '0'
                            AND `sy` = '$sy'
                            ORDER BY a.id DESC, a.sy DESC";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0){
                        while($rows = mysqli_fetch_assoc($result)){
                            ?>
                                <tr>
                                    <td><?=$rows["rid"]?></td>
                                    <td><?=$rows["sy"]?></td>
                                    <td><?=$rows["src"]?></td>
                                    <td><?=$rows["campus"]?></td>
                                    <td><?=$rows["xpn"]?></td>
                                    <td><?=$rows["serv"]?></td>
                                    <td><?=$rows["code"]?></td>
                                    <td><?=$rows["bgt"]?></td>
                                    <td><?=number_format($rows["total"], 2)?></td>
                                    <td><?=date("n/j/Y h:i:s A", strtotime($rows["added"]))?></td>
                                    <td>
                                        <button id="edit" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/see.png" title="View Breakdown">
                                        </button>
                                        <button id="del" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/archive.png" title="Archive">
                                        </button>
                                    </td>
                                </tr>
                            <?php
                        }
                    }else{
                        ?>
                            <tr>
                                <td colspan="11" style="text-align: center"> No data available.</td>
                            </tr>
                        <?php
                    }
                }
            }else if($src === "0" && $cls !== "0" && $xpn !== "0"){
                $select = "SELECT *, a.id AS `rid`, c.class AS `xpn`, e.class AS `bgt` FROM `receipts` a
                            INNER JOIN `fund_src` b ON a.fund_src = b.id
                            INNER JOIN `xpn_class` c ON a.xpn_class = c.id
                            INNER JOIN `uacs` d ON a.uacs = d.id
                            INNER JOIN `bgt_class` e ON a.bgt_class = e.id
                            WHERE a.xpn_class = '$xpn' AND a.bgt_class = '$cls' AND a.status = '0'
                            AND `sy` = '$sy'
                            ORDER BY a.id DESC, a.sy DESC";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0){
                        while($rows = mysqli_fetch_assoc($result)){
                            ?>
                                <tr>
                                    <td><?=$rows["rid"]?></td>
                                    <td><?=$rows["sy"]?></td>
                                    <td><?=$rows["src"]?></td>
                                    <td><?=$rows["campus"]?></td>
                                    <td><?=$rows["xpn"]?></td>
                                    <td><?=$rows["serv"]?></td>
                                    <td><?=$rows["code"]?></td>
                                    <td><?=$rows["bgt"]?></td>
                                    <td><?=number_format($rows["total"], 2)?></td>
                                    <td><?=date("n/j/Y h:i:s A", strtotime($rows["added"]))?></td>
                                    <td>
                                        <button id="edit" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/see.png" title="View Breakdown">
                                        </button>
                                        <button id="del" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/archive.png" title="Archive">
                                        </button>
                                    </td>
                                </tr>
                            <?php
                        }
                    }else{
                        ?>
                            <tr>
                                <td colspan="11" style="text-align: center"> No data available.</td>
                            </tr>
                        <?php
                    }
                }
            }else if($src !== "0" && $cls !== "0" && $xpn !== "0"){
                $select = "SELECT *, a.id AS `rid`, c.class AS `xpn`, e.class AS `bgt` FROM `receipts` a
                            INNER JOIN `fund_src` b ON a.fund_src = b.id
                            INNER JOIN `xpn_class` c ON a.xpn_class = c.id
                            INNER JOIN `uacs` d ON a.uacs = d.id
                            INNER JOIN `bgt_class` e ON a.bgt_class = e.id
                            WHERE a.xpn_class = '$xpn' AND a.bgt_class = '$cls' AND a.fund_src = '$src' AND a.status = '0' AND `sy` = '$sy'
                            ORDER BY a.id DESC, a.sy DESC";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0){
                        while($rows = mysqli_fetch_assoc($result)){
                            ?>
                                <tr>
                                    <td><?=$rows["rid"]?></td>
                                    <td><?=$rows["sy"]?></td>
                                    <td><?=$rows["src"]?></td>
                                    <td><?=$rows["campus"]?></td>
                                    <td><?=$rows["xpn"]?></td>
                                    <td><?=$rows["serv"]?></td>
                                    <td><?=$rows["code"]?></td>
                                    <td><?=$rows["bgt"]?></td>
                                    <td><?=number_format($rows["total"], 2)?></td>
                                    <td><?=date("n/j/Y h:i:s A", strtotime($rows["added"]))?></td>
                                    <td>
                                        <button id="edit" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/see.png" title="View Breakdown">
                                        </button>
                                        <button id="del" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/archive.png" title="Archive">
                                        </button>
                                    </td>
                                </tr>
                            <?php
                        }
                    }else{
                        ?>
                            <tr>
                                <td colspan="11" style="text-align: center"> No data available.</td>
                            </tr>
                        <?php
                    }
                }
            }else{
                $select = "SELECT *, a.id AS `rid`, c.class AS `xpn`, e.class AS `bgt` FROM `receipts` a
                    INNER JOIN `fund_src` b ON a.fund_src = b.id
                    INNER JOIN `xpn_class` c ON a.xpn_class = c.id
                    INNER JOIN `uacs` d ON a.uacs = d.id
                    INNER JOIN `bgt_class` e ON a.bgt_class = e.id
                    WHERE a.status = '0' AND `sy` = '$sy'
                    ORDER BY a.id DESC, a.sy DESC";
                $result = mysqli_query($conn, $select);

                if($result){
                    if(mysqli_num_rows($result) > 0){
                        while($rows = mysqli_fetch_assoc($result)){
                            ?>
                                <tr>
                                    <td><?=$rows["rid"]?></td>
                                    <td><?=$rows["sy"]?></td>
                                    <td><?=$rows["src"]?></td>
                                    <td><?=$rows["campus"]?></td>
                                    <td><?=$rows["xpn"]?></td>
                                    <td><?=$rows["serv"]?></td>
                                    <td><?=$rows["code"]?></td>
                                    <td><?=$rows["bgt"]?></td>
                                    <td><?=number_format($rows["total"], 2)?></td>
                                    <td><?=date("n/j/Y h:i:s A", strtotime($rows["added"]))?></td>
                                    <td>
                                        <button id="edit" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/see.png" title="View Breakdown">
                                        </button>
                                        <button id="del" data-id="<?=$rows["rid"]?>">
                                            <img src="assets/archive.png" title="Archive">
                                        </button>
                                    </td>
                                </tr>
                            <?php
                        }
                    }else{
                        ?>
                            <tr>
                                <td colspan="11" style="text-align: center"> No data available.</td>
                            </tr>
                        <?php
                    }
                }
            }
        }
    }else{
        $select = "SELECT *, a.id AS `rid`, c.class AS `xpn`, e.class AS `bgt` FROM `receipts` a
                    INNER JOIN `fund_src` b ON a.fund_src = b.id
                    INNER JOIN `xpn_class` c ON a.xpn_class = c.id
                    INNER JOIN `uacs` d ON a.uacs = d.id
                    INNER JOIN `bgt_class` e ON a.bgt_class = e.id
                    WHERE a.status = '0' AND `sy` = '$sy'
                    ORDER BY a.id DESC, a.sy DESC";
        $result = mysqli_query($conn, $select);

        if($result){
            if(mysqli_num_rows($result) > 0){
                while($rows = mysqli_fetch_assoc($result)){
                    ?>
                        <tr>
                            <td><?=$rows["rid"]?></td>
                            <td><?=$rows["sy"]?></td>
                            <td><?=$rows["src"]?></td>
                            <td><?=$rows["campus"]?></td>
                            <td><?=$rows["xpn"]?></td>
                            <td><?=$rows["serv"]?></td>
                            <td><?=$rows["code"]?></td>
                            <td><?=$rows["bgt"]?></td>
                            <td><?=number_format($rows["total"], 2)?></td>
                            <td><?=date("n/j/Y h:i:s A", strtotime($rows["added"]))?></td>
                            <td>
                                <button id="edit" data-id="<?=$rows["rid"]?>">
                                    <img src="assets/see.png" title="View Breakdown">
                                </button>
                                <button id="del" data-id="<?=$rows["rid"]?>">
                                    <img src="assets/archive.png" title="Archive">
                                </button>
                            </td>
                        </tr>
                    <?php
                }
            }else{
                ?>
                    <tr>
                        <td colspan="11" style="text-align: center"> No data available.</td>
                    </tr>
                <?php
            }
        }
    }
?>