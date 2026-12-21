<link rel="stylesheet" href="resources/fonts/fonts.css" />
<link rel="stylesheet" href="resources/nav.css">
<link rel="stylesheet" href="resources/style.css">
<link rel="stylesheet" href="resources/forgot.css">
<link rel="stylesheet" href="resources/arch.css">
<link rel="stylesheet" href="resources/reps.css">
<link rel="shortcut icon" href="assets/logo.png" type="image/x-icon">

<script src="jquery/jquery.js"></script>
<script src="resources/nav.js"></script>
<script src="resources/forgot.js"></script>
<script src="resources/arch.js"></script>
<script src="resources/reps.js"></script>
<script src="resources/sy.js"></script>

<!-- SPI Resources -->
<link rel="stylesheet" href="/resources/spincome/style.css"/>
<link rel="stylesheet" href="/resources/spincome/content.css"/>
<script src="resources/spincome/script.js"></script>

<!-- Prev Enrolled Units Resources -->

<link rel="stylesheet" href="resources/enrolled/enrolled.css"/>
<link rel="stylesheet" href="resources/enrolled/set.css"/>
<link rel="stylesheet" href="resources/enrolled/a.css"/>
<link rel="stylesheet" href="resources/reqs/a.css"/>
<link rel="stylesheet" href="resources/reqs/b.css"/>
<link rel="stylesheet" href="resources/accs/a.css"/>
<link rel="stylesheet" href="resources/pne/a.css"/>
<link rel="stylesheet" href="resources/pne/b.css"/>
<link rel="stylesheet" href="resources/enrolled/b.css"/>
<link rel="stylesheet" href="resources/enrolled/c.css"/>
<!-- <link rel="stylesheet" href="resources/enrolled/d.css"/> -->
<script src="resources/enrolled/enrolled.js"></script>
<script src="resources/enrolled/a.js"></script>
<script src="resources/reqs/a.js"></script>
<script src="resources/reqs/b.js"></script>
<script src="resources/accs/a.js"></script>
<script src="resources/pne/a.js"></script>
<script src="resources/pne/b.js"></script>
<script src="resources/enrolled/b.js"></script>
<script src="resources/enrolled/c.js"></script>

<!-- Receipts and Expenditures -->

<link rel="stylesheet" href="resources/receipts/receipts.css">
<script src="resources/receipts/receipts.js"></script>

<!-- Forms -->

<link rel="stylesheet" href="resources/forms/forms.css">
<script src="resources/forms/forms.js"></script>

<!-- Account Setting -->

<link rel="stylesheet" href="resources/accs/accs.css">
<script src="resources/accs/accs.js"></script>


<!-- Response -->
<link rel="stylesheet" href="resources/response/login.css">
<link rel="stylesheet" href="resources/response/source.css">
<link rel="stylesheet" href="resources/response/budget.css">
<link rel="stylesheet" href="resources/response/forms.css">
<link rel="stylesheet" href="resources/response/exp.css">
<link rel="stylesheet" href="resources/response/reqs.css">
<link rel="stylesheet" href="resources/response/cpass.css">
<link rel="stylesheet" href="resources/response/accs.css">
<link rel="stylesheet" href="resources/response/dash.css">

<?php
    include(__DIR__ . "/db_conn.php");

    clearstatcache();

    if(isset($_GET["new"])){
        if($_GET["new"] === "true"){
            ?>
                <script>
                    $( function(){
                        rem("Welcome! Please update your credentials to proceed.")
                    });
                </script>
            <?php
        }
    }


    $sel = mysqli_query($conn, "SELECT `sy` FROM `sy` WHERE `status` = '3'");

    if(mysqli_num_rows($sel) > 0){
        $s = mysqli_fetch_assoc($sel);

        $_SESSION["syfil"] = $s["sy"];
    }else{
        $_SESSION["syfil"] = "0";
    }
?>

<div data-rem>
    <div>
        <span id="caption">
            This is a test reminder.
        </span>
        <span>
            x
        </span>
    </div>
</div>

<div data-alert>
    <div data-conf>
        <div data-title>
            <span id="icon">
                
            </span>
            <span id="title">
                Title here
            </span>
        </div>
        <div class="body">
            <span id="message">
                Long or short message will be displayed here.
                Maybe a warning or anything.
            </span>
        </div>
        <div class="action">
            <span>
                <span class="btn" id="adtl">
                    Back
                </span>
            </span>
            <span class="btn" id="left">
                Cancel
            </span>
            <span class="btn" id="right">
                Confirm
            </span>
        </div>
    </div>
</div>

<script>
    const savedSY = <?= json_encode($_SESSION['syfil'] ?? '') ?>;
</script>
