$( function(){

    function entry(data, mes, callback, c){
        alertMsg(
            `Tuition Fee for ${data}`,
            `${mes}`,
            "Overwrite",
            "Add",
            1,
            function (confirmed) {
                callback(confirmed);
            },
            true,
            c
        );
    }

    function delBudget(data, mes, callback, c){
        alertMsg(
            `Archive Tuition Fee Record`,
            `${mes}`,
            "Cancel",
            "Archive",
            3,
            function (confirmed) {
                callback(confirmed);
            },
            false,
            c
        );
    }

    let add = $("div.main-content.budget > div:nth-child(6) > div:nth-child(1) > span > p:nth-child(4) > button");

    let semsel = $("div.main-content.budget > div:nth-child(6) > div:nth-child(1) > span > p:nth-child(2) > select[name=sem]");
    let sysel = $("div.main-content.budget > div:nth-child(6) > div:nth-child(1) > span > p:nth-child(2) > select[name=sy]");
    let tuition = $("div.main-content.budget > div:nth-child(6) > div:nth-child(1) > span > p:nth-child(3) > input[name=tuition]");

    let tuittab = $("div.main-content.budget > div:nth-child(6) > div:nth-child(1) > div");

    function loadTotals(){
        let totalgaa = $("div.main-content.budget > div:nth-child(3) > div > div > span:nth-child(1) > p:nth-child(2)");
        let balance = $("div.main-content.budget > div:nth-child(3) > div > div > span:nth-child(2) > p:nth-child(2)");
        let totstab = $("div.main-content.budget > div:nth-child(5) > div:last-child > div[data-totals]");


        totalgaa.load("partials/bset/gaa.php");
        balance.load("partials/bset/balance.php");
        totstab.load("partials/bset/totals.php");
    }

    function resetSel(){
        let init = sysel.val();
        sysel.val(init);
        $("select[name=sy]").val(init);
    }

    if(savedSY){
        sysel.val(savedSY);
        $("select[name=sy]").val(savedSY);
    }

    add.on("click", function(){

        let sem = semsel.val();
        let amt = tuition.val();
        let sy = sysel.val();

        if(amt === "" || sem === null){
            rem("Please enter valid inputs.");
            return;
        }

        if(sy === 0 || !sy){
            rem("No school year has been selected or added yet");
            return;
        }

        let data = {
            sem: sem,
            amt: amt,
            sy: sy
        }

        $.ajax({
            url: "partials/bset/ins-tuit.php",
            type: "POST",
            dataType: "json",
            data: {data: JSON.stringify(data)},
            success: function(r){
                if(r.c === 1){
                    entry(
                        r.d,
                        r.r,
                        function(confirmed){
                            
                            if(!confirmed){
                                $.ajax({
                                    url: "partials/bset/ins-tuit.php",
                                    type: "POST",
                                    dataType: "json",
                                    data: {c: 1, new: JSON.stringify(data)},
                                    success: function(r){
                                        semsel.prop("selectedIndex", 0);
                                        resetSel();
                                        tuition.val("");
                                        rem(r.r, false);
                                        tuittab.load("partials/bset/tuition.php");
                                        loadTotals();
                                    },
                                    error: function(xhr, status, error){
                                        console.log(error);
                                    }
                                });

                                return;
                            }

                            $.ajax({
                                url: "partials/bset/ins-tuit.php",
                                type: "POST",
                                dataType: "json",
                                data: {c: 2, new: JSON.stringify(data)},
                                success: function(r){
                                    semsel.prop("selectedIndex", 0);
                                    resetSel();
                                    tuition.val("");
                                    rem(r.r, false);
                                    tuittab.load("partials/bset/tuition.php");
                                    loadTotals();
                                },
                                error: function(xhr, status, error){
                                    console.log(xhr);
                                }
                            });
                        },
                        1
                    );
                }else{
                    semsel.prop("selectedIndex", 0);
                    resetSel();
                    tuition.val("");
                    rem(r.r, false);
                    tuittab.load("partials/bset/tuition.php");
                    loadTotals();
                }
            },
            error: function(xhr){
                console.log(xhr);
            },
        });
    });

    tuittab.on("click", "table tbody tr td:last-child button", function(){
        let id = $(this).data("id");
        let data = $(this).data("d");

        delBudget(
            "",
            `Do you want to proceed archiving tuition fee for <b> ${data} </b>?`,
            function(confirmed){
                if(!confirmed){
                    return;
                }

                $.ajax({
                    url: "partials/bset/ins-tuit.php",
                    type: "POST",
                    dataType: "json",
                    data: {del: JSON.stringify(id)},
                    success: function(r){
                        semsel.prop("selectedIndex", 0);
                        resetSel();
                        tuition.val("");
                        rem(r.r, false);
                        tuittab.load("partials/bset/tuition.php");
                        loadTotals();
                    },
                    error: function(xhr, status, error){
                        console.log(xhr);
                    }
                });
            }
        )
    });
});