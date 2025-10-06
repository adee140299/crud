<?php
    include ('../app/connection.php');
    //include ('submit_form.php');
?>
<!DOCTYPE html>
<html lang = "en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
        <title>Registration form</title>
        <link rel = "stylesheet" href = "../Aws/css/styles.css">
        <link rel="stylesheet" href="../Aws/Basic-Twitter-like-Notify-Bar-Plugin-with-jQuery/css/jquery.notifyBar.css">

        
    </head>

    <body class = "body">
        
        <form id = "my_form" action = "" method = "POST"  name = "myform" enctype = "multipart/form-data" >
            <div class = "form">
                <h1 class = "heading">Registration Form</h1>

                <label>First name:*</label>
                <input id = "fname" type = "text" name = "first_name" onkeydown = "return /[a-zA-Z]/i.test(event.key)" data-parsley-trigger = "keydown" data-parsley-required = "true" data-parsley-pattern = "/^[a-zA-Z-' ]*$/">
                <span id = "blankmsg"style = "color:red"></span><br>

                <label>Last name:</label>
                <input id = "lname" type = "text" name = "last_name" onkeydown = "return /[a-zA-Z]/i.test(event.key)" data-parsley-trigger = "keydown" data-parsley-pattern = "/^[a-zA-Z-' ]*$/">
                <span id = "emptymsg"style = "color:red"></span><br>

                <label class = "age">Age:</label>
                <input id = "age" class = "age_input" type = "text" name = "age" data-parsley-trigger = "keydown" data-parsley-type = "digits" data-parsley-range = "[1,120]" required >
                <span id = "empty_age_msg" style = "color:red"></span><br>

                <label class = "mobile">Mobile Number:</label>
                <input id = "mobile_number" type = "text" name = "mobile_number" data-parsley-trigger = "keydown" data-parsley-length = "[0,10]" required>
                <span id = "empty_mobile_number_msg" style = "color:red"></span><br>

                <label class = "email">email:</label>
                <input id = "email" type = "text" name = "email" value = "" data-parsley-type = "email" data-parsley-trigger = "keydown" required>
                <span id = "empty_email_msg"style = "color:red"></span><br>

                <label class = "address">Address:</label>
                <textarea id = "address" name = "address" ></textarea>
                <span id = "empty_address_msg" style = "color:red"></span><br><br>

                <div class = "select_csc">
                    <label class = "select_address">select country:</label>
                    <select id = "country" name = "country"  required>
                        <option>select country</label>
                    </select>
                    <span id = "empty_country_msg" style = "color:red"></span><br><br>

                    <label class = "select_address">select state:</label>
                    <select id = "state" name = "state"  required>
                        <option>select state</label>
                    </select>
                    <span id = "empty_state_msg" style = "color:red"></span><br><br>

                    <label class = "select_address">select city:</label>
                    <select id = "city" name = "city" required>
                        <option>select city</label>
                    </select>
                    <span id = "empty_city_msg"style = "color:red"></span><br><br>
                </div>

                <div class = "gender">
                    <label>Gender:</label>
                    
                    <input id = "gender1" class = "gender1" type = "radio" name = "gender" value = "male" data-parsley-required = "true">
                    <label>Male</label>

                    <input id = "gender2" class = "gender1" type = "radio" name = "gender" value = "female" data-parsley-required = "true">
                    <label>Female</label><br>
                    <span id = "empty_radio_msg" style = "color:red"></span><br>
                </div>

                <label id = "hobbies">Hobbies:</label><br>

                <div class = "checkbox">
                        <input id = "hobbies1" type = "checkbox" name = "hobbies[]" value = "reading" >
                        <label>reading</label><br>

                        <input id = "hobbies2" type = "checkbox" name = "hobbies[]" value = "dancing" >
                        <label>dancing</label><br>

                        <input id = "hobbies3" class = "swimming" type = "checkbox" name = "hobbies[]" value = "swimming"  >
                        <label>swimming</label><br>

                        <input id = "hobbies4" type = "checkbox" name = "hobbies[]" value = "singing" >
                        <label>Singing</label>
                        <span id = "empty_checkbox_msg" style = "color:red"></span><br>
                </div> 

                        <label class = "qualification"> Qualification:</label>
                        <select id = "qualification" class = "qualification" name = "qualification">
                           <option>select qualification</option>
                        </select>
                        <span id = "empty_select_msg" style = "color:red"></span><br><br>

                        <label>Password:</label>
                        <input id = "password" type = "password" name = "password" data-parsley-trigger = "keydown" data-parsley-minlength = "4" required> <br> 
                        
                        <label>confirm Password:</label>
                        <input id = "cpassword" type = "password" name = "confirm_password" data-parsley-trigger = "keydown" data-parsley-equalto = "#password" required > <br>             
                        <!-- <label>Upload Image:</label>
                        <input type="file" name="uploadfile" id = "uploadfile" required accept="image/png, image/jpg, image/jpeg"><br> -->
                        <input class = "submit" type = "submit" name = "submit"  >
                
                        <input type = "reset" value = "Reset" class = "reset">

            </div>
        </form>
    
        
        <script src = "https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        <script src = "../Aws/Basic-Twitter-like-Notify-Bar-Plugin-with-jQuery/jquery.notifyBar.js"></script>

        <script src = "https://cdn.jsdelivr.net/npm/parsleyjs@2.9.2/dist/parsley.min.js"></script>
        
        <script src = "../Aws/js/form_ajax.js"></script>
        <!-- <script src="validation.js"></script>
        <script src="confirm_submit.js"></script> -->
        <script src = "../Aws/js/form_submit_ajax.js"></script>
    
        
        
    </body>
</html>