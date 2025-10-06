function update_user_data(edit_id)
{
    $('#my_form').parsley();
    $('#my_form').on('submit', function (e)
    {
        e.preventDefault();
        var f = $(this);
        f.parsley().validate();
        if(f.parsley().isValid())
        {
            var form_data       = new FormData();  // Create a FormData object
            var first_name      = $('#fname').val();
            var last_name       = $('#lname').val();
            var age             = $('#age').val();
            var mobile_number   = $('#mobile_number').val();
            var email           = $('#email').val();
            var address         = $('#address').val();
            var country         = $('#country').val();
            var state           = $('#state').val();
            var city            = $('#city').val();
            var gender          = $('input[name="gender"]:checked').val(); // Updated selection for gender
            var hobbies         = $('input[name="hobbies[]"]:checked').map(function() 
                                    {
                                    return this.value;
                                    }).get().join(',');
            
            var qualification   = $('#qualification').val();
            var password        = $('#password').val();
            var cpassword       = $('#cpassword').val();
            
            //form_data.append('uploadfile', file_data);  
            form_data.append('first_name', first_name);
            form_data.append('last_name', last_name);
            form_data.append('age', age);
            form_data.append('mobile_number', mobile_number);
            form_data.append('email',email);
            form_data.append('address',address);
            form_data.append('country',country);
            form_data.append('state',state);
            form_data.append('city',city);
            form_data.append('gender',gender);
            form_data.append('hobbies',hobbies);
            form_data.append('qualification',qualification);
            form_data.append('password',password);
            form_data.append('cpass',cpassword);
            form_data.append('edit_id', edit_id);
    
            $.ajax({
              type          : 'POST',
              url           : '../app/update_data_submit.php', 
              data          : form_data,
             // dataType      : 'json',
              processData   : false,
              contentType   : false,
              cache         : false, 
              success       : function(data)
              {
                // Handle the response after validation
                var result = JSON.parse(data);
                if (result.status === "success")
                {
                    //alert(response.message);
                    $.notifyBar({cssClass: "success", html: result.message ,delay: 3000});
                    setTimeout(function() {
                        window.location.href = 'display.php'; // Redirect after 2 seconds (adjust as needed)
                    }, 4000);
                }
                else
                {
                    // Display error message(s)
                    //alert(response.message);
                    $.notifyBar({cssClass: "error", html: result.message ,delay: 3000});
                }
              },
              error          : function(xhr, status, error)
              {
                
              }
            
            });
        }
        else
        {
            e.preventDefault();
        }
    });
}
