$( function(){
    let reset = $("form#forgot");

    let notif = $("form#forgot p#notif");

    const regex = /^(?=.*[A-Z])(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}$/;

    let cansubmit = false;

    reset.on("input focusin", "input[name=user]", function(){
        let user = $(this).val();
        let npass = $("input[name=npass]", reset);

        if(!user){
            npass.attr("readonly", true);
            npass.removeAttr("style");
            return;
        }

        $.ajax({
            url: "reset.php",
            type: "POST",
            dataType: "json",
            data: {
                fuser: user
            },
            success: function(r){
                if(r.a === true){
                    notif.html(r.r);
                    npass.attr("readonly", false);
                    npass.css({"background-color" : "white"});
                }else{
                    npass.attr("readonly", true);
                    npass.removeAttr("style");
                    notif.html(r.r);
                }
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    });

    reset.on("input focusin", "input[name=npass]", function(){
        let npass = $(this).val();
        let cpass = $("input[name=cpass]", reset);

        if(!regex.test(npass)){
            notif.html("Password must be at least 8 characters, include 1 uppercase letter and 1 symbol");
            cpass.attr("readonly", true);
            cpass.removeAttr("style");
        }else{
            notif.html("Confirm your new password");
            cpass.attr("readonly", false);
            cpass.css({"background-color" : "white"});
        }
    });

    reset.on("input focusin", "input[name=cpass]", function(){
        let cpass = $(this).val();
        let npass = $("input[name=npass]", reset);

        if(cpass !== npass.val()){
            notif.html("Password do not match");
            cansubmit = false;
        }else{
            notif.html("Password matched! Click reset to continue.");
            cansubmit = true;
        }
    });

    reset.on("submit", function (e) {
        e.preventDefault();

        let user  = $("input[name=user]", reset).val().trim();
        let cpass = $("input[name=cpass]", reset).val().trim();

        if (!cansubmit || user === "" || cpass === "") {
            notif.html("Please complete the details to continue.");
            return;
        }

        $.ajax({
            url: "reset.php",
            type: "POST",
            dataType: "json",
            data: {
                fuser1: user,
                fcpass: cpass
            },
            success: function (r) {
                notif.html(r.r);

                if (r.a === true) {
                    setTimeout(() => {
                        location.href = "index.php?reset=successful";
                    }, 2000);
                } else {
                    setTimeout(() => {
                        location.href = "index.php?reset=failed";
                    }, 2000);
                }
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    });

});