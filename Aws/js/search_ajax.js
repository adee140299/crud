$("#search").on("keyup",function (){
    var search_term = $(this).val();

    $.ajax({
         url     : "../app/ajax_live_search.php",
         type    : "POST",
         data    : {search:search_term},
         success : function(data){
            $("#table_data").html(data);
         }
    });

});