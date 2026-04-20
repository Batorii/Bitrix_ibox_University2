$(document).ready(function() {
    var fixCol = true;
    var tableOptions = {
        scrollY: 600,
        fixedHeader: true,
        scrollX: true,
        paging:   false,
        ordering: false,
        searching: false,
        info:     false
    };
    var table = $('.ll-sum-table').DataTable(tableOptions);
    var tableWidth = $('.ll-sum-table').outerWidth();
    var tableWrapWidth = $('.dataTables_wrapper').outerWidth();
    //Отменяем горизонтальный скролл если таблица меньше чем её обёртка
    if(tableWidth<=tableWrapWidth){
        table.destroy();
        tableOptions.scrollX = false;
        tableOptions.sScrollX = false;
        table = $('.ll-sum-table').DataTable(tableOptions);
        fixCol = false;
    }
    var tableHeight = $('.dataTables_scrollBody .ll-sum-table').outerHeight()+140;
    //Отменяем вертикальный скролл если таблица меньше чем её обёртка
    if(tableHeight < (tableOptions.scrollY+200)){

        table.destroy();
        tableOptions.scrollY = false;
        tableOptions.sScrollY = false;
        table = $('.ll-sum-table').DataTable(tableOptions);
    }
    /*
    if(fixCol){
        new $.fn.dataTable.FixedColumns( table, {
            fixedColumns:   {
                leftColumns: 1
            }
        });
    }
    */

    $('.ll-sum-table-filter select').chosen();

    $(document).on('click', '.department-row', function(e) {
        var obj = $(this);
        var depId = $(this).attr('data-dep');
        var params = {
            'ACTION' : 'GET_USERS',
            'DEP': depId,
            'PAGE': 1,
            'bx_hit_hash': 'Y'
        };

        if (obj.hasClass('show')) {
            obj.removeClass('show');
            $('[data-dep='+depId+']:not(.department-row)').hide();
        } else {
            obj.addClass('show');
            $('[data-dep='+depId+']:not(.department-row)').show();
        }

        if (obj.hasClass('added')) {
            return;
        }

        obj.addClass('added').addClass('show');

        $.ajax({
            url: "",
            type: "POST",
        	data: params,
            success: function(data) {
                obj.after(data);
        	}
        });
    });

    $(document).on('click', '.show-more', function(e) {
        var obj = $(this);
        var depId = $(this).attr('data-dep');
        var page = $(this).attr('data-page');
        var params = {
            'ACTION' : 'GET_USERS',
            'DEP': depId,
            'PAGE': page,
            'bx_hit_hash': 'Y'
        };

        if (obj.hasClass('added')) {
            return;
        }

        obj.addClass('added');

        $.ajax({
            url: "",
            type: "POST",
            data: params,
            success: function(data) {
                obj.after(data);
                obj.remove();
            }
        });
    });

    /*$('.ll-sum-table [data-toggle="toggle"]').change(function(){
        $(this).parents().next('.hide').toggle();
    });
    $('#llSumTableOpenAll').click(function(){
        if($(this).hasClass('open')){
            $('.ll-sum-table .hide').hide();
            $(this).removeClass('open');
            $(this).html('Развернуть подразделения');
        }else{
            $('.ll-sum-table .hide').show();
            $(this).addClass('open');
            $(this).html('Свернуть подразделения');
        }
    });*/
});
