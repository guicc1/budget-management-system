$( function(){
    let sypan = $("div.sy-pan");
    let frmpanel = $("div.main-content.budget > div:nth-child(4) > form");

    let syshow = $("div.main-content.budget > div:nth-child(2) > div > div:nth-child(2) > span:nth-child(1) > span:nth-child(1) > button");

    // show sy panel

    syshow.on("click", function(e){
        e.preventDefault();

        sypan.fadeIn(100).attr("style", "display: grid !important");
    });

    let source = 0;

    function loadTotals(){
        let totalgaa = $("div.main-content.budget > div:nth-child(3) > div > div > span:nth-child(1) > p:nth-child(2)");
        let balance = $("div.main-content.budget > div:nth-child(3) > div > div > span:nth-child(2) > p:nth-child(2)");

        totalgaa.load("partials/bset/gaa.php");
        balance.load("partials/bset/balance.php");
    }

    function loadPanel(){
        let panel = $("div.main-content.budget > div:nth-child(4) > form");

        panel.load("partials/bset/panel.php");

        let fundsel = $("span:nth-child(2) select[name=fundsrc]", frmpanel);

        fundsel.load("partials/bset/fund-sel.php");

        let semsel = $("div.main-content.budget > div:nth-child(6) > div:nth-child(1) > span > p:nth-child(2) select[name=sem]");

        semsel.load("partials/bset/tuition-sel.php");
    }

    frmpanel.on("change", "select[name=sem]", function(){
        $("input[name=amt]", frmpanel).removeAttr("disabled");
    });


    frmpanel.on("change", "select[name=srcinc]", function(){
        $("select[name=sem]", frmpanel).removeAttr("disabled");
    });

    frmpanel.on("change", "select[name=sem]", function(){
        $("input[type=submit]", frmpanel).removeAttr("disabled");
    });

    frmpanel.on("change", "select[name=fundsrc]", function(){
        var id = $(this).val();

        $.ajax({
            url: "srcinc.php",
            type: "POST",
            data: {srcinc: id},
            success: function(r){
                $("select[name=srcinc]", frmpanel).removeAttr("disabled");
                $("select[name=srcinc]", frmpanel).html(r);
            },
            error: function(xhr, status, error){
                console.error("Error:", error);
            }
        });
    });

    // FUNCTIONS HERE //

    function loadTables(){

        // Fund Source Table

        let table1 = $("div.main-content.budget > div:nth-child(2) > div > div:nth-child(2) > span:nth-child(1) > span:nth-child(2) > div > table > tbody");

        table1.load("partials/bset/fund-tb.php");

        // Income Source Table

        let table2 = $("div.main-content.budget > div:nth-child(2) > div > div:nth-child(2) > span:nth-child(1) > span:nth-child(3) > div > table > tbody");

        table2.load("partials/bset/inc-tb.php");

        // Sem Table

        let table3 = $("div.main-content.budget > div:nth-child(2) > div > div:nth-child(2) > span:nth-child(1) > span:nth-child(4) > div > table > tbody");

        table3.load("partials/bset/sem-tb.php");

        // Fund Source Selection - Income Source

        let fundsel = $("div[data-tb-input] span:nth-child(2) > p:nth-child(2)");

        $("select[name=addsrc]", fundsel).load("partials/bset/fund-sel.php");

        loadPanel();
        loadTotals();
    }

    function dels(sec, data, callback){

        if(sec === 1){
            mes = `<p> Are you sure you want to delete <b> ${data}</b>? </p>
            <br/>
            <sub> <b> Warning: removing this fund source might affect other saved data. </b> </sub>`;
        }else if(sec === 2){
            mes = `<p> Are you sure you want to delete <b> ${data}</b>? </p>
            <br/>
            <sub> <b> Warning: removing this income source might affect other saved data. </b> </sub>`;
        }else if(sec === 3){
            mes = `<p> Are you sure you want to delete <b> ${data}</b>? </p>
            <br/>
            <sub> <b> Warning: removing this semester name might affect other saved data. </b> </sub>`;
        }

        alertMsg(
            `Delete ${data}`,
            mes,
            "Cancel",
            "Delete",
            2,
            function (confirmed) {
                callback(confirmed);
            },
            0
        );
    }

    function edits(from, to, callback){

        alertMsg(
            `Update data: ${from}`,
            `<p> Are you sure you want to update <b> ${from}</b> to <b> ${to}</b>? </p>`,
            "Cancel",
            "Update",
            3,
            function (confirmed) {
                callback(confirmed);
            },
            0
        );
    }

    function resetbtns(child){
        let adds = $("span:not("+ child +") p:first-child span:last-child button[title=Save]", panel);
        let btnconts = $("span:not("+ child +") p:first-child span:last-child", panel);
        let cancels = $("span:not("+ child +") p:first-child span:last-child button:last-child", panel);

        adds.attr("title", "Add");
        adds.removeAttr("data-id");
        $("img", adds).attr("src", "assets/plus.png");
        btnconts.css({"column-gap" : ""});
        cancels.css({"display" : ""});
    }

    // END FUNCTIONS HERE //

    // fund source

    let form = $("div[data-modal] form#budget-set");

    form.on("submit", function(e){
        e.preventDefault();
    });

    form.on("click", "div[data-tb-input] span:first-child p:first-child span:last-child button[title=Add]", function(e){

        let block = $("div[data-tb-input] span:first-child p");
        var data = block.find("input, select, textarea").serializeArray();
        var formData = {};
        var hasEmpty = false;

        $.each(data, function (index, field) {
            if (!field.value.trim()) {
                hasEmpty = true;
            }

            formData[field.name] = field.value;
        });

        if(hasEmpty){
            rem("Fund Source name cannot be empty.");
            return;
        }

        $.ajax({
            url: "partials/bset/fund.php",
            type: "POST",
            dataType: "json",
            data: {forms1: JSON.stringify(formData)},
            success: function (r) {
                if(r.a === false){
                    rem(r.r, false);
                    return;
                }
                form[0].reset();
                rem(r.r);
                loadTables();
            },
            error: function (xhr, status, error) {
                console.log(xhr);
            }
        });
    });

    form.on("click", "div[data-tb-input] span:nth-child(2) p:first-child span:last-child button[title=Add]", function(e){
        let block = $("div[data-tb-input] span:nth-child(2) p");
        var data = block.find("input, select, textarea").serializeArray();
        var formData = {};
        var hasEmpty = false;

        $.each(data, function (index, field) {
            formData[field.name] = field.value;
        });

        if(!formData["incsrc"]){
            rem("Source of Income cannot be empty.");
            return;
        }

        $.ajax({
            url: "partials/bset/fund.php",
            type: "POST",
            dataType: "json",
            data: {forms2: JSON.stringify(formData)},
            success: function (r) {
                if(r.a === false){
                    rem(r.r, false);
                    return;
                }

                form[0].reset();
                rem(r.r);
                loadTables();
            },
            error: function (xhr, status, error) {
                console.log(xhr);
            }
        });
    });

    // Settings modal

    let cls = $("div[data-modal] div[data-mod-top] span:last-child");
    let modal = $("div[data-modal]");

    cls.on("click", function(){
        modal.fadeOut(200);
        history.replaceState(null, "", location.pathname + location.search);
        $("div.main-content.budget").removeAttr("style");
    });

    let openModal = $("div[data-topbtn] span[data-set] a");

    openModal.on("click", function(){
        modal.fadeIn(200).css({"display" : "grid"});
        $("div.main-content.budget").css("overflow", "hidden");
    });

    // Removals

    let remFund = $("div.main-content.budget > div:nth-child(2) > div > div:nth-child(2) > span:nth-child(1) > span:nth-child(2) > div > table > tbody");

    remFund.on("click", "tr td:nth-child(3) button", function(){
        let id = $(this).attr("id");
        let data = $(this).data("n");

        dels(
            1,
            data,
            function(confirmed){
                if(!confirmed){
                    return;
                }

                $.ajax({
                    url: "partials/bset/fund.php",
                    type: "POST",
                    dataType: "json",
                    data: {fundid: JSON.stringify(id)},
                    success: function (r) {
                        form[0].reset();
                        resetbtns("");
                        rem(r.r);
                        loadTables();
                    },
                    error: function (xhr, status, error) {
                        console.log(xhr);
                    }
                });
            }
        );
    });

    let remInc = $("div.main-content.budget > div:nth-child(2) > div > div:nth-child(2) > span:nth-child(1) > span:nth-child(3) > div > table > tbody");

    remInc.on("click", "tr td:nth-child(5) button", function(){
        let id = $(this).attr("id");
        let data = $(this).data("n");

        dels(
            2,
            data,
            function(confirmed){
                if(!confirmed){
                    return;
                }

                $.ajax({
                    url: "partials/bset/fund.php",
                    type: "POST",
                    dataType: "json",
                    data: {incid: JSON.stringify(id)},
                    success: function (r) {
                        form[0].reset();
                        rem(r.r);
                        resetbtns("");
                        loadTables();
                    },
                    error: function (xhr, status, error) {
                        console.log(xhr);
                    }
                });
            }
        );
    });

    let remSem = $("div.main-content.budget > div:nth-child(2) > div > div:nth-child(2) > span:nth-child(1) > span:nth-child(4) > div > table > tbody");

    remSem.on("click", "tr td:nth-child(3) button", function(){
        let id = $(this).attr("id");
        let data = $(this).data("n");

        dels(
            3,
            data,
            function(confirmed){
                if(!confirmed){
                    return;
                }

                $.ajax({
                    url: "partials/bset/fund.php",
                    type: "POST",
                    dataType: "json",
                    data: {semid: JSON.stringify(id)},
                    success: function (r) {
                        form[0].reset();
                        rem(r.r);
                        resetbtns("");
                        loadTables();
                    },
                    error: function (xhr, status, error) {
                        console.log(xhr);
                    }
                });
            }
        );
    });


    // EDIT DATA

    let row = $("div.main-content.budget > div:nth-child(2) > div > div:nth-child(2) > span:nth-child(1) > span > div > table > tbody");

    let panel = $("form#budget-set");

    row.on("click", "tr", function(){
        $("tr", row).css("background-color", "initial");
        $(this).css("background-color", "rgb(2, 96, 63, .3)");

        source = $(this).data("s");
        let id = $(this).data("id");

        panel[0].reset();

        let adds = $("span p:first-child span:last-child button[title=Save]", panel);
        adds.removeAttr("data-id");
        adds.attr("title", "Add");
        $("img", adds).attr("src", "assets/plus.png");

        if(source === 1){

            let curr = "";
            let inputs = $("div > span:first-child p", panel).find("input");

            $(this).find("td").each(function(index) {
                if (index === 1) {
                    curr = $(this).text().trim();
                }

                if (index === 0) return;

                let td = $(this).text().trim();
                let i = index - 1;

                if(inputs.eq(i).length){
                    inputs.eq(i).val(td);
                }
            });

            let save = $("span:nth-child(1) > p:nth-child(1) > span:nth-child(2)", panel);
            let btncont = $("span:nth-child(1) > p:nth-child(1) > span:nth-child(2)", panel);
            let cancel = $("span:nth-child(1) > p:nth-child(1) > span:nth-child(2) button:last-child", panel);

            $("button:first-child img", save).attr("src", "assets/confirm.png");
            $("button:first-child", save).attr("title", "Save");
            $("button:first-child", save).attr("data-id", id);

            btncont.css({"column-gap" : "1.5dvh"});
            cancel.css({"display" : "grid"});

            resetbtns(":first-child");

            cancel.on("click", function(e){
                e.preventDefault();

                $("button:first-child img", save).attr("src", "assets/plus.png");
                $("button:first-child", save).attr("title", "Add");
                $("button:first-child", save).removeAttr("data-id");
                btncont.css({"column-gap" : ""});
                cancel.css({"display" : ""});
                inputs.val("");
                $("tr", row).css("background-color", "initial");
            });

            save.on("click", "button[title=Save]", function(e){
                e.preventDefault();

                let block = $("div > span:first-child > p");
                var data = block.find("input, select, textarea").serializeArray();
                var formData = {};
                var hasEmpty = false;

                $.each(data, function (index, field) {
                    formData[field.name] = field.value;
                });

                let id = $(this).attr("data-id");

                edits(
                    curr,
                    formData["fsrc"],
                    function(confirmed){
                        if(!confirmed){
                            return;
                        }

                        let data = {
                            id: id,
                            fsrc: formData["fsrc"]
                        }

                        $.ajax({
                            url: "partials/bset/fund.php",
                            type: "POST",
                            dataType: "json",
                            data: {upfund: JSON.stringify(data)},
                            success: function (r) {

                                if(r.a === false){
                                    rem(r.r, false);
                                    return;
                                }

                                panel[0].reset();
                                rem(r.r);
                                loadTables();

                                $("button:first-child img", save).attr("src", "assets/plus.png");
                                $("button:first-child", save).attr("title", "Add");
                                $("button:first-child", save).removeAttr("data-id");
                                btncont.css({"column-gap" : ""});
                                cancel.css({"display" : ""});
                                $("tr", row).css("background-color", "initial");
                            },
                            error: function (xhr, status, error) {
                                console.log(xhr);
                            }
                        });
                    }
                );
            });

        }else if(source === 2){

            let curr = "";
            let inputs = $("div > span:nth-child(2) p", panel).find("input, textarea, select");

            $(this).find("td").each(function(index) {
                if (index === 2) {
                    curr = $(this).text().trim();
                }

                if (index === 0) return;

                let td = $(this).text().trim();
                let i = index - 1;

                let obj = inputs.eq(i);
                if(obj.length){
                    if(obj.is("select")){
                        obj.find("option").filter(function(){
                            return $(this).text().trim() === td;
                        }).prop("selected", true);
                    } else {
                        obj.val(td);
                    }
                }
            });

            let save = $("span:nth-child(2) p:first-child span:last-child", panel);
            let btncont = $("span:nth-child(2) p:first-child span:last-child", panel);
            let cancel = $("span:nth-child(2) p:first-child span:last-child button:last-child", panel);

            $("button:first-child img", save).attr("src", "assets/confirm.png");
            $("button:first-child", save).attr("title", "Save");
            $("button:first-child", save).attr("data-id", id);

            btncont.css({"column-gap" : "1.5dvh"});
            cancel.css({"display" : "grid"});

            resetbtns(":nth-child(2)");

            cancel.on("click", function(e){
                e.preventDefault();

                $("button:first-child img", save).attr("src", "assets/plus.png");
                $("button:first-child", save).attr("title", "Add");
                $("button:first-child", save).removeAttr("data-id");
                btncont.css({"column-gap" : ""});
                cancel.css({"display" : ""});
                panel[0].reset();
                $("tr", row).css("background-color", "initial");
            });

            save.on("click", "button[title=Save]",function(e){
                e.preventDefault();

                let block = $("div > span:nth-child(2) > p");
                var data = block.find("input, select, textarea").serializeArray();
                var formData = {};
                var hasEmpty = false;

                $.each(data, function (index, field) {
                    formData[field.name] = field.value;
                });

                let id = $(this).attr("data-id");

                edits(
                    curr,
                    formData["incsrc"],
                    function(confirmed){
                        if(!confirmed){
                            return;
                        }

                        let data = {
                            id: id,
                            data: formData,
                        }

                        $.ajax({
                            url: "partials/bset/fund.php",
                            type: "POST",
                            dataType: "json",
                            data: {upinc: JSON.stringify(data)},
                            success: function (r) {
                                if(r.a === false){
                                    rem(r.r, false);
                                    return;
                                }
                                form[0].reset();
                                rem(r.r);
                                loadTables();

                                $("button:first-child img", save).attr("src", "assets/plus.png");
                                $("button:first-child", save).attr("title", "Add");
                                $("button:first-child", save).removeAttr("data-id");
                                btncont.css({"column-gap" : ""});
                                cancel.css({"display" : ""});
                                $("tr", row).css("background-color", "initial");
                            },
                            error: function (xhr, status, error) {
                                console.log(xhr);
                            }
                        });
                    }
                );
            });

        }else if(source === 3){

            let curr = "";
            let inputs = $("div > span:nth-child(3) p", panel).find("input, textarea, select");

            $(this).find("td").each(function(index) {
                if (index === 1) {
                    curr = $(this).text().trim();
                }

                if (index === 0) return;

                let td = $(this).text().trim();
                let i = index - 1;

                let obj = inputs.eq(i);
                if(obj.length){
                    if(obj.is("select")){
                        obj.find("option").filter(function(){
                            return $(this).text().trim() === td;
                        }).prop("selected", true);
                    } else {
                        obj.val(td);
                    }
                }
            });

            let save = $("span:nth-child(3) p:first-child span:last-child", panel);
            let btncont = $("span:nth-child(3) p:first-child span:last-child", panel);
            let cancel = $("span:nth-child(3) p:first-child span:last-child button:last-child", panel);

            $("button:first-child img", save).attr("src", "assets/confirm.png");
            $("button:first-child", save).attr("title", "Save");
            $("button:first-child", save).attr("data-id", id);

            btncont.css({"column-gap" : "1.5dvh"});
            cancel.css({"display" : "grid"});

            resetbtns(":nth-child(3)");

            cancel.on("click", function(e){
                e.preventDefault();

                $("button:first-child img", save).attr("src", "assets/plus.png");
                $("button:first-child", save).attr("title", "Add");
                $("button:first-child", save).removeAttr("data-id");
                btncont.css({"column-gap" : ""});
                cancel.css({"display" : ""});
                panel[0].reset();
                $("tr", row).css("background-color", "initial");
            });

            save.on("click", "button[title=Save]", function(e){
                e.preventDefault();

                let block = $("div > span:nth-child(3) > p");
                var data = block.find("input, select, textarea").serializeArray();
                var formData = {};
                var hasEmpty = false;

                $.each(data, function (index, field) {
                    formData[field.name] = field.value;
                });

                let id = $(this).attr("data-id");

                edits(
                    curr,
                    formData["sem"],
                    function(confirmed){
                        if(!confirmed){
                            return;
                        }

                        let data = {
                            id: id,
                            data: formData,
                        }

                        $.ajax({
                            url: "partials/bset/fund.php",
                            type: "POST",
                            dataType: "json",
                            data: {upsem: JSON.stringify(data)},
                            success: function (r) {
                                form[0].reset();
                                rem(r.r);
                                loadTables();

                                $("button:first-child img", save).attr("src", "assets/plus.png");
                                $("button:first-child", save).attr("title", "Add");
                                $("button:first-child", save).removeAttr("data-id");
                                btncont.css({"column-gap" : ""});
                                cancel.css({"display" : ""});
                                $("tr", row).css("background-color", "initial");
                            },
                            error: function (xhr, status, error) {
                                console.log(xhr);
                            }
                        });
                    }
                );
            });
        }
    });

    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.href);
    }
});