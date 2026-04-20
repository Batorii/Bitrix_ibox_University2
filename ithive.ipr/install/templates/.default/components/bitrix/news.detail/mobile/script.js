BX.ready(function(){
    var obImageView = BX.viewElementBind(
        'news-photo',
        {showTitle: true, lockScroll: false},
        function(node){
            return BX.type.isElementNode(node) && (node.getAttribute('data-bx-viewer') || node.getAttribute('data-bx-image'));
        }
    );
});