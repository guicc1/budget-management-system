$( function(){

    function loadTotals(){
        let estinc = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(1) > p:nth-child(2)");
        let estexp = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(2) > p:nth-child(2)");
        let bal = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(3) > p:nth-child(2)");

        let totals = $("> div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(4)");
        let estpop = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(1) > div");

        let bdown = $("div.main-content.pne > div:nth-child(3) > div.bdown > form");

        estinc.load("estinc.php");
        estexp.load("estexp.php");
        estpop.load("estincpop.php");
        bal.load("partials/bset/balance.php");
        totals.load("partials/bset/totals.php");
        bdown.load("bcont.php");
    }

    let tbrec = $("table tbody", "div.form-container.rec");

    let tab = $("div.main-content.pne > div.header-content.pne > div:nth-child(5) > div > table > tbody");

    let uac = $("div.form-container.form > p:nth-child(2) > span:nth-child(2) > span > span:nth-child(2) > i");

    $(document).on("input", "div.form input[name=total]", function () {
        let value = $(this).val();
    
        value = value.replace(/[^0-9.]/g, '');
    
        let parts = value.split('.');
    
        let integerPart = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    
        if (parts.length > 1) {
            value = integerPart + '.' + parts[1];
        } else {
            value = integerPart;
        }
    
        $(this).val(value);
    });

    let form = $("form#forms");

    let xpn = $("div.form-container.form select[name=xpn]", form);
    let sub = $("div.form-container.form select[name=sub]", form);

    let suborig = sub.html();

    form.on("change", "select[name=xpn]", function(){
        var id = $(this).val();

        $.ajax({
            url: "sub.php",
            type: "POST",
            data: {xpn: id},
            success: function(r){
                $("select[name=sub]", form).removeAttr("disabled");
                $("select[name=sub]", form).html(r);
                form.find("select[name=sub]").trigger("change");
            },
            error: function(xhr, status, error){
                console.error("Error:", error);
            }
        });
    });

    function resetSel(){
        let init = form.find("select[name=sy]").val();

        form[0].reset();

        form.find("select[name=sy]").val(init);
    }

    if(savedSY){
        form.find("select[name=sy]").val(savedSY);
    }

    form.on("change", "select[name=sub]", function(){
        let uacs = $(this).find("option:selected").data("id");
        $("p:nth-child(2) > span:nth-child(2) > span > span:nth-child(2) > i", form).html(uacs);
    });

    form.on("submit", function(e){
        e.preventDefault();

        var data = form.serializeArray();
        var formData = {};
        var hasEmpty = false;

        $.each(data, function (index, field) {
            if (field.value === null || field.value === "" || field.value.trim() === "" || field.value.trim() === "0") {
                hasEmpty = true;
            }

            formData[field.name] = field.value;
        });

        if (hasEmpty || !formData["fund"] || !formData["xpn"] || !formData["sub"] || !formData["bgt"]) {
            rem("You need to fill all the fields and selections before submission.", false);
            return;
        }

        if(formData["sy"] === 0 || !formData["sy"]){
            rem("Maybe no S.Y is selected or none has been added yet.", false);
            return;
        }

        $.ajax({
            url: "recsubmit.php",
            type: "POST",
            dataType: "json",
            data: {forms: JSON.stringify(formData)},
            success: function (r) {
                if(r.a === false){
                    rem(r.r, false);
                }else{
                    resetSel();
                    rem(r.r, false);
                    $("select[name=sub]", form).html(suborig);
                    $("select[name=sub]", form).attr("disabled", true);
                    tbrec.load("filters.php");
                    tab.load("partials/records/filters.php");
                    loadTotals();
                }
            },
            error: function (xhr, status, error) {
                rem("There\'s an error occured. Contact administrator.", false);
            }
        });
    });

    let filsrc = $("span#filsrc select");
    let filcls = $("span#filcls select");
    let filxpn = $("span#filxpn select");

    $(window).on("load", function(){
        tbrec.load("filters.php");
    });

    filsrc.on("change", function(){

        var src = $(this).val();
        var cls = filcls.val();
        var xpn = filxpn.val();


        $.ajax({
            url: "filters.php",
            type: "POST",
            data: {src: src, cls: cls, xpn: xpn},
            success: function (r) {
                tbrec.html(r);
                
            },
            error: function (xhr, status, error) {
                console.log(xhr);
            }
        });
    });

    filcls.on("change", function(){

        var src = filsrc.val();
        var cls = $(this).val();
        var xpn = filxpn.val();

        console.log(src + cls + xpn);

        $.ajax({
            url: "filters.php",
            type: "POST",
            data: {src: src, cls: cls, xpn: xpn},
            success: function (r) {
                tbrec.html(r);
            },
            error: function (xhr, status, error) {
                console.log(xhr);
            }
        });
    });

    filxpn.on("change", function(){

        var src = filsrc.val();
        var cls = filcls.val();
        var xpn = $(this).val();
        
        $.ajax({
            url: "filters.php",
            type: "POST",
            data: {src: src, cls: cls, xpn: xpn},
            success: function (r) {
                tbrec.html(r);
            },
            error: function (xhr, status, error) {
                console.log(xhr);
            }
        });
    });

    let reset = $("span#reset button");
    let slc = $("div.filters select");

    reset.click( function(){
        slc.prop("selectedIndex", 0);

        var src = filsrc.find("option:selected").val();
        var cls = filcls.find("option:selected").val();
        var xpn = filxpn.find("option:selected").val();

        console.log(src + cls + xpn);
        
        $.ajax({
            url: "filters.php",
            type: "POST",
            data: {src: src, cls: cls, xpn: xpn},
            success: function (r) {
                tbrec.html(r);
            },
            error: function (xhr, status, error) {
                console.log(xhr);
            }
        });
    });
});