$( function(){

    function loadTotals(){
        let totalgaa = $("div.main-content.budget > div:nth-child(3) > div > div > span:nth-child(1) > p:nth-child(2)");
        let balance = $("div.main-content.budget > div:nth-child(3) > div > div > span:nth-child(2) > p:nth-child(2)");

        let budtab = $("div.main-content.budget > div:nth-child(5) > div:first-child");
        let totstab = $("div.main-content.budget > div:nth-child(5) > div:last-child > div[data-totals]");

        let tuittab = $("div.main-content.budget > div:nth-child(6) > div:nth-child(1) > div");

        let estinc = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(1) > p:nth-child(2)");
        let estexp = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(2) > p:nth-child(2)");
        let bal = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(3) > p:nth-child(2)");

        let totals = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(4) > div[data-totals]");
        let estpop = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(1) > div");

        let tab = $("div.main-content.pne > div.header-content.pne > div:nth-child(5) > div > table > tbody");

        let tbrec = $("table tbody", "div.form-container.rec");

        tbrec.load("filters.php");
        tab.load("partials/records/filters.php");

        estinc.load("estinc.php");
        estexp.load("estexp.php");
        estpop.load("estincpop.php");
        bal.load("partials/bset/balance.php");
        totals.load("partials/bset/totals.php");

        totalgaa.load("partials/bset/gaa.php");
        balance.load("partials/bset/balance.php");
        budtab.load("partials/bset/tables.php");
        totstab.load("partials/bset/totals.php");
        tuittab.load("partials/bset/tuition.php");
    }

    let sy = $("div.main-content.budget > div:nth-child(4) > form > span:nth-child(2)");

    let val = "";

    $("select[name=sy]").on("change", function(){

        let sysel = $(this).val();

        $("select[name=sy]").val(sysel);

        val = sysel;

        $.ajax({
            url: "sy-fil.php",
            type: "POST",
            data: {
                sy: sysel,
            },
            success: function(r){
                loadTotals();
            }
        });
    });

    const sySelect = $("select[name=sy]");

    if (savedSY && sySelect.find(`option[value="${savedSY}"]`).length) {
        sySelect.val(savedSY).trigger("change");
    } else {
        sySelect.prop("selectedIndex", 0).trigger("change");
    }

    //// Add signatories function

    let show = $("div.header-content.rep > span > p > span:nth-child(3) > button");

    let signtab = $("div[data-sign-pan]");

    let form = $("form[data-form]", signtab);

    let table = $("div[data-sign-pan] > div > div:nth-child(3) > div > table > tbody");

    let rowid = "";

    function loadTab(){
        table.load("partials/reps/signs.php");
    }

    signtab.on("click", "a", function(){
        signtab.fadeOut(100);
    });

    show.on("click", function(){
        signtab.fadeIn(150).css("display", "grid");
    });

    let btns = $("div.main-content.rep > div:nth-child(1) > div > div:nth-child(2) > form > p:nth-child(4)");

    let addbtn = $("button:first-of-type", btns);
    let savebtn = $("button:last-of-type", btns);

    function add(){
        addbtn.html("Cancel");

        savebtn.css({
            "display" : "block"
        });

        btns.css({
            "display" : "grid",
            "grid-template" : "minmax(0, 1fr) / repeat(2, minmax(0, 1fr))"
        })
    }

    function save(){
        addbtn.html("Add");
        
        savebtn.css({
            "display" : "none"
        });

        btns.css({
            "display" : "",
            "grid-template" : ""
        })
    }

    let sel = $("select[name=sign]", form);
    let name = $("input[name=name]", form);
    let pos = $("input[name=pos]", form);

    function loadInfo(a, b, c){
        sel.val(a);
        name.val(b);
        pos.val(c);
    }

    table.on("click", "tr > td:last-child button[title=Edit]", function(e){
        rowid = $(this).prop("id");

        $("tr", table).css({"background-color" : "initial"});
        $(this).closest("tr").css("background-color", "rgba(2, 96, 63, .3)");

        if(!rowid){
            return;
        }

        add();

        $.ajax({
            url: "partials/reps/edit.php",
            type: "POST",
            dataType: "json",
            data: {
                sel: rowid,
            },
            success: function(r){
                if(r.r === 1){
                    loadInfo(
                        r.a,
                        r.b,
                        r.c
                    )
                }else{
                    rem(r.r, false);
                }
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    table.on("click", "tr > td:last-child button[title=Remove]", function(e){
        rowid = $(this).prop("id");
        let name = $(this).data("n");

        $("tr", table).css({"background-color" : "initial"});
        $(this).closest("tr").css("background-color", "rgba(2, 96, 63, .3)");

        if(!rowid){
            return;
        }

        save();

        alertMsg(
            `Remove Signatory : ${name}`,
            `You are about to remove ${name} as a signatory. <br />
            You can re-add this anytime. Continue?`,
            "Cancel",
            "Remove",
            3,
            function(e){
                if(!e){
                    return;
                }

                $.ajax({
                    url: "partials/reps/edit.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        del: rowid,
                    },
                    success: function(r){
                        rem(r.r, false);
                        loadTab();
                        form[0].reset();
                    },
                    error: function(xhr){
                        console.log(xhr);
                    }
                });
            }
        )
    });

    btns.on("click", "button:first-of-type", function(e){
        e.preventDefault();

        var data = form.serializeArray();
        var formData = {};
        var hasEmpty = false;

        $.each(data, function (index, field) {
            if (!field.value.trim()) {
                hasEmpty = true;
            }

            formData[field.name] = field.value;
        });

        if(!formData["sign"]){
            rem("Choose a signature tag", false);
            return;
        }

        if(hasEmpty){
            rem("Fill out the form to continue", false);
            return;
        }

        if($(this).text().trim() === "Cancel"){
            $("tr", table).css("background-color", "");
            form[0].reset();
            save();
            return;
        }

        $.ajax({
            url: "partials/reps/edit.php",
            type: "POST",
            dataType: "json",
            data: {
                add: JSON.stringify(formData),
            },
            success: function(r){
                if(r.a === 1){
                    rem("New signatory: " + r.r, false);
                    form[0].reset();
                    loadTab();
                }else{
                    rem(r.r, false);
                }
                
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    btns.on("click", "button:last-of-type", function(e){
        e.preventDefault();

        var data = form.serializeArray();
        var formData = {};
        var hasEmpty = false;

        $.each(data, function (index, field) {
            if (!field.value.trim()) {
                hasEmpty = true;
            }

            formData[field.name] = field.value;
        });

        if(!formData["sign"]){
            rem("Choose a signature tag", false);
            return;
        }

        if(hasEmpty){
            rem("Fill out the form to continue", false);
            return;
        }

        $.ajax({
            url: "partials/reps/edit.php",
            type: "POST",
            dataType: "json",
            data: {
                edit: JSON.stringify(formData),
                id: rowid
            },
            success: function(r){
                if(r.a === 1){
                    rem("Signatory updated: " + r.r, false);
                    form[0].reset();
                    loadTab();
                    save();
                }else{
                    rem(r.r, false);
                }
                
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });
});