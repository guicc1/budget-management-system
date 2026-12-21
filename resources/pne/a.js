$(function(){
    let filter = $("div.main-content.pne > div.header-content.pne > div:nth-child(4)");

    let tab = $("div.main-content.pne > div.header-content.pne > div:nth-child(5) > div > table > tbody");

    filter.on("change", "select", function(){
        let id = $(this).val();

        $.ajax({
            url: "partials/records/filters.php",
            type: "POST",
            data: {filter: id},
            success: function (r) {
                tab.html(r);
            },
            error: function (xhr, status, error) {
                rem("There\'s an error occured. Contact administrator.", false);
                console.log(error);
            }
        });
    });

    let view = $("body > div.container > div.main-content.pne > div > div:nth-child(3) > div:nth-child(1) > p:nth-child(1) > img");

    let pop = $("div[data-pop]").not("[data-pop=totals]");

    view.on("hover click", function(){
        pop.css({"display" : "grid"});
    });

    pop.on("click", "sub:last-child", function(){
        pop.css({"display" : "none"});
    });

    // others - for fund totals

    let btn = $("div[data-totals]")

    btn.on("click", "> div[data-tot-head] > img", function(){
        $("[data-pop=totals]").attr("style", "display: grid !important");
    });

    btn.on("click", "[data-pop=totals] sub:last-child", function(){
        $("[data-pop=totals]").removeAttr("style");
    });
});