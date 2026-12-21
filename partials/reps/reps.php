<?php
    include(__DIR__ . "/../../partials/db_conn.php");

    $rep = $_SESSION["rep"] ?? "";
    $sy  = $_SESSION["sy"]  ?? "";

    if (isset($_POST["data"]) && is_array($_POST["data"])) {
        $rep = trim($_POST["data"]["rep"] ?? "");
        $sy  = trim($_POST["data"]["sy"]  ?? "");

        $_SESSION["rep"] = $rep;
        $_SESSION["sy"]  = $sy;
    }

    if ($rep === "") {
        echo "<sup><i>Please select a report to generate</i></sup>";
        return;
    }else if ($sy === "") {
        echo "<sup><i>Please select a year to generate report</i></sup>";
        return;
    }

    if ($rep === "1") {
        ?>
            <div data-si>
                <p data-si-1>
                    <span>Source Of Income Summary Report</span>
                    <span>S.Y. <?= htmlspecialchars($sy, ENT_QUOTES, 'UTF-8') ?></span>
                </p>

                <div data-si-2>
                    <div data-si-tots>
                        <span>Fund Source</span>
                        <?php include("soi-1.php"); ?>
                    </div>

                    <div data-si-tuit>
                        <span>Tuition</span>
                        <?php include("soi-2.php"); ?>
                    </div>
                </div>

                <div data-si-3>
                    <span>Budget Entries</span>
                    <?php include("soi-3.php"); ?>
                </div>
            </div>
        <?php
    } else {
        ?>
            <div data-si>
                <p data-si-1>
                    <span>Program and Expenditure Summary Report</span>
                    <span>S.Y. <?= htmlspecialchars($sy, ENT_QUOTES, 'UTF-8') ?></span>
                </p>

                <div data-si-21>
                    <div data-si-tots>
                        <span>Fund Source</span>
                        <?php include("pae1.php"); ?>
                    </div>

                    <div data-si-tuit>
                        <span>Tuition</span>
                        <?php include("soi-2.php"); ?>
                    </div>
                </div>

                <div data-si-3>
                    <span>Summary</span>
                    <?php include("pae2.php"); ?>
                </div>

                <div data-si-3>
                    <span>Detailed Summary</span>
                    <?php include("pae3.php"); ?>
                </div>
            </div>
        <?php
    }
?>