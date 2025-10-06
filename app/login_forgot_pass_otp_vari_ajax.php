<?php
   include("connection.php");
    session_start();
    $response=[];
    $user_email = $_SESSION['user_email'];
    $otp=$_POST['otp'];
    $otp_match_query = "SELECT * FROM otp_expiry WHERE  otp = '$otp'  AND email = '$user_email'";
    $result = mysqli_query($conn, $otp_match_query);

    if ($result) {
        $count = mysqli_num_rows($result);
    
        if ($count > 0) {
            // Match found, success
            //echo "Success: Email and OTP match ";
            $response['status'] = 'success';
            $response['message'] = 'Email and OTP match ';
            echo json_encode($response);
        } else {
            // No match found, OTP mismatch
            //echo "Error: OTP mismatch or expired";
            $response['status'] = 'failed';
            $response['message'] = 'OTP mismatch or expired';
            echo json_encode($response);

        }
    }

    
    // $result = mysqli_query($conn,"SELECT * FROM otp_expiry WHERE id = '$current_id' AND otp='" . $otp. "' AND email = '$user_email' AND is_expired!=1 AND NOW() <= DATE_ADD(created_at, INTERVAL 24 HOUR)");
	// echo "<pre>";print_r($result);
    // $count  = mysqli_num_rows($result);
	// if(!empty($count)) {
	// 	$result = mysqli_query($conn,"UPDATE otp_expiry SET is_expired = 1 WHERE otp = '" . $_POST["otp"] . "'");
	// 	$success = 2;	
	// } else {
	// 	$success =1;
	// 	$error_message = "Invalid OTP!";
	// }	
    
?>