<?php
  include("connection.php");
  date_default_timezone_set("Asia/kolkata");
  $response =[];
  session_start();
  if($_SERVER['REQUEST_METHOD'] === 'POST')
  {
    $user_email = $_POST['user_email'];

    

    $email_match_query = "SELECT * FROM registration_form WHERE email = '$user_email'";
    $result = mysqli_query($conn, $email_match_query);
    $count  = mysqli_num_rows($result);
    if($count>0)
    {
        //echo "email matched";
        $otp = rand(100000,999999);
        require_once("login_forgot_pass_mail_fun.php");
		$mail_status = sendOTP($_POST["user_email"],$otp);
        if($mail_status==1)
        {
            $result = mysqli_query($conn,"INSERT INTO otp_expiry(email,otp,is_expired,created_at) VALUES ('" . $user_email. "','" . $otp . "', 0, '" . date("Y-m-d H:i:s"). "')");
            $current_id = mysqli_insert_id($conn);
            $_SESSION['user_email'] = $user_email;//going to login_forgot_pass_otp_vari_ajax.php
            //going to login_forgot_pass_otp_vari_ajax.php
			// if(!empty($current_id)) 
            // {
			// 	$success=1;
			// }
            $response['status'] = 'success';
            $response['message'] = 'otp send successfully check your mail';
            echo json_encode($response);
        }
    }
    else
    {
        $response['status'] = 'failed';
        $response['message'] = 'email id not found';
        echo json_encode($response);
    }
    

  }
  
?>
