<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel = "stylesheet" href = "../Aws/css/create_new_pass.css">
    <link rel="stylesheet" href="../Aws/Basic-Twitter-like-Notify-Bar-Plugin-with-jQuery/css/jquery.notifyBar.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <form id = "create_new_pass_form"action = "" method = "POST" data-parsley-validate>
    <div class = "form_div1">
        <h1 id = "new_password_heading">Create New Password</h1>
        <label>enter new password:</label>
        <input  id = "new_password" class = "form-control" type = "password" placeholder = "enter new password" data-parsley-trigger = "keydown" data-parsley-minlength = "4" required><br><br>
        <label>confirm password:</label>
        <input id = "confirm_password" class = "form-control" type = "password" placeholder = "confirm password" data-parsley-trigger = "keydown" data-parsley-equalto = "#new_password" required ><br>
        <input type="checkbox" onclick="myFunction()"><label class = "show_pass_label">Show Password</label><br>
        <input class = "btn btn-danger" type = "submit"  value = "submit" onclick = "create_new_pass_fun()">
    </div>
    <form>
    
    <script src = "https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src = "../Aws/Basic-Twitter-like-Notify-Bar-Plugin-with-jQuery/jquery.notifyBar.js"></script>
    <script src = "https://cdn.jsdelivr.net/npm/parsleyjs@2.9.2/dist/parsley.min.js"></script>
    <script src = "https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src = "https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    <script src = "../Aws/js/create_new_pass.js"></script>
    <script>
            function myFunction()
            {
                var x = document.getElementById("new_password");
                var y = document.getElementById("confirm_password");
                if (x.type === "password")
                {
                    x.type = "text";
                } 
                else
                {
                    x.type = "password";
                }
                
                if(y.type === "password")
                {
                    y.type = "text";
                } 
                else
                {
                    y.type = "password";
                }
            }
    </script>
</body>
</html>