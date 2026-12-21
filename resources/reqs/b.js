$(function(){

    let cont = $("div.main-content.req > div:nth-child(3) > form > div:not([data-new]) div:nth-child(2)");

    let table = $("body > div.container > div.main-content.req > div:nth-child(2) > div:nth-child(1) > div > table > tbody");

    let approved = $("body > div.container > div.main-content.req > div:nth-child(2) > div:nth-child(2) > div:nth-child(2) > table > tbody");

    let denied = $("body > div.container > div.main-content.req > div:nth-child(2) > div:nth-child(2) > div:nth-child(4) > table > tbody");

    $(window).on("load", function(){
        cont.load("partials/reqs/dets.php");
    });

    table.on("click", "tr", function(){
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
                cont.html(r);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    approved.on("click", "tr", function(){
        $("tr", approved).css("background", "initial");
        $("tr", denied).css("background", "initial");
        $(this).css("background", "rgb(2, 96, 63, .3)");

        let id = $(this).data("id");

        $.ajax({
            url: "partials/reqs/dets.php",
            type: "POST",
            data: {
                dets: id,
            },
            success: function(r){
                cont.html(r);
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

        $.ajax({
            url: "partials/reqs/dets.php",
            type: "POST",
            data: {
                dets: id,
            },
            success: function(r){
                cont.html(r);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    // approve

    table.on("click", "td:last-child button:first-child:not([data-user])", function(){
        let id = $(this).data("id");

        $.ajax({
            url: "partials/reqs/stats.php",
            type: "POST",
            dataType: "json",
            data: {
                app: id,
            },
            success: function(r){
                table.load("partials/reqs/temp.php");
                approved.load("partials/reqs/stat-ad.php");
                denied.load("partials/reqs/stat-ad1.php");
                rem(r.r);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    // declined

    table.on("click", "td:last-child button:last-child:not([data-user])", function(){
        let id = $(this).data("id");

        $.ajax({
            url: "partials/reqs/stats.php",
            type: "POST",
            dataType: "json",
            data: {
                del: id,
            },
            success: function(r){
                table.load("partials/reqs/temp.php");
                approved.load("partials/reqs/stat-ad.php");
                denied.load("partials/reqs/stat-ad1.php");
                rem(r.r);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });
});