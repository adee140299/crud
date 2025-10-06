function otp_vari_fun()
{
    $('#otp_vari_form').on('submit', function (e)
    {
        e.preventDefault();
        var otp_login     = $('#otp').val();
        $.ajax({
                type     :  'POST',
                url      :  '../app/login_forgot_pass_otp_vari_ajax.php', 
                data     :  {otp: otp_login},
                //dataType :  'json',
                // processData: false,
                // contentType: false,
                // enctype:'multipart/form-data',
                //cache    :  false,
                success  :  function(data)
                {
                    var result = JSON.parse(data);
                    
                    if (result.status ==='success')
                    {
                    $.notifyBar({cssClass: "success", html: result.message ,delay: 3000});
                    setTimeout(function()
                    {
                    window.location.href = 'create_new_pass.php'; // Redirect after 4 seconds (adjust as needed)
                    }, 4000);
                    
                    } 
                    else if(result.status === 'failed')
                    {
                        $.notifyBar({cssClass: "error", html: result.message ,delay: 3000});
                    }
                    
                },
               
            }); 
        
        
    
});
}