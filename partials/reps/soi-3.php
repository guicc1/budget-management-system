<table>
    <thead>
        <th>Fund Source</th>
        <th>Income Source</th>
        <th>1st Sem</th>
        <th>2nd Sem</th>
        <th>Mid Year</th>
    </thead>
    <tbody>
        <?php
            if(isset($_SESSION["sy"])){
                $sy = $_SESSION["sy"];
            }else{
                $sy = date("Y") - 1 . " " . date("Y");
            }

            $select = "SELECT *, a.income_src AS inc_src,
                            a.sy,
                            MAX(a.added) AS added,
                            a.id AS pid,

                            MAX(CASE WHEN a.sem = 1 THEN a.amt END) AS `1st`,
                            MAX(CASE WHEN a.sem = 2 THEN a.amt END) AS `2nd`,
                            MAX(CASE WHEN a.sem = 3 THEN a.amt END) AS `mid`

                        FROM budgets a
                        INNER JOIN fund_src b ON a.fund_src = b.id
                        INNER JOIN income_src c ON a.income_src = c.id
                        WHERE a.sy = '$sy'
                        GROUP BY a.income_src, a.sy
                        ORDER BY a.fund_src ASC, a.sy DESC";

            $res = mysqli_query($conn, $select);

            if($res){
                if(mysqli_num_rows($res) > 0){
                    while($rows = mysqli_fetch_assoc($res)){
                        ?>
                            <tr>
                                <td><?=$rows["src"]?></td>
                                <td><?=$rows["title"]?></td>
                                <td><?=number_format($rows["1st"], 2)?></td>
                                <td><?=number_format($rows["2nd"], 2)?></td>
                                <td><?=number_format($rows["mid"], 2)?></td>
                            </tr>
                        <?php
                    }
                }else{
                    ?>
                        <tr>
                            <td colspan="8">
                                No data available
                            </td>
                        </tr>
                    <?php
                }
            }
        ?>
    </tbody>
</table>