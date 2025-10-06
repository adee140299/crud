function login()
{
    $('#login_form').parsley();
    $('#login_form').on('submit', function (e)
    {
        e.preventDefault();
        var f = $(this);
        f.parsley().validate();
        if(f.parsley().isValid())
        {  
            var user_email      = $('#user_email').val();
            var password        = $('#myInput').val();

            $.ajax({
                type     :  'POST',
                url      :  './app/login.php', 
                data     :  {
                                user_email: user_email,
                                password: password
                            },
                
                success  :  function(data)
                {
                    var result = JSON.parse(data);
                    
                    if (result.status ==='success')
                    {
                    $.notifyBar({cssClass: "success", html: result.message ,delay: 3000});
                    setTimeout(function()
                    {
                    window.location.href = './Web/display.php'; // Redirect after 4 seconds (adjust as needed)
                    }, 4000);

                    } 
                    else if(result.status === 'failed')
                    {
                        $.notifyBar({cssClass: "error", html: result.message ,delay: 3000});
                    }
                   
                },
            }); 
        }
        
    
});
}