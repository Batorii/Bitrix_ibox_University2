$(document).ready(function() {

    $('select').chosen({width: "60%"});

    $('.ll-sum-table [data-toggle="toggle"]').change(function(){
        $('select').trigger("chosen:updated");
        $(this).parents().next('.hide').toggle();
    });
    $('#llSumTableOpenAll').click(function(){
        $('select').trigger("chosen:updated");
        if($(this).hasClass('open')){
            $('.ll-sum-table .hide').hide();
            $(this).removeClass('open');
            $(this).html(BX.message("SUM_TBL_SETTINGS_SHOW_DEPTS"));
        }else{
            $('.ll-sum-table .hide').show();
            $(this).addClass('open');
            $(this).html(BX.message("SUM_TBL_SETTINGS_HIDE_DEPTS"));
        }
    });
});
