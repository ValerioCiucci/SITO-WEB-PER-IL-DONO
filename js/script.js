
if ($(".mregister .error-message[pid='1']").length > 0) {
    $('input[name="email"]').addClass('red');
}

if ($(".mregister .error-message[pid='2']").length > 0) {
    $('input[name="date"]').addClass('red');
}

if ($(".mregister .error-message[pid='3']").length > 0) {
    $('input[name="date"]').addClass('red');
}

flag=true;
$("#show-password").click(function(){

    if(flag==true){
$("img").attr("src","img/hide-password.png")
flag=false;
    }
    else{
        $("img").attr("src","img/show-password.png")
flag=true;

    }

})