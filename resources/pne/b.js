$(function(){

    let xpntab = $("div.main-content.pne > div:nth-child(1) > div > div > div:nth-child(1) > span > table > tbody");
    let uacstab = $("div.main-content.pne > div:nth-child(1) > div > div > div:nth-child(2) > span:nth-child(1) > table");
    let bgttab = $("div.main-content.pne > div:nth-child(1) > div > div > div:nth-child(2) > span:nth-child(2) > table");

    let form = $("#classform");

    let frmpanel = $("div.main-content.pne > div.header-content.pne > div:nth-child(2) > form#forms");

    let classn, subid, clsid = "";

    let cusBox = $("div[data-pne-cus]");

    frmpanel.on("click", "div > p:last-child > span > img", function(){
        cusBox.fadeIn(100).css({"display" : "grid"});
        $("div.main-content.pne").css({"overflow" : "hidden"});
    });

    let cuspanel = $("div.cus-panel");

    cuspanel.on("click", "p:last-child button", function(){
        cusBox.fadeOut(100);
        $("div.main-content.pne").removeAttr("style");
        // rem("This page will refresh in a bit. Please wait...", true);
    });

    let subedit = $("#classform > span:nth-child(1) > p:nth-child(1) > span:nth-child(2) > button:nth-child(1)");
    let subcancel = $("#classform > span:nth-child(1) > p:nth-child(1) > span:nth-child(2) > button:nth-child(2)");

    function loadTotals(){
        let estinc = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(1) > p:nth-child(2)");
        let estexp = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(2) > p:nth-child(2)");
        let bal = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(3) > p:nth-child(2)");

        let totals = $("> div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(4)");
        let estpop = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(1) > div");

        let tab = $("div.main-content.pne > div.header-content.pne > div:nth-child(5) > div > table > tbody");

        let tbrec = $("div.main-content.pne > div:nth-child(3) > div.header-content.rec > div.form-container.rec > div > table > tbody");

        estinc.load("estinc.php");
        estexp.load("estexp.php");
        estpop.load("estincpop.php");
        bal.load("partials/bset/balance.php");
        totals.load("partials/bset/totals.php");
        tab.load("partials/records/filters.php");
        tbrec.load("filters.php");
    }

    function loadSubs(){
        let subtab = $("div.main-content.pne > div:nth-child(1) > div > div > div:nth-child(2) > span:nth-child(1) > table > tbody");

        subtab.load("uacstab.php");
        frmpanel.load("frmpanel.php");

        loadTotals();

        $("tr", xpntab).css("background-color", "");
        $("span:nth-child(1) > p:nth-child(2) > span:nth-child(2)", form).html("No expense class selected");
    }

    function editBtn(){
        $("img", subedit).attr("src", "assets/confirm.png");

        subedit.attr("title", "Confirm");
        subcancel.attr("disabled", false);
        subcancel.css("filter", "invert(0)");
    }

    function cancelBtn(){
        $("img", subedit).attr("src", "assets/plus.png");

        subedit.attr("title", "Add");
        subcancel.attr("disabled", true);
        subcancel.css("filter", "invert(50%)");
    }

    xpntab.on("click", "tr:not(tr[data-no])", function(){
        $("tr", xpntab).css("background-color", "transparent");
        $(this).css("background-color", "rgb(2, 96, 63, .3)");

        let id = $(this).data("id");
        clsid = id;
        classn = $("td", this).html();

        $("span:nth-child(1) > p:nth-child(2) > span:nth-child(2)", form).html(classn);

        $.ajax({
            url: "uacstab.php",
            type: "POST",
            data: {settab: id},
            success: function(r){
                $("tbody", uacstab).html(r);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    // sub-class

    uacstab.on("click", "tr:not([data-no])", function(e){
        e.stopPropagation();

        $("tr", uacstab).css("background-color", "transparent");
        $(this).css("background-color", "rgb(2, 96, 63, .3)");

        let code = $("td:first-child", this).html();
        let sub = $("td:nth-child(2)", this).html();

        let incode = $("span:first-child input[name=code]", form);
        let inserv = $("span:first-child input[name=serv]", form);

        incode.val(code);
        inserv.val(sub);

        editBtn();

        subid = $(this).data("id");
    });

    ///// add sub-class

    subedit.on("click", function(e){

        e.preventDefault();

        var data = form.serializeArray();
        var formData = {};
        var hasEmpty = false;

        $.each(data, function (index, field) {
            if (!field.value.trim()) {
                hasEmpty = true;
            }

            formData[field.name] = field.value.trim();
        });

        if(!formData["code"] || !formData["serv"]){
            rem("Complete the form first or press cancel to discard.", false);
            return;
        }

        if($(this).attr("title") === "Confirm"){

            $.ajax({
                url: "partials/pne/subclass.php",
                type: "POST",
                dataType: "json",
                data: {
                    ...formData,
                    subid: subid,
                },
                success: function(r){

                    if(r.a === false){
                        rem(r.r + " Click cancel or refresh page.", false);
                        return;
                    }

                    rem(r.r, false);
                    form[0].reset();
                    cancelBtn();
                    loadSubs();
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });

        }else{

            if(!clsid || clsid === ""){
                rem("Select an expense class to reference this sub-class with");
                return;
            }

            $.ajax({
                url: "partials/pne/subclass.php",
                type: "POST",
                dataType: "json",
                data: {
                    addsub: formData,
                    clsid: clsid
                },
                success: function(r){

                    if(r.a === false){
                        rem(r.r + " Click cancel or refresh page.", false);
                        return;
                    }

                    rem(r.r, false);
                    form[0].reset();
                    cancelBtn();
                    loadSubs();
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });
        }
    });

    subcancel.on("click", function(e){
        e.preventDefault();
        form[0].reset();
        cancelBtn();
        loadSubs();
        cancelBtn();
    });

    // bgt

    let bgtid = "";

    let subedit1 = $("#classform > span:nth-child(2) > p:nth-child(1) > span:nth-child(2) > button:nth-child(1)");
    let subcancel1 = $("#classform > span:nth-child(2) > p:nth-child(1) > span:nth-child(2) > button:nth-child(2)");

    function loadSubs1(){
        let subtab = $("div.main-content.pne > div:nth-child(1) > div > div > div:nth-child(2) > span:nth-child(2) > table > tbody");

        subtab.load("bgttab.php");
    }

    function editBtn1(){
        $("img", subedit1).attr("src", "assets/confirm.png");

        subedit1.attr("title", "Confirm");
        subcancel1.attr("disabled", false);
        subcancel1.css("filter", "invert(0)");
    }

    function cancelBtn1(){
        $("img", subedit1).attr("src", "assets/plus.png");

        subedit1.attr("title", "Add");
        subcancel1.attr("disabled", true);
        subcancel1.css("filter", "invert(50%)");
    }

    bgttab.on("click", "tr:not([data-no])", function(e){
        e.stopPropagation();

        $("tr", bgttab).css("background-color", "transparent");
        $(this).css("background-color", "rgb(2, 96, 63, .3)");

        let name = $("td:first-child", this).html();

        let bgt = $("span:last-child input[name=bgt]", form);

        bgt.val(name);

        editBtn1();

        bgtid = $(this).data("id");
    });

    ///// add bgt

    subedit1.on("click", function(e){

        e.preventDefault();

        var data = form.serializeArray();
        var formData = {};
        var hasEmpty = false;

        $.each(data, function (index, field) {
            if (!field.value.trim()) {
                hasEmpty = true;
            }

            formData[field.name] = field.value.trim();
        });

        if(!formData["bgt"]){
            rem("Enter a valid budget class first", false);
            return;
        }

        if($(this).attr("title") === "Confirm"){

            $.ajax({
                url: "partials/pne/subclass.php",
                type: "POST",
                dataType: "json",
                data: {
                    ...formData,
                    bgtid: bgtid
                },
                success: function(r){
                    if(r.a === false){
                        rem(r.r + " Click cancel or refresh page.", false);
                        return;
                    }

                    rem(r.r, false);
                    form[0].reset();
                    cancelBtn1();
                    loadSubs1();
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });

        }else{

            $.ajax({
                url: "partials/pne/subclass.php",
                type: "POST",
                dataType: "json",
                data: {
                    addbgt: formData,
                },
                success: function(r){
                    if(r.a === false){
                        rem(r.r + " Click cancel or refresh page.", false);
                        return;
                    }

                    rem(r.r, false);
                    form[0].reset();
                    cancelBtn1();
                    loadSubs1();
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });
        }
    });

    subcancel1.on("click", function(e){
        e.preventDefault();
        form[0].reset();
        loadSubs1();
        cancelBtn1();
    });

    //// delete subclass

    uacstab.on("click", "tr:not([data-no]) td:last-child button", function(){
        let id = $(this).attr("id");

        $.ajax({
            url: "partials/pne/subclass.php",
            type: "POST",
            dataType: "json",
            data: {
                delsub: id,
            },
            success: function(r){
                rem(r.r, false);
                form[0].reset();
                cancelBtn();
                loadSubs();
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    //// delete bgt

    bgttab.on("click", "tr:not([data-no]) td:last-child button", function(){
        let id = $(this).attr("id");

        $.ajax({
            url: "partials/pne/subclass.php",
            type: "POST",
            dataType: "json",
            data: {
                delbgt: id,
            },
            success: function(r){
                rem(r.r, false);
                form[0].reset();
                cancelBtn1();
                loadSubs1();
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });
});