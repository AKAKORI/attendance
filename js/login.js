function tryLogin()
{
    let un=$("#txtUsername").val();
    let pw=$("#txtPassword").val();
    if(un.trim()!=="" && pw.trim()!="")
    {
        //ajax call
        $.ajax({
            url:"ajaxhandler/loginAjax.php",
            type:"POST",
            dataType:"json",
            data:{user_name:un,password:pw,action:"verifyUser"},
            beforeSend:function(){
                //if you want to do something before making the call
                //alert("about to make an ajax call");
                $("#diverror").removeClass("applyerrordiv");
                $("#lockscreen").addClass("applylockscreen");
                
                //$("#errormessage").text("");
            },
            success:function(rv){
                //if ajax call was successfull, result will be in rv
                //alert(JSON.stringify(rv));
                $("#lockscreen").removeClass("applylockscreen");
                if(rv['status']=="ALL OK")
                {
                    document.location.replace("attendance.php");
                }
                else{
                     //alert(rv['status']);
                     $("#diverror").addClass("applyerrordiv");
                     $("#errormessage").text(rv['status']);
                }
            },
            error:function(){
                 //if call was unsuccessfull
                alert("oops something went wrong");

            },      
        })
    }
}
//load up the document on the browser before doin anything in here
$(function(e){
    //used this to capture the keyup event
    $(document).on("keyup","input",function(e){
        $("#diverror").removeClass("applyerrordiv");
        //$("#errormessage").text("");
        let un=$("#txtUsername").val();
        let pw=$("#txtPassword").val();
        if(un.trim()!=="" && pw.trim()!=="")
        {
            $("#btnLogin").removeClass("inactivecolor");
            $("#btnLogin").addClass("activecolor");
        }
        else{
            $("#btnLogin").removeClass("activecolor");
            $("#btnLogin").addClass("inactivecolor");
        }
    });
    $(document).on("click","#btnLogin",function(e){
        tryLogin();
    })
});