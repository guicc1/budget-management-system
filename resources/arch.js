$( function(){
    let budget = $("div.main-content.arc:not(.rep) > div.header-content.arc > div > div:nth-child(1) > div > table > tbody");
    let tuit = $("div.main-content.arc:not(.rep) > div.header-content.arc > div > div:nth-child(2) > div > table > tbody")
    let recs = $("div.main-content.arc:not(.rep) > div.header-content.arc > div > div:nth-child(3) > div > table > tbody");
    let reqs = $("div.main-content.arc:not(.rep) > div.header-content.arc > div > div:nth-child(4) > div > table > tbody");
    let users = $("div.main-content.arc:not(.rep) > div.header-content.arc > div > div:nth-child(5) > div > table > tbody");
    let depts = $("div.main-content.arc:not(.rep) > div.header-content.arc > div > div:nth-child(6) > div > table > tbody");

    // Delete functions

    budget.on("click", "tr td:last-child button[title=Delete]", function(e){
        e.preventDefault();

        let id = $(this).data("id");
        let fsrc = $(this).data("f");
        let sy = $(this).data("sy");
        let sem = $(this).data("sem");

        let bdata = {
            id: id,
            fsrc: fsrc,
            sy: sy,
            sem: sem
        }

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: {
                delbud: bdata
            },
            success: function(r){
                budget.load("partials/arc/budtab.php");
                rem(r.r, false);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    tuit.on("click", "tr td:last-child button[title=Delete]", function(e){
        e.preventDefault();

        let id = $(this).data("id");

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: {
                deltuit: id
            },
            success: function(r){
                tuit.load("partials/arc/tuittab.php");
                rem(r.r, false);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });


    recs.on("click", "tr td:last-child button[title=Delete]", function(e){
        e.preventDefault();

        let id = $(this).data("id");

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: {
                delrec: id
            },
            success: function(r){
                recs.load("partials/arc/recstab.php");
                rem(r.r, false);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    reqs.on("click", "tr td:last-child button[title=Delete]", function(e){
        e.preventDefault();

        let id = $(this).data("id");

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: {
                delreq: id
            },
            success: function(r){
                reqs.load("partials/arc/reqstab.php");
                rem(r.r, false);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    let usermod = $("div.main-content.arc [data-modal]");

    usermod.on("click", "p:last-of-type > button", function(e){
        e.preventDefault();

        usermod.fadeOut(200);
    });

    users.on("click", "tr td:last-child button[title=View]", function(e){
        e.preventDefault();

        let id = $(this).data("id");

        $.ajax({
            url: "partials/arc/usermod.php",
            type: "POST",
            data: {
                view: id
            },
            success: function(r){
                usermod.html(r);
                usermod.fadeIn(100).css("display", "grid");
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    depts.on("click", "tr td:last-child button[title=Delete]", function(e){
        e.preventDefault();

        let id = $(this).data("id");

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: {
                deldep: id
            },
            success: function(r){
                depts.load("partials/arc/depttab.php");
                rem(r.r, false);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    // Unarchive

    budget.on("click", "tr td:last-child button[title=Unarchive]", function(e){
        e.preventDefault();

        let id = $(this).data("id");
        let fsrc = $(this).data("f");
        let sy = $(this).data("sy");

        let bdata = {
            id: id,
            fsrc: fsrc,
            sy: sy,
        }

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: {
                unbud: bdata
            },
            success: function(r){
                budget.load("partials/arc/budtab.php");
                rem(r.r, false);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    tuit.on("click", "tr td:last-child button[title=Unarchive]", function(e){
        e.preventDefault();

        let id = $(this).data("id");

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: {
                untuit: id
            },
            success: function(r){
                tuit.load("partials/arc/tuittab.php");
                rem(r.r, false);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    recs.on("click", "tr td:last-child button[title=Unarchive]", function(e){
        e.preventDefault();

        let id = $(this).data("id");

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: {
                unrec: id
            },
            success: function(r){
                recs.load("partials/arc/recstab.php");
                rem(r.r, false);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    reqs.on("click", "tr td:last-child button[title=Unarchive]", function(e){
        e.preventDefault();

        let id = $(this).data("id");

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: {
                unreq: id
            },
            success: function(r){
                reqs.load("partials/arc/reqstab.php");
                rem(r.r, false);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    users.on("click", "tr td:last-child button[title=Unarchive]", function(e){
        e.preventDefault();

        let id = $(this).data("id");
        let user = $(this).data("user");

        let nuser = user + "_1";

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: {
                unuser: id,
                unuser1: user
            },
            success: function(r){
                if(r.a === false){
                    alertMsg(
                        `Reminder: Unarchive user account`,
                        `<p>
                        The system detected that this username is already in use by an active account. <br/><br/>
                        New username for this account will be : 
                        <strong> ${nuser} </strong>. 
                        <br/>
                        <br/>
                        Do you want to unarchive this?
                        </p>`,
                        "Cancel",
                        "Unarchive",
                        1,
                        function(e){
                            if(!e){
                                return;
                            }

                            $.ajax({
                                url: "partials/arc/delarc.php",
                                type: "POST",
                                dataType: "json",
                                data: {
                                    unuser: id,
                                    unuser1: nuser
                                },
                                success: function(r){
                                    users.load("partials/arc/userstab.php");
                                    rem(r.r, false);
                                },
                                error: function(xhr){
                                    console.log(xhr);
                                }
                            });
                        }
                    );

                    return;
                }

                users.load("partials/arc/userstab.php");
                rem(r.r, false);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    depts.on("click", "tr td:last-child button[title=Unarchive]", function(e){
        e.preventDefault();

        let id = $(this).data("id");
        let dept = $(this).data("d");

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: {
                ndept: id,
                ndept1: dept
            },
            success: function(r){

                if(r.a === false && r.suggest){
                    let ndept = r.suggest;

                    alertMsg(
                        `Reminder: Unarchive Department`,
                        `<p>
                        The system detected that this department name is 
                        already in use by an active department. <br/><br/>
                        New name for this department will be : 
                        <strong>${ndept}</strong>.
                        <br/><br/>
                        Do you want to unarchive this?
                        </p>`,
                        "Cancel",
                        "Unarchive",
                        1,
                        function(ok){
                            if(!ok) return;

                            $.ajax({
                                url: "partials/arc/delarc.php",
                                type: "POST",
                                dataType: "json",
                                data: {
                                    ndept: id,
                                    ndept1: ndept
                                },
                                success: function(r2){
                                    depts.load("partials/arc/depttab.php");
                                    rem(r2.r, false);
                                },
                                error: function(xhr){
                                    console.log(xhr);
                                }
                            });
                        }
                    );

                    return;
                }

                depts.load("partials/arc/depttab.php");
                rem(r.r, false);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    let delAll = $("div.main-content.arc:not(.rep) > div > span:nth-child(3) > button");

    delAll.on("click", function () {

        $.ajax({
            url: "partials/arc/delarc.php",
            type: "POST",
            dataType: "json",
            data: { delAll: 0 },
            success: function (r) {

                if (r.a === 0) {
                    rem(r.r, false);
                    return;
                }

                alertMsg(
                    `Delete all archived data`,
                    `<p style="text-align: center">
                        You are about to delete all archived data,<br>
                        click delete to proceed.
                    </p>`,
                    "Cancel",
                    "Delete",
                    2,
                    function (action) {
                        if (!action) return;

                        $.ajax({
                            url: "partials/arc/delarc.php",
                            type: "POST",
                            dataType: "json",
                            data: { delAll: 1 },
                            success: function (r) {
                                reqs.load("partials/arc/reqstab.php");
                                recs.load("partials/arc/recstab.php");
                                tuit.load("partials/arc/budtab.php");
                                budget.load("partials/arc/budtab.php");
                                depts.load("partials/arc/depttab.php");
                                rem(r.r, false);
                            },
                            error: function (xhr) {
                                console.log(xhr);
                            }
                        });
                    },
                    0
                );
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    });
});