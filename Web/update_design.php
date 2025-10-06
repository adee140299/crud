<?php
    include('../app/connection.php');
    $edit_id                  =  $_GET['id'];
    
    //country data get from dispaly.php from edit button.
    $get_country_id           =  $_GET['countryID']; 
    $get_country_name_query   =  "SELECT country_name FROM country WHERE id=$get_country_id";
    $get_country_name_data    =  mysqli_query($conn,$get_country_name_query);
    $country_name_result      =  mysqli_fetch_assoc($get_country_name_data);//this is used in update_design.php option name
    
    //state data get from dispaly.php from edit button.
    $get_state_id             = $_GET['stateID'];   
    $get_state_name_query     = "SELECT state_name FROM states WHERE id=$get_state_id";
    $get_state_name_data      = mysqli_query($conn,$get_state_name_query);
    $state_name_result        = mysqli_fetch_assoc($get_state_name_data);
    
    //city data get from display.php from edit button.
    $get_city_id              = $_GET['cityID'];
    $get_city_name_query      = "SELECT city_name FROM cities WHERE id = $get_city_id";
    $get_city_name_data       = mysqli_query($conn,$get_city_name_query);
    $city_name_result         = mysqli_fetch_assoc($get_city_name_data);                                                                       
    
    //qualification data get from display.php  from edit button.
    $get_qualification_id          =  $_GET['qualification_id'];
    $get_qualification_name_query  =  "SELECT degree_name FROM qualifications WHERE id =$get_qualification_id";
    $get_qualification_name_data   =  mysqli_query($conn,$get_qualification_name_query);
    $qualification_name_result     =  mysqli_fetch_assoc($get_qualification_name_data);  

    /*query for get all data into the update form.
    it is used in update_design.php in 
    input as echo result[''];
    */
    $query                   = "SELECT * FROM registration_form WHERE id = $edit_id ";
    $data                    = mysqli_query($conn,$query);
    $result                  = mysqli_fetch_assoc($data);//this result used  in update_design.php input tag.
    $hobbi                   = $result['hobbies'];
    $hobbies1                = explode(",",$hobbi);

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset = "UTF-8">
        <meta name = "viewport" content = "width=device-width, initial-scale=1.0">
        <title>Update Registration form</title>
        <link rel = "stylesheet" href = "../Aws/css/styles.css">
        <link rel="stylesheet" href="../Aws/Basic-Twitter-like-Notify-Bar-Plugin-with-jQuery/css/jquery.notifyBar.css">
    </head>

    <body>
        
        <form id = "my_form" action = "" method = "post" name = "my_form" enctype = "multipart/form-data" data-parsley-validate>
            <div class = "form">
                <h1 class = "heading">Update Registration Detail</h1>

                <label>First name:</label>
                <input id = "fname"type="text" name = "first_name" value = "<?php echo $result['first_name'];?>" onkeydown = "return /[a-zA-Z]/i.test(event.key)" data-parsley-trigger = "keydown" data-parsley-required = "true" data-parsley-pattern = "/^[a-zA-Z-' ]*$/">
                <span id = "blankmsg"style = "color:red"></span><br>

                <label>Last name:</label>
                <input id = "lname" type = "text" name = "last_name" value = "<?php echo $result['last_name'];?>" onkeydown = "return /[a-zA-Z]/i.test(event.key)" data-parsley-trigger = "keydown" data-parsley-pattern = "/^[a-zA-Z-' ]*$/">
                <span id = "emptymsg"style = "color:red"></span><br>

                <label class = "age">Age:</label>
                <input id ="age" class = "age_input" type = "text" name = "age" value = "<?php echo $result['age'];?>" data-parsley-trigger = "keydown" data-parsley-type = "digits" data-parsley-range = "[1,120]" required>
                <span id = "empty_age_msg"style = "color:red"></span><br>
                
                <label class = "mobile">Mobile Number:</label>
                <input id = "mobile_number" type = "text" name = "mobile_number" value = "<?php echo $result['mobile_number'];?>" data-parsley-trigger = "keydown" data-parsley-length = "[10,10]" required>
                <span id = "empty_mobile_number_msg" style = "color:red"></span><br>
                
                <label class = "email">email:</label>
                <input id = "email" type = "text" name ="email" value = "<?php echo $result['email'];?>" data-parsley-type = "email" data-parsley-trigger = "keydown" required>
                <span id = "empty_email_msg" style = "color:red"></span><br>

                <label class = "address">Address:</label>
                <textarea id = "address" name = "address"><?php echo trim($result['address']);?></textarea>
                <span id = "empty_address_msg"style = "color:red"></span><br><br>

                <label class = "select_address">select country:</label>
                <select id = "country" name = "country">
                    <option value = '<?php echo $get_country_id;?>'><?php echo $country_name_result['country_name']?></option>
                </select>
                <span id = "empty_country_msg" style = "color:red"></span><br><br>

                <label class = "select_address">select state:</label>
                <select id = "state" name="state">
                    <option value ='<?php echo $get_state_id;?>'><?php echo $state_name_result['state_name']?></option>
                </select>
                <span id = "empty_state_msg"style = "color:red"></span><br><br>

                <label class = "select_address">select city:</label>
                <select id = "city" name="city">
                    <option value = '<?php echo $get_city_id;?>'><?php echo $city_name_result['city_name']?></option>
                </select>
                <span id = "empty_city_msg" style = "color:red"></span><br><br>
                
                <div class = "gender">
                    <label>Gender:</label>

                    <input class = "gender1" type = "radio" name = "gender" value = "male"<?php
                    if($result['gender']=='male')
                    {
                        echo "checked";
                    }
                    ?> data-parsley-required="true">
                    <label>Male</label>

                    <input class = "gender1" type = "radio" name = "gender" value = "female"
                    <?php
                    if($result['gender']=='female')
                    {
                        echo "checked";
                    }
                    ?> data-parsley-required="true">
                    <label>Female</label>
                    <span id = "empty_radio_msg" style = "color:red"></span><br>
                </div>       
                <label id = "hobbies">Hobbies:</label><br>
                <div class = "checkbox">
                    <input id = "hobbies1" type = "checkbox" name = "hobbies[]" value = "reading"
                    <?php
                
                    if(in_array('reading',$hobbies1))
                    {
                        echo "checked";
                    }
                    ?>>
                    <label>reading</label><br>

                    <input id = "hobbies2" type = "checkbox" name = "hobbies[]" value = "dancing"
                    <?php
                    if(in_array('dancing',$hobbies1))
                    {
                        echo "checked";
                    }
                    ?>>
                    <label>dancing</label><br>

                    <input id = "hobbies3" class = "swimming" type = "checkbox" name = "hobbies[]" value = "swimming" <?php
                    if(in_array('swimming',$hobbies1))
                    {
                        echo "checked";
                    }
                    ?>>
                    <label>swimming</label><br>

                    <input id = "hobbies4" type = "checkbox" name = "hobbies[]" value = "singing"<?php
                    if(in_array('singing',$hobbies1))
                    {
                        echo "checked";
                    }
                    ?>>
                    <label>Singing</label>
                    <span id = "empty_checkbox_msg" style = "color:red"></span><br>
                </div> 

                <label class = "qualification"> Qualification:</label>
                <select id = "qualification" class = "qualification" name = "qualification">
                    <option value = '<?php echo $get_qualification_id;?>'><?php echo $qualification_name_result['degree_name'];?></option>
                </select>
                <span id = "empty_select_msg"style="color:red"></span><br><br>

                <label>Password:</label>
                <input id = "password" type = "password" name = "password" value = "<?php echo $result['password'];?>" data-parsley-trigger = "keydown" data-parsley-minlength = "4" required> <br> 
                
                <label>confirm Password:</label>
                <input id = "cpassword" type = "password" name = "confirm_password" value = "<?php echo $result['cpassword'];?>" data-parsley-trigger = "keydown" data-parsley-equalto = "#password" required > <br>             
                
                <input class = "submit" type = "submit" name = "update" value = "update" onclick = "return update_user_data(<?php echo $edit_id; ?>)">

            </div>
        </form>
        <!-- <script src="validation.js"></script>
        <script src="confirm_submit.js"></script> -->
        <script src = "https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
        <script src = "../Aws/Basic-Twitter-like-Notify-Bar-Plugin-with-jQuery/jquery.notifyBar.js"></script>
        <script src = "https://cdn.jsdelivr.net/npm/parsleyjs@2.9.2/dist/parsley.min.js"></script>
        <script src = "../Aws/js/form_ajax.js"></script>
        <script src = "../Aws/js/update_user_data.js"></script>
    </body>
</html>