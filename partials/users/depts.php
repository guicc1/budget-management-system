<div data-deptbox>
    <span>
        Add Department
    </span>
    <span>
        <p>
            <input type="text" name="depts" placeholder="e.g. IT Department">
        </p>
        <p>
            <button title="Add">
                Add
            </button>
        </p>
    </span>
    <span>
        <table>
            <thead>
                <th>Department</th>
                <th>Action</th>
            </thead>
            <tbody>
                <?php
                    include("deptab.php");
                ?>
            </tbody>
        </table>
    </span>
    <span>
        <button>
            <img src="/../../assets/back.png" title="Back">
        </button>
    </span>
</div>