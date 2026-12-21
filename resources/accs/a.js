$( function(){
    let table = $("div.main-content.users > div > div.form-container.users > div:nth-child(2) > div > table > tbody");

    let panel = $("div.main-content.users > div > div.form-container.users > div:nth-child(1) > span[data-users]");

    let label = $("div.main-content.users > div > div.form-container.users > div:nth-child(1) > p");

    let remTimer = null;

    function showSave(){
        let btns = $("span:last-child", panel);

        btns.css({"display" : "grid"});
        $("button:last-child", btns).css({"display" : "block"});
        $("button:first-child", btns).css({"padding" : "0.5rem 1rem"});
    }

    function unass(){
        const unassignedRows = $("tr[data-d=Unassigned]", table);

        unassignedRows.removeAttr("style");
        unassignedRows.removeClass("invalid");
        $("div[data-rem]").stop(true, true).hide();

        if (unassignedRows.length) {
            rem("There are user accounts that needs department re-assignment", false);
            $("div[data-rem]").stop(true, true).show();
            unassignedRows.addClass("invalid");
        }
    }

    table.on("click", "tr td > button[title=Edit]", function(e){
        e.preventDefault();

        $("tr", table).css("background-color", "initial");
        $(this).closest("tr").css("background-color", "rgba(2, 96, 63, .3)");

        let id = $(this).data("id");

        label.html("Edit Credentials");

        $.ajax({
            url: "partials/users/edit.php",
            type: "POST",
            data: {user: id},
            success: function (r) {
                panel.html(r);
                showSave();
                $("span:nth-child(7) > button:nth-child(2)", panel)
                .attr("data-id", id)
                .prop("disabled", false)
                .css({
                    "background-color" : "rgb(2, 96, 63)",
                });
            },
            error: function (xhr, status, error) {
                console.log(error);
            }
        });
    });

    // generate password

    function generatePassword() {
        const upper = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        const lower = "abcdefghijklmnopqrstuvwxyz";
        const number = "0123456789";
        const symbol = "!@#$%^&*";

        let password = [
            upper[Math.floor(Math.random() * upper.length)], 
            number[Math.floor(Math.random() * number.length)],
            symbol[Math.floor(Math.random() * symbol.length)] 
        ];

        for (let i = 0; i < 5; i++) {
            password.push(lower[Math.floor(Math.random() * lower.length)]);
        }

        password = password.sort(() => Math.random() - 0.5);

        return password.join('');
    }

    function check(){
        let items = {
            dept: $("select[name=dept]", panel),
            user: $("input[name=user]", panel),
            pass: $("input[name=pass]", panel),
            first: $("input[name=first]", panel),
            mid: $("input[name=mid]", panel),
            last: $("input[name=last]", panel)
        };

        let valid = true;

        $.each(items, function(name, el){
            if (!el.val() || el.prop("selectedIndex") === 0) {
                el.addClass("invalid");
                valid = false;
            } else {
                el.removeClass("invalid");
            }
        });

        if (!valid) {
            rem("Please fill out the form before submit");
            return false;
        }

        return true;
    }

    $(panel).on("input focus change", "input, select", function () {
        let el = $(this);

        if (el.is("select")) {
            if (el.prop("selectedIndex") !== 0) {
                el.removeClass("invalid");
            }
        } else {
            if (el.val().trim() !== "") {
                el.removeClass("invalid");
            }
        }
    });

    panel.on("click", "span:nth-child(3) > p:nth-child(2) > button", function(e){
        e.preventDefault();

        let pass = $("span:nth-child(3) > p:nth-child(2) input");

        pass.attr("type", "text");

        pass.val(generatePassword());
        pass.removeClass("invalid");
    });

    unass();

    let form = $("form[data-users]");

    panel.on("click", "span:nth-child(7) > button:nth-child(1)", function(e){
        e.preventDefault();

        let act = $(this).data("act");
        
        if(act === 2){
            $(this).attr("data-act", "1");
            $(this).html("Add");
            panel.load("partials/users/edit.php");
            label.html("Add User");
            $("tr", table).css("background-color", "initial");
            unass();
        }else{
            check();

            var exclude = ["depts"];

            var data = form.serializeArray();
            var formData = {};
            var hasEmpty = false;

            $.each(data, function (index, field) {

                if (exclude.includes(field.name)) {
                    formData[field.name] = field.value;
                    return true;
                }

                if (field.value === null || field.value.trim() === "" || field.value.trim() === "0") {
                    hasEmpty = true;
                }

                formData[field.name] = field.value;
            });

            if (hasEmpty) {
                rem("Please fill out all the details to submit", false);
                console.log(formData);
                return;
            }else if(formData["user"].length < 6){
                $("input[name=user]", panel).addClass("invalid");
                rem("Username must be atleast 6 characters long.");
                setTimeout( function(){
                    unass();
                }, 1000);
                return;
            }else if(!formData["dept"] || formData["dept"] === ""){
                $("select[name=dept]", panel).addClass("invalid");
                rem("You need to set the department to proceed.");
                return;
            }

            $.ajax({
                url: "partials/users/add.php",
                type: "POST",
                dataType: "json",
                data: {add: JSON.stringify(formData)},
                success: function (r) {
                    if(r.a === false){
                        $("input[name=user]", panel).addClass("invalid");
                        rem(r.r);
                        return;
                    }

                    rem(r.r);
                    table.load("partials/users/users.php", function(){
                        unass();
                    });
                    panel.load("partials/users/edit.php");
                },
                error: function (xhr, status, error) {
                    console.log(error);
                }
            });
        }
    });

    panel.on("click", "span:nth-child(7) > button:nth-child(2)", function(e){
        e.preventDefault();

        let id = $(this).data("id");

        var exclude = ["depts"];

        var data = form.serializeArray();
        var formData = {};
        var hasEmpty = false;

        $.each(data, function (index, field) {

            if (exclude.includes(field.name)) {
                formData[field.name] = field.value;
                return true;
            }

            if (field.value === null || field.value.trim() === "" || field.value.trim() === "0") {
                hasEmpty = true;
            }

            formData[field.name] = field.value;
        });

        check();

        if (hasEmpty) {
            rem("Please fill out all the details to submit", false);
            return;
        }else if(formData["user"].length < 6){
            $("input[name=user]", panel).addClass("invalid");
            rem("Username must be atleast 6 characters long.");
            return;
        }else if(!formData["dept"] || formData["dept"] === ""){
            $("select[name=dept]", panel).addClass("invalid");
            rem("You need to set the department to proceed.");
            return;
        }

        setTimeout( function(){
            unass();
        }, 1000);

        $.ajax({
            url: "partials/users/add.php",
            type: "POST",
            dataType: "json",
            data: {save: JSON.stringify(formData), sid: id},
            success: function (r) {
                if(r.a === false){
                    rem(r.r + " Click cancel to clear form.", false);
                    return;
                }

                if(r.u === false){
                    $("input[name=user]", panel).addClass("invalid");
                    rem(r.r, false);
                    return;
                }

                table.load("partials/users/users.php", function(){
                    unass();
                });
                panel.load("partials/users/edit.php");
                label.html("Add User");
                
                remTimer = setTimeout( function(){
                    rem(r.r, false);
                }, 1000);

            },
            error: function (xhr, status, error) {
                console.log(xhr);
            }
        });
    });

    // delete

    table.on("click", "tr td > button[title=Archive]", function(e){
        e.preventDefault();
        
        let id = $(this).data("id");
        let user = $(this).closest("tr").find("td:nth-child(1)").html();

        alertMsg(
            `Archive this user : ${user}`,
            `<p "style=text-align:center">
            You are about to remove user : <strong> ${user} </strong> <br />
            This account will be logged-out if currently active, <br />
            and this action cannot be undone.
            <br />
            <sub>
                <strong>
                    Continue to remove?
                </strong>
            </sub>
            </p>`,
            "Cancel",
            "Continue",
            2,
            function(e){
                if(!e){
                    return;
                }

                $.ajax({
                    url: "partials/users/add.php",
                    type: "POST",
                    dataType: "json",
                    data: {del: JSON.stringify(id)},
                    success: function (r) {
                        table.load("partials/users/users.php", function(){
                            unass();
                        });
                        panel.load("partials/users/edit.php");

                        remTimer = setTimeout( function(){
                            rem(r.r, false);
                        }, 1000);
                    },
                    error: function (xhr, status, error) {
                        console.log(error);
                    }
                });
            }
        )
    });
});