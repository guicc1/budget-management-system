$( function(){

    function loadTotals(){
        let estinc = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(1) > p:nth-child(2)");
        let estexp = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(2) > p:nth-child(2)");
        let bal = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(3) > p:nth-child(2)");

        let totals = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(4) > div[data-totals]");
        let estpop = $("div.main-content.pne > div.header-content.pne > div:nth-child(3) > div:nth-child(1) > div");

        estinc.load("estinc.php");
        estexp.load("estexp.php");
        estpop.load("estincpop.php");
        bal.load("partials/bset/balance.php");
        totals.load("partials/bset/totals.php");
    }

    let tab = $("div.main-content.pne > div.header-content.pne > div:nth-child(5) > div > table > tbody");

    let tbrec = $("div.form-container.rec table tbody");

    let del = tbrec;

    del.on("click", "td:last-child button:last-child", function(){
        let id = $(this).data("id");

        $.ajax({
            url: "delrec.php",
            type: "POST",
            dataType: "json",
            data: {delrec: id},
            success: function (r) {
                rem(r.r, false);
                tbrec.load("filters.php");
                tab.load("partials/records/filters.php");
                loadTotals();
            },
            error: function (xhr, status, error) {
                rem("There\'s an error occured. Contact administrator.");
                console.log(xhr);
            }
        });
    })

    let bdown = $("div[data-addt-pne]");
    let main = $("div.main-content.pne");

    bdown.on("submit", "form.bdown", function (e) {
        e.preventDefault();

        let textarea = $("textarea:visible", this);

        let id = textarea.data("id");
        let cont = textarea.val().trim();

        let bdown = {
            id: id,
            cont: cont
        }

        let bdown3 = $("div.bdown");

         $.ajax({
            url: "bdown.php",
            type: "POST",
            dataType: "json",
            data: { bdown: JSON.stringify(bdown)},
            success: function (r) {
                rem(r.r, false);
                bdown3.fadeOut(200);
                main.css({"overflow" : "auto"});
            },
            error: function (xhr) {
                rem("There's an error occured. Contact administrator.");
                console.log(xhr);
            }
        });
    });


    tbrec.on("click", "td:last-child button:first-child", function(){
        let bdown2 = $("div.bdown", bdown);
        let id2 = $(this).data("id");

        let cont2 = $("textarea[data-id=" + id2 + "]", bdown2);

        $("textarea", bdown2).hide();

        bdown2.css({"display" : "block"});
        cont2.css({"display": "initial"});
        main.css({"overflow" : "hidden"});
    });

    bdown.on("click", "form.bdown button:first-child", function(e){
        let bdown3 = $("div.bdown", bdown);

        bdown3.hide();
        main.css({"overflow" : "auto"});
    });
});