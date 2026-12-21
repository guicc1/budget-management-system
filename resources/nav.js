$( function(){
    
    let close = $("div.login form.log p.close span:last-child");
    let logform = $("div.login");

    let lognav = $("a#logbtn");

    close.on("click", function(){
        logform.removeAttr("style");
    });

    lognav.on("click", function(){
        logform.css("display", "block");
    });


    // account mgmt

    let acc = $("a#accs");
    let accs = $("a.accs");

    acc.on("click", function(){
        if(accs.css("display") === "none"){
            $("img:last-child", acc).css({"rotate": "180deg"});
            accs.fadeIn(300).css("display", "grid");
        }else{
            $("img:last-child", acc).css({"rotate": "90deg"});
            accs.fadeIn(300).css("display", "none");
        }
    });

    let arc = $("div.main-content.req");

    let apptab = $("div.main-content.req > div:nth-child(2) > div:nth-child(2) > div:nth-child(2) > table > tbody");

    let dentab = $("div.main-content.req > div:nth-child(2) > div:nth-child(2) > div:nth-child(4) > table > tbody");

    let cont = $("div.main-content.req > div:nth-child(3) > form > div:not([data-new]) div:nth-child(2)");

    arc.on("click", "button[title=Archive]", function(e){
        e.preventDefault();

        $.ajax({
            url: "/partials/reqs/clear.php",
            type: "POST",
            dataType: "json",
            data: {
                arc: 1
            },
            success: function(r){
                rem(r.r, false);
                apptab.load("partials/reqs/stat-ad.php");
                dentab.load("partials/reqs/stat-ad1.php");
                cont.load("partials/reqs/dets.php");
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    })

    // dashboard
    let toggle = $("span#menu");

    let nav = $("div.nav-cont");

    if(toggle.css("display") === "grid"){
        toggle.on("click", function(){

            if (nav.is("[data-show]")) {
                nav.removeAttr("data-show").attr("data-hide", "");
                $("div", nav).fadeOut(300);
            } else {
                nav.removeAttr("data-hide").attr("data-show", "");
                $("div", nav).fadeIn(800);
            }
        });

        if (nav.is("[data-hide]")) {
            $("div", nav).fadeOut(300);
        } else {
            $("div", nav).fadeIn(800);
        }
    }

    let ext = $("span#ext button");
    let dets = $("div.main-content.req > div:nth-child(3)");

    dets.on("click", "span#ext button", function(e){
        e.preventDefault();
        dets.fadeOut(100);
    });

    let table = $("div.main-content.req > div:nth-child(2) > div:nth-child(1) > div > table > tbody");
    let conts = $("div.main-content.req > div:nth-child(3) > form > div[data-new] > div");

    function reset(form) {
        form.find("input, textarea").val("");

        form.find("input, textarea").prop("readonly", false);

        form.find("select").each(function () {
            this.selectedIndex = 0;
            $(this).prop("disabled", false);
        });
    }

    function disable(form){
        form.find("input, textarea").prop("readonly", true);

        form.find("select").each(function () {
            $(this).prop("disabled", true);
        });
    }

    $(document).ready(function(){
        
        if(dets.css("display") === "none"){
            
            table.on("click", "tr td:not(:last-child)", function(){
                dets.fadeIn(100).css("display", "grid");
                $("tr", table).css("background", "initial");
                $(this).css("background", "rgb(2, 96, 63, .3)");

                let id = $(this).data("id");

                $.ajax({
                    url: "partials/reqs/dets.php",
                    type: "POST",
                    data: {
                        dets: id,
                    },
                    success: function(r){
                        conts.html(r);
                    },
                    error: function(xhr){
                        console.log(xhr);
                    }
                });
            });

            
            let form = $("div.main-content.req > div:nth-child(3) > form");
            let newbtn = $("button[data-new]");

            newbtn.on("click", function(){
                dets.fadeIn(200);
                $("span:last-child", conts).css("display", "grid");
                $("button[data-clsnew]", conts).css("display", "none");
                reset(form);
            });

            let table1 = $("div.main-content.req > div:nth-child(2) > div:nth-child(1) > div > table > tbody");

            table1.on("click", "tr", function(){
                $("tr", table).css("background", "initial");
                $(this).css("background", "rgb(2, 96, 63, .3)");

                let id = $(this).data("id");

                $.ajax({
                    url: "partials/reqs/new-dets.php",
                    type: "POST",
                    data: {
                        dets: id,
                    },
                    success: function(r){
                        conts.html(r);
                        // $("span:last-child p:first-child button", conts)
                        // .prop("disabled", false)
                        // .css({"background-color": "rgb(31, 31, 31)"});

                        $("span:last-child p:last-child button", conts)
                        .attr("data-id", id);
                    },
                    error: function(xhr){
                        console.log(xhr);
                    }
                });
            });

            conts.on("click", "span:last-child p:first-child button", function(e){
                e.preventDefault();
                table.load("partials/reqs/user-det.php");
                conts.load("partials/reqs/new-dets.php");
                dets.fadeOut(100);
            });

            conts.on("click", "span:last-child p:last-child button", function(e){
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

                if(hasEmpty){
                    rem("Fill all fields first to proceed or press cancel to discard.", false);
                    return;
                }else if(!formData["fsrc"] || !formData["xcls"] || !formData["bcls"]){
                    rem("Fill all fields first to proceed or press cancel to discard.", false);
                    return;
                }

                dets.fadeOut(100);
            });

            let approved = $("div.main-content.req > div:nth-child(2) > div:nth-child(2) > div:nth-child(2) > table > tbody");

            let denied = $("div.main-content.req > div:nth-child(2) > div:nth-child(2) > div:nth-child(4) > table > tbody");

            let cont1 = $("div.main-content.req > div:nth-child(3) > form > div:not([data-new]) > div:nth-child(2)");

            approved.on("click", "tr", function(){

                $("tr", approved).css("background", "initial");
                $("tr", denied).css("background", "initial");
                $(this).css("background", "rgb(2, 96, 63, .3)");

                let id = $(this).data("id");

                if(!id){
                    return;
                }

                dets.fadeIn(100).css("display", "grid");

                $.ajax({
                    url: "partials/reqs/dets.php",
                    type: "POST",
                    data: {
                        dets: id,
                    },
                    success: function(r){
                        cont1.html(r);
                        disable(form);
                    },
                    error: function(xhr){
                        console.log(xhr);
                    }
                });
            });

            denied.on("click", "tr", function(){

                $("tr", denied).css("background", "initial");
                $("tr", approved).css("background", "initial");
                $(this).css("background", "rgb(2, 96, 63, .3)");

                let id = $(this).data("id");

                if(!id){
                    return;
                }

                dets.fadeIn(100).css("display", "grid");

                $.ajax({
                    url: "partials/reqs/dets.php",
                    type: "POST",
                    data: {
                        dets: id,
                    },
                    success: function(r){
                        cont1.html(r);
                        disable(form);
                    },
                    error: function(xhr){
                        console.log(xhr);
                    }
                });
            });

            $(document).on("click", "button[data-clsnew]", function(e){
                e.preventDefault();

                dets.fadeOut(200);
                $(this).css("display", "none");
                reset(form);
            });

            $(document).on("click", "button[data-clsnew1]", function(e){
                e.preventDefault();

                dets.fadeOut(200);
                $(this).css("display", "none");
                reset(form);
            });
        }
    });
});