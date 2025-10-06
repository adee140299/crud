<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <link rel = "stylesheet"  href = "./Aws/css/login.css">
        <link rel="stylesheet" href="./Aws/Basic-Twitter-like-Notify-Bar-Plugin-with-jQuery/css/jquery.notifyBar.css">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    </head>
    <body>
        <form id = "login_form" action = "" method = "POST" enctype = "multipart/form-data" data-parsley-validate>
            <div class = "form_div1">
                <h1 id = "login_heading">LOGIN</h1>
                <label class = "user_email_label">User Email<span>*</span>:</label>
                <input id = "user_email" class = "form-control" type = "text" placeholder = "user email*" data-parsley-type = "email" data-parsley-trigger = "keydown" data-parsley-required = "true"><br><br>
                <label class = "password_label">Password<span>*</span>:</label>
                <input id = "myInput" class = "form-control" type = "password" placeholder = "password*"  data-parsley-trigger = "keydown" data-parsley-minlength = "4" required><br><br>
                <input type="checkbox" onclick="myFunction()"><label class = "show_pass_label">Show Password</label><br>
                <a class = "forgot_password_anchor" href = "./Web/login_forgot_pass_email_vari.php">Forget Password</a><br><br>
                <input class = "btn btn-success" type = "submit" value = "LOGIN" onclick = "login()">
                <input class = "reset btn btn-primary" type = "reset" value = "RESET"><br>
                <label class = "signup_label">New user.<a class = "signup_anchor" href = "./Web/form.php">Signup</a></label>
            </div>
        </form>
        <script src = "https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        <script src = "./Aws/Basic-Twitter-like-Notify-Bar-Plugin-with-jQuery/jquery.notifyBar.js"></script>
        <script src = "https://cdn.jsdelivr.net/npm/parsleyjs@2.9.2/dist/parsley.min.js"></script>
        <script src = "./Aws/js/login_ajax.js"></script>
        <script src = "https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
        <script src = "https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
        <script>
            function myFunction()
            {
                var x = document.getElementById("myInput");
                if (x.type === "password")
                {
                    x.type = "text";
                } else
                {
                    x.type = "password";
                }
            }
        </script>
        <script src = "./Aws/js/login_ajax.js"></script>
    </body>
</html>