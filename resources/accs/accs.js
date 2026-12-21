$( function(){

    let pass = false;

    const rules = {
        upper: /[A-Z]/,
        symbol: /[!@#$%^&*(),.?":{}|<>]/,
        number: /[0-9]/,
        length: /.{8,}/
    };

    let accs = $("form#accs");
    let submit = $("input[type=submit]", accs);

    var curpass = $("input[name=curpass]", accs);
    var npass = $("input[name=npass]", accs);
    var cpass = $("input[name=cpass]", accs);

    var last = $("input[name=last]", accs);
    var first = $("input[name=first]", accs);
    var mid = $("input[name=mid]", accs);
    var user = $("input[name=user]", accs);

    let passreq = $("div[data-p-req]");

    function init(){
        npass.attr("readonly", false);
        cpass.attr("readonly", false);
        submit.attr("disabled", false);
    }

    function toggleRule(el, passed) {
        if (passed) {
            el.removeClass("fail").addClass("pass");
        } else {
            el.removeClass("pass").addClass("fail");
        }
    }

    let remTimer = null;

    curpass.on("input focusin", function(){
        var cur = $(this).val();

        passreq.fadeOut(100);

        clearTimeout(remTimer);

        
    });

    npass.on("input focusin", function(){
        let npass = $(this);

        const val = npass.val();

        const hasUpper  = rules.upper.test(val);
        const hasSymbol = rules.symbol.test(val);
        const hasNumber = rules.number.test(val);
        const hasLength = rules.length.test(val);
        const isDifferent = val !== curpass.val() && val !== "";
        const isConfirmed = val === cpass.val() && val !== "";

        toggleRule($("[data-p-1]"), hasUpper);
        toggleRule($("[data-p-2]"), hasSymbol);
        toggleRule($("[data-p-3]"), hasNumber);
        toggleRule($("[data-p-4]"), hasLength);
        toggleRule($("[data-p-5]"), isDifferent);
        toggleRule($("[data-p-6]"), isConfirmed);

        const allPassed = hasUpper && hasSymbol && hasNumber && hasLength && isDifferent;

        if (allPassed) {
            passreq.eq(0).fadeOut(200);
        } else {
            passreq.eq(0).fadeIn(100);
        }
    });

    cpass.on("input focusin", function(){
        let cpass = $(this);

        const val = cpass.val();

        const isConfirmed = val === npass.val();

        toggleRule($("[data-p-6]"), isConfirmed);

        if(isConfirmed){
            passreq.eq(1).fadeOut(200);
        }else{
            passreq.eq(1).fadeIn(100);
        }
    });

    submit.on("click", function(e){
        e.preventDefault();

        let names = {
            last: last.val(),
            first: first.val(),
            mid: mid.val(),
            acc: cpass.val(),
            curr: curpass.val(),
            user: user.val()
        }
        
        if(npass.val().trim() !== ""){
            const val = npass.val();

            const hasUpper  = rules.upper.test(val);
            const hasSymbol = rules.symbol.test(val);
            const hasNumber = rules.number.test(val);
            const hasLength = rules.length.test(val);
            const isDifferent = val !== curpass.val() && val !== "";

            toggleRule($("[data-p-1]"), hasUpper);
            toggleRule($("[data-p-2]"), hasSymbol);
            toggleRule($("[data-p-3]"), hasNumber);
            toggleRule($("[data-p-4]"), hasLength);
            toggleRule($("[data-p-5]"), isDifferent);

            const allPassed = hasUpper && hasSymbol && hasNumber && hasLength && isDifferent;

            if (allPassed) {
                passreq.eq(0).fadeOut(200);
            } else {
                passreq.eq(0).fadeIn(100);
                rem("Double check the password requirements to proceed.", false);
                return;
            }

            const val1 = cpass.val();

            const isConfirmed1 = val1 === npass.val();

            toggleRule($("[data-p-6]"), isConfirmed1);

            if(isConfirmed1){
                passreq.eq(1).fadeOut(200);
            }else{
                rem("Please confirm the new password entered to proceed.", false);
                passreq.eq(1).fadeIn(100);
                return;
            }

            if((curpass.val() !== "" || cpass.val() !== "") && curpass.val() === cpass.val()){
                rem("Password cannot be same as previous", false);
                return;
            }
        }

        $.ajax({
            url: "acc.php",
            type: "POST",
            dataType: "json",
            data: {names: names},
            success: function (r) {
                if(r.a === false){
                    rem(r.r);
                    return;
                }

                rem(r.r);
                setTimeout( function(){
                    location.href = "/partials/logout.php";
                }, 1500);
                accs[0].reset();
                init();
            },
            error: function (xhr, status, error) {
                console.log(error);
            }
        });
    });

    let table = $("div.main-content.users > div > div.form-container.users > div:nth-child(2) > div > table > tbody");

    let depts = $("div[data-deptbox] > span:nth-of-type(2) input[name=depts]");

    let dept = $("span[data-d-m]");

    let deptbtn = $("div[data-deptbox] > span:nth-child(4) > button");

    let depttab = $("div[data-deptbox] > span:nth-child(3) > table > tbody");

    let showdept = $("span[data-users]");

    let deptid = "";

    function unass(){
        const unassignedRows = $("tr[data-d=Unassigned]", table);

        unassignedRows.removeClass("invalid");

        if (unassignedRows.length) {
            rem("There are user accounts that needs department re-assignment", false);
            $("div[data-rem]").stop(true, true).show();
            unassignedRows.addClass("invalid");
        }
    }

    function dsave(){
        let addbtn = $("div[data-deptbox] > span:nth-of-type(2) > p:last-child > button", dept);

        if(addbtn.prop("title") === "Save"){
            addbtn.attr("title", "Add");
            addbtn.html("Add");
        }
    }

    function add(){
        let addbtn = $("div[data-deptbox] > span:nth-of-type(2) > p:last-child > button", dept);

        if(addbtn.prop("title") === "Add"){
            addbtn.attr("title", "Save");
            addbtn.html("Save");
        }
    }

    function uhide(){
        dept.fadeOut(100);
    }

    function ushow(){
        dept.fadeIn(150).css({"display" : "grid"});
    }

    deptbtn.on("click", function(e){
        e.preventDefault();
        depts.val("");
        deptid = "";
        uhide();
        dsave();
    });

    showdept.on("click", "span:nth-child(1) > p:nth-child(2) > button", function(e){
        e.preventDefault();
        ushow();
    });

    // add dept

    function updDept(){
        let dept = $("select[name=dept]", showdept);

        dept.load("partials/users/dsel.php");
    }

    dept.on("click", "div[data-deptbox] > span:nth-of-type(2) > p:last-child > button", function(e){
        e.preventDefault();

        if(!depts.val() || depts.val() === ""){
            rem("Enter a valid department name", false);
            return;
        }

        if($(this).prop("title") === "Add"){

            $.ajax({
                url: "partials/users/add.php",
                type: "POST",
                dataType: "json",
                data: {depts: depts.val().trim()},
                success: function (r) {
                    rem(r.r);
                    depttab.load("partials/users/deptab.php");
                    table.load("partials/users/users.php", function(){
                        unass();
                    });
                    depts.val("");
                    updDept();
                },
                error: function (xhr, status, error) {
                    console.log(xhr);
                }
            });

        }else{

            let saved = {
                id: deptid,
                dept: depts.val().trim()
            }

            $.ajax({
                url: "partials/users/add.php",
                type: "POST",
                dataType: "json",
                data: {save: saved},
                success: function (r) {
                    if(r.a === false){
                        rem(r.r, false);
                        return;
                    }

                    rem(r.r);
                    depttab.load("partials/users/deptab.php");
                    table.load("partials/users/users.php", function(){
                        unass();
                    });
                    dsave();
                    depts.val("");
                    updDept();
                },
                error: function (xhr, status, error) {
                    console.log(xhr);
                }
            });
        }
    });

    depttab.on("click", "tr > td:last-child button:first-of-type", function(e){
        e.preventDefault();

        let dept = $(this).data("i");
        deptid = $(this).data("id");

        let depts = $("div[data-deptbox] > span:nth-of-type(2) input[name=depts]");

        depts.val(dept);

        add();
    });

    depttab.on("click", "tr > td:last-child button:last-of-type", function(e){
        e.preventDefault();

        let dept = $(this).data("i");
        let id = $(this).data("id");

        alertMsg(
            `Archive Department : ${dept}`,
            `<p style="text-align: center">
            All user accounts under this department will 
            need re-assignment. <br/><br/>

            <strong> If an account under this is currently logged-in, 
            they will be logged-out from the system. </strong> </br></br>
            Are you sure you want to archive <b> ${dept} </b>?
            </p>`,
            "Cancel",
            "Archive",
            2,
            function(confirm){
                if(!confirm){
                    return;
                }

                $.ajax({
                    url: "partials/users/add.php",
                    type: "POST",
                    dataType: "json",
                    data: {deldep: id},
                    success: function (r) {
                        rem(r.r);
                        table.load("partials/users/users.php", function(){
                            unass();
                        });
                        depttab.load("partials/users/deptab.php");
                        updDept();
                    },
                    error: function (xhr, status, error) {
                        console.log(xhr);
                    }
                });
            }
        )
    });
});