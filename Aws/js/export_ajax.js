function export_data()
{
    

    // if ($('.export_checkbox:checked').length === 0) {
    //     $.notifyBar({cssClass: "error", html: "please select atleast one checkbox." ,delay: 3000});
    //     return;
    // }

    var selected_id = [];
    if ($('.export_checkbox:checked').length > 0) 
    {
        $('.export_checkbox:checked').each(function()
        { 
            selected_id.push($(this).val());
        })
   }

   // var export_all_data = (selected_id.length === 0);

        $.ajax({
            type      : 'POST',
            url       : '../app/export_csv_file.php',
            data      : {selected_id    : selected_id },
            //dataType: 'json',
            //contentType: "application/json",
            //processData: false,
            //contentType: false,
            //cache:false,
            success   : function(data)
            {
                var result = JSON.parse(data);
                if (result.status === 'success') 
                {
                    //  alert(response.message);
                    //showAlert(result.message, 'success');
                    $.notifyBar({cssClass: "success", html: result.message ,delay: 3000});
                }
                else 
                {
                    // alert(response.message);
                    //showAlert(result.message, 'danger');
                    $.notifyBar({cssClass: "error", html: result.message ,delay: 3000});
                }
            },
            // error: function(xhr, status, error) {
            //      console.error(xhr, status, error);
            // }
        });
    
}
