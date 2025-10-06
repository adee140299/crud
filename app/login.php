<?php
  session_start();
  
  $return_array=[];
  
  include("connection.php");
  if($_SERVER['REQUEST_METHOD'] === 'POST')
  {
    $user_email = $_POST['user_email'];
    $password = $_POST['password'];

  
    $login_user_query= "SELECT * FROM registration_form WHERE email = '$user_email' AND password = '$password' AND is_deleted = 0";
    $result = mysqli_query($conn, $login_user_query);

    if($result && mysqli_num_rows($result) > 0)
    {
        $_SESSION['user_email']=$user_email;
        $_SESSION['start'] = time();
        $_SESSION['expire'] = $_SESSION['start'] + (3600);
        
        $return_array['status'] = 'success';
        $return_array['message'] = 'login successful';
        echo json_encode($return_array);   
    }
    else if($result && mysqli_num_rows($result) == 0)
    {
        $return_array['status'] = 'failed';
        $return_array['message'] = 'user email or password is incorrect';
        echo json_encode($return_array);
        
    }
  }
?>