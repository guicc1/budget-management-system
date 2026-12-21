$( function(){

    let sypan = $("div.sy-pan");

    let sytab = $("> div > div > table > tbody", sypan);

    let sysel = $("select[name=sy]");

    let selection = $("div[data-sy-pan] span:nth-child(2)");

    const startYear = 2000;
    const endYear   = 2050;

    const from = $("select[name=from]", selection);
    const to   = $("select[name=to]", selection);

    for (let y = startYear; y <= endYear; y++) {
        from.append(`<option value="${y}">${y}</option>`);
    }

    from.on("change", function () {
        let selected = parseInt($(this).val(), 10);
        let nextYear = selected + 1;

        to.empty();

        if (nextYear > endYear) {
            to.prop("disabled", true)
            .append(`<option disabled selected>No valid year</option>`);
            return;
        }

        to.prop("disabled", false)
        .append(`<option value="${nextYear}" selected>${nextYear}</option>`);
    });

    function loadSY(){
        sytab.load("partials/sy/sy-tab.php");
        sysel.load("partials/sy/sy-sel.php");

        from.prop("selectedIndex", 0);
        to.empty().append(`<option value="0" disabled selected>To</option>`);

        if(savedSY){
            sysel.val(savedSY);
        }
    }

    sypan.on("click", "> div[data-sy-pan] > span:last-child > button:last-child", function(){
        sypan.fadeOut(100);
    });

    sypan.on("click", "> div[data-sy-pan] > span:last-child > button:first-child", function(){

        let from = $("select[name=from]", selection).val();
        let to = $("select[name=to]", selection).val();

        let sy = (from + "-" + to).replace(/\s+/g, '').trim();

        if(!from || from === "0" || !to || !to === "0"){
            rem("Select a year range to add");
            return;
        }

        $.ajax({
            url: "partials/sy/sy-res.php",
            type: "POST",
            dataType: "json",
            data: {sy: sy},
            success: function(r){
                rem(r.r, false);
                loadSY();
            },
            error: function(xhr, status, error){
                console.error("Error:", error);
            }
        });
    });

    sytab.on("click", "tr:not([data-no]) > td:last-child > button", function(e){
        e.preventDefault();

        let sy = $(this).data("sy");
        let id = $(this).data("id");

        alertMsg(
            `Delete School Year : ${sy}`,
            `<p style="text-align:center">System detected that removing this might affect some other data. <br/>
            <strong><sub> Are you sure you want to continue removing S.Y. ${sy}? <br/>
            Once removed, it cannot be undone. </sub></strong></p>`,
            "Cancel",
            "Proceed",
            2,
            function(conf){
                if(!conf){
                    return;
                }

                let delsy = {
                    sy: sy,
                    id: id
                }

                $.ajax({
                    url: "partials/sy/sy-res.php",
                    type: "POST",
                    dataType: "json",
                    data: {delsy: delsy},
                    success: function(r){
                        rem(r.r + " Refresh page if not updated.", false);
                        loadSY();
                    },
                    error: function(xhr, status, error){
                        console.error("Error:", error);
                    }
                });
            }
        )
    });
});