<?php
	include_once("partials/db_conn.php");
?>

<div data-pne-cus>
    <div class="cus-panel">
        <p>
            Settings
        </p>
        <div>
            <div>
                <span>
                    <table data-xpn-tab>
                        <thead>
                            <th>Expense Class</th>
                        </thead>
                        <tbody>
                            <?php
                                include("xpntab.php");
                            ?>
                        </tbody>
                    </table>
                </span>
                <form method="post" id="classform">
                    <span>
                        <p>
                            <span>
                                Add a sub-class
                            </span>
                            <span>
                                <button title="Add">
                                    <img src="assets/plus.png">
                                </button>
                                <button title="Cancel" disabled>
                                    <img src="assets/cancel.png">
                                </button>
                            </span>
                        </p>
                        <p>
                            <span>
                                Class:
                            </span>
                            <span>
                                No expense class selected
                            </span>
                        </p>
                        <p>
                            <span>
                                Code:
                            </span>
                            <span>
                                <input type="text" name="code" placeholder="e.g. 50101020 00">
                            </span>
                        </p>
                        <p>
                            <span>
                                Details:
                            </span>
                            <span>
                                <input type="text" name="serv" placeholder="e.g. Salaries Contractual Employees">
                            </span>
                        </p>
                    </span>
                    <span>
                        <p>
                            <span>
                                Add a budget class
                            </span>
                            <span>
                                <button title="Add">
                                    <img src="assets/plus.png">
                                </button>
                                <button title="Cancel" disabled>
                                    <img src="assets/cancel.png">
                                </button>
                            </span>
                        </p>
                        <p>
                            <span>
                                Class Name:
                            </span>
                            <span>
                                <input type="text" name="bgt" placeholder="e.g. GASS">
                            </span>
                        </p>
                    </span>
                </form>
            </div>
            <div>
                <span>
                    <table data-uacs-tab>
                        <thead>
                            <th>Code</th>
                            <th>Sub-Class</th>
                            <th>Action</th>
                        </thead>
                        <tbody>
                            <?php
                                include("uacstab.php");
                            ?>
                        </tbody>
                    </table>
                </span>
                
                <span>
                    <table data-bgt-tab>
                        <thead>
                            <th>Class Name</th>
                            <th>Action</th>
                        </thead>
                        <tbody>
                            <?php
                                include("bgttab.php");
                            ?>
                        </tbody>
                    </table>
                </span>
            </div>
        </div>
        <p>
            <button> Close </button>
        </p>
    </div>
</div>