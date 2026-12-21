<?php
    include("partials/db_conn.php");

    $sel = mysqli_query($conn, "SELECT
                        COALESCE((c.total_f + t.total_tuition) - less, 0) AS total_inc,
                        COALESCE(c.total_f + t.total_tuition, 0) AS `init`,
                        t1.less AS `less`
                    FROM
                        (SELECT COALESCE(SUM(amt), 0) AS total_budgets FROM budgets) b,
                        (SELECT COALESCE(SUM(amt), 0) AS total_f FROM budgets WHERE `fund_src` = '1') c,
                        (SELECT COALESCE(SUM(`amt`) - (SUM(`amt`) * 0.3) - ((SUM(`amt`) - (SUM(`amt`) * 0.3)) * 0.1), 0) AS total_tuition FROM tuition) t,
                        (SELECT COALESCE((SUM(amt) * 0.30), 0) AS less FROM tuition) t1");
    
    $row = mysqli_fetch_assoc($sel);
?>

<sub>
    <?=
        "<b> Fund 164 </b> : ₱" . number_format($row["init"], 2);
    ?>
</sub>
<sub>
    <?=
        "<b> Less 30% </b> : ₱" . number_format($row["less"], 2);
    ?>
</sub>
<sub>
    Hide
</sub>