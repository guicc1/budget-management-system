$( function(){
    let cont = $("div.main-content.req > div:nth-child(3) > form > div[data-new] > div");

    let table = $("body > div.container > div.main-content.req > div:nth-child(2) > div:nth-child(1) > div > table > tbody");

    let form = $("div.main-content.req > div:nth-child(3) > form");

    let approved = $("body > div.container > div.main-content.req > div:nth-child(2) > div:nth-child(2) > div:nth-child(2) > table > tbody");

    let denied = $("body > div.container > div.main-content.req > div:nth-child(2) > div:nth-child(2) > div:nth-child(4) > table > tbody");

    $(window).on("load", function(){
        cont.load("partials/reqs/new-dets.php");
    });

    function hasEmptyField(form) {
        let empty = false;

        $("input, select", form).each(function () {
            const el = $(this);

            if (el.is("select")) {
                if (el.prop("selectedIndex") === 0) {
                    empty = true;
                    return false;
                }
            } else {
                if (!el.val()) {
                    empty = true;
                    return false;
                }
            }
        });

        return empty;
    }

    $(document).on(
        "click",
        "div.main-content.req > div:nth-child(2) > div:nth-child(1) > div > table > tbody tr",
        function () {

            let table = $(this).closest("tbody");

            $("tr", table).css("background", "initial");
            $(this).css("background", "rgb(2, 96, 63, .3)");

            let id = $(this).data("id");

            $.ajax({
                url: "partials/reqs/new-dets.php",
                type: "POST",
                data: { dets: id },
                success: function (r) {
                    cont.html(r);

                    $("span:last-child p:first-child button", cont)
                        .prop("disabled", false)
                        .css({ "background-color": "rgb(31,31,31)" });

                    $("span:last-child p:last-child button", cont)
                        .attr("data-id", id);

                    $("span:last-child", cont).css("display", "grid");
                    $("span#frmcls button[data-clsnew]", cont).css("display", "none");
                    $("span#frmcls1 button[data-clsnew1]", cont).css("display", "none");
                }
            });
        }
    );

    cont.on("click", "span:last-child p:first-child button", function(e){
        e.preventDefault();
        table.load("partials/reqs/user-det.php");
        cont.load("partials/reqs/new-dets.php");
    });

    table.on("click", "td:last-child button[data-user]", function(){
        let id = $(this).data("id");

        $.ajax({
            url: "partials/reqs/stats.php",
            type: "POST",
            dataType: "json",
            data: {
                udel: id,
            },
            success: function(r){
                table.load("partials/reqs/user-det.php");
                cont.load("partials/reqs/new-dets.php");
                rem(r.r);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    cont.on("click", "span:last-child p:last-child button", function(e){
        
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

        let id = $(this).data("id");

        // console.log(formData);

        if(!id){
            $.ajax({
                url: "partials/reqs/stats.php",
                type: "POST",
                dataType: "json",
                data: {
                    new: JSON.stringify(formData),
                },
                success: function(r){
                    table.load("partials/reqs/user-det.php");
                    cont.load("partials/reqs/new-dets.php");
                    rem(r.r);
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });
        }else{
            $.ajax({
                url: "partials/reqs/stats.php",
                type: "POST",
                dataType: "json",
                data: {
                    save: JSON.stringify(formData),
                    uid: id
                },
                success: function(r){
                    table.load("partials/reqs/user-det.php");
                    cont.load("partials/reqs/new-dets.php");
                    rem(r.r);
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });
        }
    });

    approved.on("click", "tr", function(){
        $("tr", approved).css("background", "initial");
        $("tr", denied).css("background", "initial");
        $(this).css("background", "rgb(2, 96, 63, .3)");

        let id = $(this).data("id");

        if(!id){
            return;
        }

        $.ajax({
            url: "partials/reqs/new-dets.php",
            type: "POST",
            data: {
                dets: id,
            },
            success: function(r){
                cont.html(r);
                $("span:last-child", cont).css("display", "none");
                $("span#frmcls button", cont).css("display", "grid");
                $("span#frmcls1 button", cont).css("display", "grid");

                form[0].reset();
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

        $.ajax({
            url: "partials/reqs/new-dets.php",
            type: "POST",
            data: {
                dets: id,
            },
            success: function(r){
                cont.html(r);
                $("span:last-child", cont).css("display", "none");
                $("span#frmcls button", cont).css("display", "grid");
                $("span#frmcls1 button", cont).css("display", "grid");

                form[0].reset();
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });
});