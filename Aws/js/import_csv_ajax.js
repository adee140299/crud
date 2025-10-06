function import_csv_data()
{

    var fileInput = document.getElementById('csv_file');
    if (fileInput.files.length === 0) {
        $.notifyBar({cssClass: "error", html:"please select file first" ,delay: 3000});
        return;
    }

    var form         = $('#csv_form')[0];
    var form_data    = new FormData(form);
    $.ajax({
        type         : 'POST',
        url          : '../app/import_csv_file.php', 
        data         : form_data,
        //dataType: 'json',
        //contentType: "application/json",
        processData  : false,
        contentType  : false,
        //cache:false,
        success      : function(data)
        {
            console.log(data);
            var result = JSON.parse(data);
            if (result.status === 'success')
            {
             //alert(result.message);  // Display success message
            //showAlert(result.message, 'success');
            $.notifyBar({cssClass: "success", html: result.message ,delay: 3000});
            setTimeout(function() {
                location.reload();
            }, 4000); // 4000 milliseconds = 4 seconds
            
            }
            else
            {
                // alert(result.message); // Display failure message
                //showAlert(result.message, 'danger');
                $.notifyBar({cssClass: "error", html: result.message ,delay: 3000});
                setTimeout(function() {
                    location.reload();
                }, 4000); // 4000 milliseconds = 4 seconds
                
            }
        },
        
    })
}