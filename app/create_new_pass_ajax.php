<?php
   include("connection.php");
   session_start();
   $response=[];
   $new_password=$_POST['new_password'];
   $user_email = $_SESSION['user_email'];
   $update_new_password_query = "UPDATE registration_form SET password = '$new_password' WHERE email = '$user_email'";
   
   $result = mysqli_query($conn, $update_new_password_query);

    if ($result) 
    {
        //echo "Password updated successfully";
        $response['status'] = 'success';
        $response['message'] = 'Password updated successfully';
        echo json_encode($response);
    } 
    else 
    {
       // echo "Error updating password: " . mysqli_error($conn);
        $response['status'] = 'failed';
        $response['message'] = 'password not updated';
        echo json_encode($response);
    }
?>