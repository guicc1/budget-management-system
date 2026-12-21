<!DOCTYPE html>

<?php
	include_once("partials/db_conn.php");

	if(isset($_SESSION["level"])){
		if($_SESSION["level"] !== "1"){
			header("Location: requests.php");
			exit;
		}
	}

	if(isset($_SESSION["logid"])){
        $user = $_SESSION["logid"];

        $select = mysqli_query($conn, "SELECT * FROM `users` WHERE `user` = '$user'");

        if(mysqli_num_rows($select) > 0){
            $row = mysqli_fetch_assoc($select);

            if($row["status"] === "0"){
                header("Location: account.php?new=true");
                exit;
            }else if($row["status"] === "2"){
                header("Location: partials/logout.php");
                exit;
            }
        }
    }else{
		header("Location: index.php?login=false");
		exit;
	}
?>

<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
		<title>Report for S.Y. <?=$_SESSION["sy"]?></title>

        <style>
            <?php
                echo file_get_contents(__DIR__ . "/resources/style.css");
                echo file_get_contents(__DIR__ . "/resources/spincome/style.css");
                echo file_get_contents(__DIR__ . "/resources/spincome/content.css");
                echo file_get_contents(__DIR__ . "/resources/arch.css");
                echo file_get_contents(__DIR__ . "/resources/reps.css");
            ?>

            @page { size: A4; margin: 7mm; }
            @media print {
            .no-print { display: none !important; }

            body { margin: 0; background-color: white;}

            table { 
                width: 100%;
                border-collapse: collapse;
                page-break-inside: auto;
            }

            thead {
                display: table-header-group;
            }

            tfoot { 
                display: table-footer-group;
            }

            tr { 
                page-break-inside: avoid;
                break-inside: avoid-page;
            }

            tbody { 
                display: table-row-group;
            }

            div.main-content.rep {
                > div.header-content.rep {
                    > div{
                        border: 0 !important;
                        
                    }

                    > div::-webkit-scrollbar{
                        opacity: 0;
                        width: 0;
                        height: 0;
                    }

                    > div::-webkit-scrollbar-thumb{
                        all: unset;
                    }
                }
            }

            .main-content.arc.rep,
            .header-content.arc.rep,
            .main-content.arc.rep > div,
            .header-content.arc.rep > div {
                overflow: visible !important;
                height: auto !important;
                max-height: none !important;
            }

            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            }

            div.main-content.rep {
                > div.header-content.rep {

                    > div[data-sign]{
                        display: grid;
                        grid-template: repeat(2, minmax(0, .1fr)) / repeat(2, minmax(0, 1fr));
                        border: 0;
                        column-gap: 1rem;
                        margin-top: 4rem;
                        padding: 0;

                        > div{
                            white-space: nowrap;

                            > strong{
                                > sup{
                                    font-size: .65rem;
                                }
                            }

                            > u{
                                font-size: .75rem;
                            }

                            > sup{
                                font-size: .65rem;
                            }
                        }
                    }
                }
            }
        </style>
	</head>
    <body>
		<div class="container arc" style="grid-template: none">
			<div class="main-content arc rep">
				<div class="header-content arc rep">
                    <div>
                        <?php
                            include("partials/reps/reps.php");
                        ?>
                    </div>
                    <?php
                        $sign = mysqli_query($conn, "SELECT * FROM `sign`");

                        if(mysqli_num_rows($sign) > 0){
                            ?>
                                <div data-sign>
                                    <div data-aa>
                                        <strong>
                                            <sup>
                                                Prepared by:
                                            </sup>
                                        </strong>
                                        <?php
                                            $p = mysqli_query($conn, "SELECT * FROM `sign` WHERE `a` = '1'");

                                            if(mysqli_num_rows($p)){
                                                while($ap = mysqli_fetch_assoc($p)){
                                                    ?>
                                                        <u>
                                                            <p>
                                                                <?= strtoupper(trim($ap["name"])) ?>
                                                            </p>
                                                        </u>
                                                        <sup>
                                                            <?= ucwords(trim($ap["pos"])) ?>
                                                        </sup>
                                                    <?php
                                                }
                                            }
                                        ?>
                                    </div>
                                    <div data-ab>
                                        <strong>
                                            <sup>
                                                Certified Correct:
                                            </sup>
                                        </strong>
                                        <?php
                                            $p = mysqli_query($conn, "SELECT * FROM `sign` WHERE `b` = '1'");

                                            if(mysqli_num_rows($p)){
                                                while($ap = mysqli_fetch_assoc($p)){
                                                    ?>
                                                        <u>
                                                            <p>
                                                                <?= strtoupper(trim($ap["name"])) ?>
                                                            </p>
                                                        </u>
                                                        <sup>
                                                            <?= ucwords(trim($ap["pos"])) ?>
                                                        </sup>
                                                    <?php
                                                }
                                            }
                                        ?>
                                    </div>
                                    <div data-ac>
                                        <strong>
                                            <sup>
                                                Recommending Approval:
                                            </sup>
                                        </strong>
                                        <?php
                                            $p = mysqli_query($conn, "SELECT * FROM `sign` WHERE `c` = '1'");

                                            if(mysqli_num_rows($p)){
                                                while($ap = mysqli_fetch_assoc($p)){
                                                    ?>
                                                        <u>
                                                            <p>
                                                                <?= strtoupper(trim($ap["name"])) ?>
                                                            </p>
                                                        </u>
                                                        <sup>
                                                            <?= ucwords(trim($ap["pos"])) ?>
                                                        </sup>
                                                    <?php
                                                }
                                            }
                                        ?>
                                    </div>

                                    <div data-ad>
                                        <strong>
                                            <sup>
                                                Approved by:
                                            </sup>
                                        </strong>
                                        <?php
                                            $p = mysqli_query($conn, "SELECT * FROM `sign` WHERE `d` = '1'");

                                            if(mysqli_num_rows($p)){
                                                while($ap = mysqli_fetch_assoc($p)){
                                                    ?>
                                                        <u>
                                                            <p>
                                                                <?= strtoupper(trim($ap["name"])) ?>
                                                            </p>
                                                        </u>
                                                        <sup>
                                                            <?= ucwords(trim($ap["pos"])) ?>
                                                        </sup>
                                                    <?php
                                                }
                                            }
                                        ?>
                                    </div>
                                </div>
                            <?php
                        }else{
                            ?>
                                <div data-sign>
                                    <p style="text-align: center">
                                        <i>
                                            Click add signatories to add names here
                                        </i>
                                    </p>
                                </div>
                            <?php
                        }
                    ?>
				</div>
			</div>
		</div>
	</body>
</html>

<script>
    (function () {
        let closeArmed = false;
        let closed = false;

        function safeClose() {
            if (closed) return;
            closed = true;
            window.close();
        }

        function armClose() {
            closeArmed = true;
        }

        window.addEventListener("afterprint", () => {
            if (closeArmed) safeClose();
        });

        if (window.matchMedia) {
            const mql = window.matchMedia("print");

            if (typeof mql.addListener === "function") {
            mql.addListener((e) => {

                if (!e.matches && closeArmed) safeClose();
            });
            }

            if (typeof mql.addEventListener === "function") {
            mql.addEventListener("change", (e) => {
                if (!e.matches && closeArmed) safeClose();
            });
            }
        }

        window.addEventListener("focus", () => {
            if (closeArmed) {
            setTimeout(safeClose, 200);
            }
        });

        document.addEventListener("visibilitychange", () => {
            if (!document.hidden && closeArmed) {
            setTimeout(safeClose, 200);
            }
        });

        window.addEventListener("load", () => {
            setTimeout(() => {
            armClose();
            window.print();

            setTimeout(() => {
                if (closeArmed) safeClose();
            }, 8000);

            }, 400);
        });
    })();
</script>
