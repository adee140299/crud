<?php

    include ('connection.php');
    $name  = $email = $gender = $number = $password = $message = $country = $state = $city = $age = "";
    $error = 0;
    $return_array = [];
    
    // Perform form validation
    if ($_SERVER["REQUEST_METHOD"] == "POST") 
    {
        // Validate Country field (mandatory)
        if($_POST["country"] == 'select country') 
        {
            $message .= "Please select a country, ";
            $error    = 1;
        }

        // Validate State field (mandatory)
        if($_POST["state"] == 'select state')
        {
            $message .= "Please select a state, ";
            $error    = 1;
        }

        // Validate City field (mandatory)
        if($_POST["city"] == 'select city')
        {
            $message .= "Please select a city, ";
            $error    = 1;
        }
        //validate qualification field(mandatory)
        if ($_POST["qualification"] == 'select qualification')
        {
            $message .= "Please select a qualification, ";
            $error    = 1;
        }
        
        // Continue with other form field validations...
        if ($error == 0)
        {
            $first_name         = $_POST['first_name'];
            $last_name          = isset($_POST['last_name']) ? $_POST['last_name'] : '';
            $age                = isset($_POST['age']) ? $_POST['age'] :0;
            $mobile_number      = $_POST['mobile_number'];
            $email              = $_POST['email'];
            $address            = isset($_POST['address']) ? $_POST['address'] : '';
            $country            = $_POST['country'];
            $state              = $_POST['state'];
            $city               = $_POST['city'];
            $gender             = $_POST['gender'];
            $hobbies            = $_POST['hobbies'];
            //$hobbies            = isset($_POST['hobbies']) ? implode(',', $_POST['hobbies']) : '';
            $qualification      = $_POST['qualification'];
            $password           = $_POST['password'];
            $cpassword          = $_POST['cpass'];
            
            $query  = "INSERT INTO registration_form (first_name,last_name,age,mobile_number,email,address,country,state,city,gender,hobbies,qualification,password,cpassword, status, is_deleted) values ('$first_name','$last_name',$age,'$mobile_number','$email','$address','$country','$state','$city','$gender','$hobbies','$qualification','$password','$cpassword',1,0)";
            $result = mysqli_query($conn, $query);
            // Prepare response
            if ($result)
            {
                $return_array['status']   = "success";
                $return_array['message'] = "Data inserted successfully"; // Adjust this message as needed
            }
            else
            {
                $return_array['status']   = "failed";
                $return_array['message'] = "Failed to insert data into the database";
                //exit();
            }
        }
        else
        {
            // Remove trailing comma and space from message
            $message                  = rtrim($message, ", ");
            $return_array['status']    = 'failed';
            $return_array['message']  = $message;
        }
        // Send JSON response
        echo json_encode($return_array);
        
        // Close database connection if necessary
        mysqli_close($conn);
        exit();
    }
    else 
    {
        $return_array['status']     = 'failed';
        $return_array['message']   = "Invalid request method";
        echo json_encode($return_array);
        mysqli_close($conn);
        exit();
    }
?>
