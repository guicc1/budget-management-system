<?php
    include(__DIR__ . "/partials/db_conn.php");

    $reqs1 = mysqli_query($conn, "SELECT * FROM `reqs` WHERE `status` = 0");

    if(mysqli_num_rows($reqs1) > 0){
        while($count = mysqli_fetch_assoc($reqs1)){
            ?>
                <p>
                    <?php echo date("Y-m-d h:i:s A", strtotime($count["req_date"]));?>
                </p>
                <p>
                    <a href="requests.php?view=<?=$count["id"]?>">
                        <img src="assets/see.png">
                    </a>
                </p>
            <?php
        }
    }else{
        ?>
            <p>
                Nothing to see here
            </p>

            <script>
                $( function(){
                    let data = $("div.main-content.dash-main > div > div.top > div > span:nth-child(2)");
                    data.css({"column-gap" : "0"});
                });
            </script>
        <?php
    }
?>