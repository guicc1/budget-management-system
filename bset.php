<div data-modal>
    <div data-cont>
        <div data-mod-top>
            <span>
                Settings
            </span>
            
            <span>×</span>
        </div>
        <div data-mod-mid>
            <span data-tb-src>
                <span>
                    <button title="Add a school year">
                        Add School Year
                    </button>
                </span>
                <span>
                    <p>
                        Fund Source
                    </p>
                    <div>
                        <table>
                            <thead>
                                <tr>
                                    <th>
                                        ID
                                    </th>
                                    <th>
                                        Source
                                    </th>
                                    <th>
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    include("partials/bset/fund-tb.php");
                                ?>
                            </tbody>
                        </table>
                    </div>
                </span>
                
                <span>
                    <p>
                        Source of Income
                    </p>
                    <div>
                        <table>
                            <thead>
                                <tr>
                                    <th>
                                        ID
                                    </th>
                                    <th>
                                        Fund Source
                                    </th>
                                    <th>
                                        Source Name
                                    </th>
                                    <th>
                                        Description
                                    </th>
                                    <th>
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    include("partials/bset/inc-tb.php");
                                ?>
                            </tbody>
                        </table>
                    </div>
                </span>
                
                <span>
                    <p>
                        Semester
                    </p>
                    <div>
                        <table>
                            <thead>
                                <tr>
                                    <th>
                                        ID
                                    </th>
                                    <th>
                                        Semester
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    include("partials/bset/sem-tb.php");
                                ?>
                            </tbody>
                        </table>
                    </div>
                </span>
            </span>
            
            <span data-panel>
                <form method="post" id="budget-set" autocomplete="off">
                    <div data-tb-input>
                        <span>
                            <p>
                                <span>
                                    Fund Source
                                </span>
                                <span>
                                    <button title="Add">
                                        <img src="assets/plus.png">
                                    </button>
                                    <button title="Cancel">
                                        <img src="assets/cancel.png">
                                    </button>
                                </span>
                            </p>
                            
                            <p>
                                <span>
                                    Source Name:
                                </span>
                                <input type="text" name="fsrc" id="fsrc" placeholder="e.g. Fund 101">
                            </p>
                        </span>

                        <span>
                            <p>
                                <span>
                                    Source of Income
                                </span>
                                <span>
                                    <button title="Add">
                                        <img src="assets/plus.png">
                                    </button>
                                    <button title="Cancel">
                                        <img src="assets/cancel.png">
                                    </button>
                                </span>
                            </p>
                            
                            <p>
                                <span>
                                    Fund Source:
                                </span>
                                <select name="addsrc" id="addsrc">
                                    <?php
                                        $select = "SELECT * FROM `fund_src`";
                                        $res = mysqli_query($conn, $select);

                                        if($res){
                                            while($rows = mysqli_fetch_assoc($res)){;
                                                ?>
                                                    <option value="<?=$rows["id"]?>">
                                                        <?=$rows["src"]?>
                                                    </option>
                                                <?php
                                            }
                                        }
                                    ?>
                                </select>
                            </p>
                            <p>
                                <span>
                                    Source Name:
                                </span>
                                <input type="text" name="incsrc" id="incsrc" placeholder="Enter an source name here...">
                            </p>
                            <p>
                                <span>
                                    Description:
                                </span>
                                <textarea type="multiline" name="desc" id="desc" placeholder="Enter a description here (optional)"></textarea>
                            </p>
                        </span>
                    </div>
                </form>
            </span>
        </div>
    </div>
</div>