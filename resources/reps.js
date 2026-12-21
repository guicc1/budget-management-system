$( function(){

    let reps = $("div.main-content.arc > div:last-of-type > span > p > span:nth-child(1) > select");
    let sys = $("div.main-content.arc > div:last-of-type > span > p > span:nth-child(2) > select");

    let cont = $("div.main-content.arc > div:last-of-type > div");

    let exp = $("div.main-content.arc > div:last-of-type > span > p > span:nth-child(3) > button");

    let cap = $("div.main-content.arc > div:last-of-type > div");

    reps.on("change", function(){
        let opt = $("option:selected", $(this)).val();
        let sy = $("option:selected", sys).val();

        let data = {
            rep: opt,
            sy: sy
        }

        console.log(data);

        if(!sy || sy === "0"){
            cap.html("<sup><i>Please select a report to generate</i></sup>");
            return;
        }

        if(!opt || opt === "0"){
            cap.html("<sup><i>Please select a school year</i></sup>");
            return;
        }

        $.ajax({
            url: "partials/reps/reps.php",
            type: "POST",
            data: {
                data: data
            },
            success: function(r){
                cont.html(r);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    sys.on("change", function(){
        let sy = $("option:selected", $(this)).val();
        let opt = $("option:selected", reps).val();

        let data = {
            rep: opt,
            sy: sy
        }

        console.log(data);

        if(!opt || opt === "0"){
            cap.html("<sup><i>Please select a report to generate</i></sup>");
            return;
        }

        if(!sy || sy === "0"){
            cap.html("<sup><i>Please select a school year</i></sup>");
            return;
        }

        $.ajax({
            url: "partials/reps/reps.php",
            type: "POST",
            data: {
                data: data,
            },
            success: function(r){
                cont.html(r);
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    // show password

    let pass = $("span.passInp");

    pass.on("click", "img", function () {
        const clickedImg  = $(this);
        const wrap        = clickedImg.closest(".passInp");
        const input       = $("input", wrap);

        const isPass = input.attr("type") === "password";

        $(".passInp input[type=text]").each(function () {
            $(this).attr("type", "password");
            $(this).siblings("img")
                .attr("src", "/assets/reveal.png")
                .attr("title", "Show Password");
        });

        if (isPass) {
            input.attr("type", "text");
            clickedImg
                .attr("src", "/assets/hide.png")
                .attr("title", "Hide Password");
        } else {
            input.attr("type", "password");
            clickedImg
                .attr("src", "/assets/reveal.png")
                .attr("title", "Show Password");
        }
    });
});