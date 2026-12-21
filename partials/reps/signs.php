<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    $sel = mysqli_query($conn, 
                    "SELECT *,
                        CASE
                        WHEN `a` = '1' THEN 'Prepared by'
                        WHEN `b` = '1' THEN 'Certified Correct'
                        WHEN `c` = '1' THEN 'Recommending Approval'
                        WHEN `d` = '1' THEN 'Approved by'
                        ELSE 'Unassigned'
                        END AS `tag`
                    FROM `sign`
                    ORDER BY `tag` ASC");
    if(mysqli_num_rows($sel) > 0){
        while($r = mysqli_fetch_assoc($sel)){
            ?>
                <tr id="<?=$r["id"]?>">
                    <td>
                        <?=$r["name"]?>
                    </td>
                    <td>
                        <?=$r["pos"]?>
                    </td>
                    <td>
                        <?=$r["tag"]?>
                    </td>
                    <td>
                        <button id="<?=$r["id"]?>" data-n="<?=$r["name"]?>" title="Edit">
                            <img src="../../assets/pencil.png" title="Edit">
                        </button>
                        <button id="<?=$r["id"]?>" data-n="<?=$r["name"]?>" title="Remove">
                            <img src="../../assets/trash.png" title="Remove">
                        </button>
                    </td>
                </tr>
            <?php
        }
    }else{
        ?>
            <tr data-no>
                <td colspan="5">
                    No data to show
                </td>
            </tr>
        <?php
    }
?>