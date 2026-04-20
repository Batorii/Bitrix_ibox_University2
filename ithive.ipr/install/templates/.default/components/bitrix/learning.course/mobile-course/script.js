$(document).ready(function(){
    $(document).on('click', '.mobile-course-nav', function(){
        $('.learn-left-data').show();
        $('.overlay').show();
    });
    $(document).on('click', '.close-container', function(){
        $('.learn-left-data').hide();
        $('.overlay').hide();
    });
    $(document).on("click touchstart", function(event) {
        if ($(event.target).hasClass('overlay')) {
            $('.learn-left-data').hide();
            $('.overlay').hide();
        }
    });
});