$(document).ready(function(){
    $(document).on('click', '.send-cert', function(){
        $.ajax({
            type: "POST",
            url: '',
            data: {
                ACTION: 'CERT_SEND'
            },
            success: function(data) {
                alert(BX.message("ITHIVE_SERT_SEND"))
            }
        });
    });
});