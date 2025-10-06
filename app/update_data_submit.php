<?php
    
    include ('connection.php');
    $return_array=[];
    if(isset($_POST))
    {
        $edit_id          = $_POST['edit_id'];
        $first_name       = $_POST['first_name'];
        $last_name        = $_POST['last_name'];
        $age              = $_POST['age'];
        $mobile_number    = $_POST['mobile_number'];
        $email            = $_POST['email'];
        $address          = $_POST['address'];
        $country          = $_POST['country'];
        $state            = $_POST['state'];
        $city             = $_POST['city'];
        $gender           = $_POST['gender'];
        $hobbies          = $_POST['hobbies'];
        $qualification    = $_POST['qualification'];
        $password         = $_POST['password'];
        $cpassword        = $_POST['cpass'];
    
        

        $update_query      = "UPDATE registration_form SET 
                
        first_name     = '$first_name', 
        last_name      = '$last_name', 
        age            = '$age', 
        mobile_number  = '$mobile_number', 
        email          = '$email', 
        address        = '$address', 
        country        = '$country', 
        state          = '$state', 
        city           = '$city', 
        gender         = '$gender', 
        hobbies        = '$hobbies', 
        qualification  = '$qualification', 
        password       = '$password', 
        cpassword      = '$cpassword'
        WHERE id       = $edit_id";
        
        // Perform the update query
        $result = mysqli_query($conn, $update_query);
        
        if($result) 
        {
            $return_array['status'] = "success";
            $return_array['message'] = 'Record updated successfully';
            echo json_encode($return_array);
        }
        else 
        {
            $error_message = mysqli_error($conn);
            $return_array['status'] = "failed";
            $return_array['message'] = 'Failed to update record. Error: ' . $error_message;
            echo json_encode($return_array);
        }
        // Close connection
        mysqli_close($conn);
    }
?>