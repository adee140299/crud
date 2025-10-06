
function create_new_pass_fun()
{
    $('#create_new_pass_form').parsley();
    $('#create_new_pass_form').on('submit', function (e)
    {
        e.preventDefault();
        var f = $(this);
        f.parsley().validate();
        if(f.parsley().isValid())
        {
        var new_password     = $('#new_password').val();
        $.ajax({
                type     :  'POST',
                url      :  '../app/create_new_pass_ajax.php', 
                data     :  {new_password:new_password},
                success  :  function(data)
                {
                    var result = JSON.parse(data);
                    if (result.status ==='success')
                    {
                    $.notifyBar({cssClass: "success", html: result.message ,delay: 3000});
                    setTimeout(function()
                    {
                    window.location.href = '../index.php'; // Redirect after 4 seconds (adjust as needed)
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