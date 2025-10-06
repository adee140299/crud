<?php	
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;
    
	function sendOTP($email,$otp) {
        require '../app/phpmailer/src/Exception.php';
        require '../app/phpmailer/src/PHPMailer.php';
        require '../app/phpmailer/src/SMTP.php';
		//require('phpmailer/class.phpmailer.php');
		//require('phpmailer/class.smtp.php');
	
		$message_body = "One Time Password for PHP login authentication is:<br/><br/>" . $otp;
		$mail = new PHPMailer(true);
		$mail->IsSMTP();
		$mail->SMTPDebug = 0;
		$mail->SMTPAuth = TRUE;
		$mail->SMTPSecure = 'tls';//PHPMailer::ENCRYPTION_STARTTLS; // tls or ssl
		$mail->Port     = "587";
		$mail->Username = "pray14299@gmail.com";
		$mail->Password = "hhjr kjbi grcy xjpq";
		$mail->Host     = "smtp.gmail.com";
		$mail->Mailer   = "smtp";
		$mail->SetFrom("pray14299@gmail.com", "pradeep yadav");
		$mail->AddAddress($email);
		$mail->Subject = "OTP to Login";
		$mail->MsgHTML($message_body);
		$mail->IsHTML(true);
        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true
            )
        );		
		$result = $mail->Send();
		
		return $result;
	}
?>