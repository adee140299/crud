function user_delete(delete_id)
{
    $.ajax({
        type     :  'POST',
        url      :  '../app/delete_query.php', 
        data     :  {delete_id : delete_id},
        //dataType :  'json',
        // processData: false,
        // contentType: false,
        // enctype:'multipart/form-data',
        cache    :  false,
        success  :  function(data)
        {
            var result = JSON.parse(data);
            if (result.status === 'success')
            {
            $.notifyBar({cssClass: "success", html: result.message ,delay: 3000});
            setTimeout(function() {
                location.reload();
            }, 4000); // 4000 milliseconds = 4 seconds
            } 
            else 
            {
               $.notifyBar({cssClass: "error", html: result.message ,delay: 3000});
            }
        },
    });
}