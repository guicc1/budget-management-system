<?php
    include(__DIR__ . "/../../partials/db_conn.php");
?>

<div data-sy-pan>
    <span>
        Add School Year
    </span>
    <span>
        <select name="from">
            <option value="0" disabled selected>
                From
            </option>
        </select>
        <span>
            to
        </span>
        <select name="to">
            <option value="0" disabled selected>
                To
            </option>
        </select>
    </span>
    <div>
        <table>
            <thead>
                <th>
                    School Year
                </th>
                <th>
                    Action
                </th>
            </thead>
            <tbody>
                <?php 
                    include("sy-tab.php");
                ?>
            </tbody>
        </table>
    </div>
    <span>
        <button>
            Add
        </button>
        <button>
            Close
        </button>
    </span>
</div>