$( function(){
    let panel = $("div.main-content.budget > div:nth-child(4) > form");

    let budtab = $("div.main-content.budget > div:nth-child(5) > div:first-child");
    let totstab = $("div.main-content.budget > div:nth-child(5) > div:last-child > div[data-totals]");

    function loadTotals(){
        let totalgaa = $("div.main-content.budget > div:nth-child(3) > div > div > span:nth-child(1) > p:nth-child(2)");
        let balance = $("div.main-content.budget > div:nth-child(3) > div > div > span:nth-child(2) > p:nth-child(2)");

        totalgaa.load("partials/bset/gaa.php");
        balance.load("partials/bset/balance.php");
    }

    function reset(){
        let init = panel.find("select[name=sy]").val();
        panel.find("input, select").not("select[name=fundsrc], select[name=sy]").prop("disabled", true);
        panel[0].reset();

        panel.find("select[name=sy]").val(init);
        $("select[name=sy]").val(init);
    }

    if(savedSY){
        panel.find("select[name=sy]").val(savedSY);
        $("select[name=sy]").val(savedSY);
    }

    // new entry

    function entry(data, mes, callback, c){
        alertMsg(
            `Existing entry detected: ${data}`,
            `${mes}`,
            "Overwrite",
            "Add",
            1,
            function (confirmed) {
                callback(confirmed);
            },
            true,
            c
        );
    }

    function delBudget(data, mes, callback, c){
        alertMsg(
            `Archive Entry: ${data}`,
            `${mes}`,
            "Cancel",
            "Archive",
            3,
            function (confirmed) {
                callback(confirmed);
            },
            false,
            c
        );
    }
    
    panel.off("submit").on("submit", function(e){
        e.preventDefault();

        var data = panel.serializeArray();
        var formData = {};
        var hasEmpty = false;

        $.each(data, function (index, field) {
            if (field.value === null || field.value === "" || field.value.trim() === "" || field.value.trim() === "0") {
                hasEmpty = true;
            }

            formData[field.name] = field.value;
        });

        if(hasEmpty){
            rem("Panel form cannot be empty or zero", false);
            return;
        }

        if(formData["sy"] === 0 || !formData["sy"]){
            rem("No school year has been selected or added yet", false);
            return;
        }

        formData["sy"] = panel
            .find('select[name="sy"] option:selected')
            .text()
            .trim();

        if(!formData["sy"]){
            rem("Choose a school year", false);
            return;
        }


        $.ajax({
            url: "partials/bset/bud-ins.php",
            type: "POST",
            dataType: "json",
            data: {data: JSON.stringify(formData)},
            success: function(r){
                if(r.c === 1){
                    entry(
                        r.d,
                        r.r,
                        function(confirmed){
                            
                            if(!confirmed){
                                $.ajax({
                                    url: "partials/bset/bud-ins.php",
                                    type: "POST",
                                    dataType: "json",
                                    data: {confirm: 2, new: JSON.stringify(formData)},
                                    success: function(r){
                                        reset();
                                        rem(r.r, false);
                                        budtab.load("partials/bset/tables.php");
                                        totstab.load("partials/bset/totals.php");
                                        loadTotals();
                                    },
                                    error: function(xhr, status, error){
                                        console.log(error);
                                    }
                                });

                                return;
                            }

                            $.ajax({
                                url: "partials/bset/bud-ins.php",
                                type: "POST",
                                dataType: "json",
                                data: {confirm: 1, new: JSON.stringify(formData)},
                                success: function(r){
                                    reset();
                                    rem(r.r, false);
                                    budtab.load("partials/bset/tables.php");
                                    totstab.load("partials/bset/totals.php");
                                    loadTotals();
                                },
                                error: function(xhr, status, error){
                                    console.log(xhr);
                                }
                            });
                        },
                        1
                    );
                }else{
                    reset();
                    rem(r.r, false);
                    budtab.load("partials/bset/tables.php");
                    totstab.load("partials/bset/totals.php");
                    loadTotals();
                }
            },
            error: function(xhr, status, error){
                console.log(xhr);
            }
        });
    });

    let del = $("div.main-content.budget > div:nth-child(5) > div");

    del.on("click", "table tbody tr td:last-child button", function(){
        let id = $(this).data("id");
        let data = $(this).data("d");

        delBudget(
            data,
            `Do you want to proceed archiving ${data}?`,
            function(confirmed){
                if(!confirmed){
                    return;
                }

                $.ajax({
                    url: "partials/bset/bud-ins.php",
                    type: "POST",
                    dataType: "json",
                    data: {del: JSON.stringify(id)},
                    success: function(r){
                        reset();
                        rem(r.r, false);
                        budtab.load("partials/bset/tables.php");
                        totstab.load("partials/bset/totals.php");
                        loadTotals();
                    },
                    error: function(xhr, status, error){
                        console.log(xhr);
                    }
                });
            }
        )
    });
});