<div data-dets data-new>
    <div data-det-cont>
        <?php
            if(isset($_SESSION["level"])){
                if($_SESSION["level"] === "1"){
                    return;
                }else{
                    include("new-dets.php");
                }
            }
        ?>
    </div>
</div>