function rem(m, r){
    $("div[data-rem] span#caption").text(m);
    
    $("div[data-rem]").fadeIn(200).css({
        "display" : "block"
    }).stop(true, true).delay(1300).fadeOut(300, function(){
        if(r === true){
            location.reload();
        }else{
            return;
        }
    });
}

function alertMsg(title, msg, left, right, type, action, adtl, a){

    $("div[data-alert]").stop(true, true).fadeIn(100);

    $("body").css("overflow", "hidden");

    if(type === 1){
        image = "/assets/info-line.png";
        bgc = "#64B5F6";
    }else if(type === 2){
        image = "/assets/warn-line.png";
        bgc = "#F5CC47";
    }else if(type === 3){
        image = "/assets/ask-line.png";
        bgc = "#1f1f1f";
    }else{
        image = "/assets/success.png";
        bgc = "#3c7d3b";
        $("div[data-title] span#icon").css({"background-size": "90%"});
        $("div.action span#left").css({"visibility": "hidden"});
    }

    $("div[data-title] span#title").html(title);
    $("div.body span#message").html(msg);
    $("div.action span#left").html(left);
    $("div.action span#right").html(right);

    var btn = $("div.action span.btn");

    btn.off("click").on("click", function(){

        $("div[data-alert]").stop(true, true).fadeOut(100);
        $("body").css("overflow", "auto");

        if($(this).attr("id") === "adtl"){
            return;
        }

        if($(this).attr("id") === "left"){
            if(a === 1){
                action(false);
            }else{
                return;
            }
        }else{
            action(true);
        }
    });

    if(adtl === true){
        $("div.action span > span#adtl").css({"display" : "block"});
    }else{
        $("div.action span > span#adtl").css({"display" : ""});
    }

    $(document).on("keydown", function(e) {
        if (e.key === "Escape" || e.keyCode === 27) {
            $("div[data-alert]").stop(true, true).fadeOut(100);
            $("body").css("overflow", "auto");
        }
    });

    $("div[data-title] span#icon").css({"background-image": "url("+ image + ")"});
    $("div.action span#right").css({"background-color": bgc});
}

$(function (){

    var spcont = $("div.form-container");

    $(document).on("input", "input[type=text]:not(div.form input, form#accs input, form.log input, div[data-modal] input, div:nth-child(1) > span[data-users] input, div.main-content.req > div:nth-child(3) > form input:not(input[name=amt]), form#forgot input, form#classform input, div[data-s-l] form input, [data-deptbox] input)", function () {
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

    $("form.log").on("submit", function(e){
        e.preventDefault();
        var cpass = $("input[name=pass]", $(this));
        var user = $("input[name=user]", $(this));

        $.ajax({
            url: "/partials/log.php",
            type: "POST",
            dataType: "json",
            data: {
                pass: cpass.val(),
                user: user.val()
            },
            success: function(r){
                if(r.a === "success"){
                    rem(r.r, true);
                }else{
                    rem(r.r, false);
                }
            },
            error: function(xhr){
                console.log(xhr);
            }
        });

        $(this)[0].reset();
    });

    setInterval( function(){
        let time = $("div.dash div.mid2 span:first-child p:nth-child(3)");
        time.load("time.php");

        let date = $("div.dash div.mid2 span:first-child p:nth-child(2)");
        date.load("date.php");
    }, 1000);

    function loadTotals(){
        let totalgaa = $("div.main-content.dash-main > div > div.bot > span:nth-child(1) > p:nth-child(2)");
        let balance = $("div.main-content.dash-main > div > div.bot > span:nth-child(2) > p:nth-child(2)");

        totalgaa.load("partials/bset/gaa.php");
        balance.load("partials/bset/balance.php");
    }

    $(window).on("load", function(){
        loadTotals();
    });

    let reqsBtn = $("div.main-content.dash-main > div > div.top > span > span > img");
    let reqsBox = $("div.main-content.dash-main > div > div.top > div");

    reqsBtn.on("click", function(){
        reqsBox.css({"display" : "grid"});
    });

    reqsBox.on("click", "> span:last-child", function(){
        reqsBox.css({"display" : "none"});
    });

    reqsBox.on("click", "span:first-child > span:last-child", function(){

        let data = $("div.main-content.dash-main > div > div.top > div > span:nth-child(2)");
        let count = $("div.main-content.dash-main > div > div.top > span > sup");

        $.ajax({
            url: "/partials/reqs/clear.php",
            type: "POST",
            dataType: "json",
            data: {
                clr: 1
            },
            success: function(r){
                rem(r.r, false);
                data.load("notif.php");
                data.css({"column-gap" : "0"});
                count.load("notif-ct.php");
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });
});