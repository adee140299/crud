function forgot_pass_email_vari()
{
    $('#forgot_pass_form').parsley();
    $('#forgot_pass_form').on('submit', function (e)
    {
        e.preventDefault();
        var f = $(this);
        f.parsley().validate();
        if(f.parsley().isValid())
        {  
            var user_email      = $('#user_email').val();
            

            $.ajax({
                type     :  'POST',
                url      :  '../app/login_forgot_pass_email_match.php', 
                data     :  {user_email: user_email},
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
                    window.location.href = 'login_forgot_pass_otp_vari.php'; // Redirect after 2 seconds (adjust as needed)
                    }, 4000);
                    
                    } 
                    else if(result.status === 'failed')
                    {
                        // alert(result.message); // Display failure message
                        //showAlert(result.message, 'danger');
                        $.notifyBar({cssClass: "error", html: result.message ,delay: 3000});
                    }
                    
                },
               
            }); 
        }
        
    
});
}