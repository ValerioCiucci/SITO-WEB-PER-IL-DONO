
if ($(".mregister .error-message[pid='1']").length > 0) {
    $('input[name="email"]').addClass('red');
}

if ($(".mregister .error-message[pid='2']").length > 0) {
    $('input[name="date"]').addClass('red');
}