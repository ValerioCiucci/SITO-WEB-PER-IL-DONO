
if ($(".mregister .error-message[pid='1']").length > 0) {
    $('input[name="email"]').addClass('red');
    $('input[name="password"]').addClass('red');
}



flag=true;
$(".toggle-password").click(function(){

    if(flag==true){
$("span img").attr("src","img/eye-slash-svgrepo-com.svg")
$("input[name='password']").attr("type","text");
flag=false;
    }
    else{
        $("span img").attr("src","img/eye-svgrepo-com.svg")
        $("input[name='password']").attr("type","password");
flag=true;

    }

})