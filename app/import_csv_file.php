<?php

  include("connection.php");
  $response = [];
  if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES['csv_file'])) 
  {
    $filename = $_FILES["csv_file"]["tmp_name"];    
    if($_FILES["csv_file"]["size"] > 0)
    {
      $file                = fopen($filename, "r");
      $header              = fgetcsv($file);
      $header_validation   = ['first_name','last_name','age','mobile_number','email','address','country','state','city','gender','hobbies','qualification','password','cpassword'];
      
      //for csv file error handling.  
      $path_parts          = pathinfo($filename);
      $combined_filename   = $path_parts['dirname'] . "/combined_imported_data_" . time() . ".csv";
      $combined_file       = fopen($combined_filename, "w"); 
      $combined_header     = array_merge($header, ['Success/Error','Error']);
      fputcsv($combined_file, $combined_header);
      //for csv file error handling close.
            
      if($header !== $header_validation)
      {
        $response['error']     = 'failed';
        $response['message']   = 'Incorrect file format';
        echo json_encode($response);
      }
      else
      {
        $duplicate_email = false;
        while(($getData = fgetcsv($file, 10000, ",")) !== FALSE)
        {
          //for csv file error handling.
          $error_messages = array();
          //for csv file error handling close.
          
          //validation
          $first_name = mysqli_real_escape_string($conn, $getData[0]);
          if(empty($first_name) || !preg_match('/^[A-Za-z\s]+$/', $first_name))
          {
            $error_messages[] = "Invalid first name: $first_name";
          }
          
          $last_name = mysqli_real_escape_string($conn, $getData[1]);
          if(empty($last_name) || !preg_match('/^[A-Za-z\s]+$/', $last_name))
          {
            $error_messages[] = "Invalid last name: $last_name";
          }
          
          $age = filter_var($getData[2], FILTER_VALIDATE_INT);
          if($age === false || $age < 1 || $age > 100)
          {
            $error_messages[] = "Invalid age: $age";
          }
          
          $mobile_number = mysqli_real_escape_string($conn, $getData[3]); 
          if(empty($mobile_number) || !preg_match('/^\d{10}$/',$mobile_number))
          {
            $error_messages[] = "Invalid mobile number: $mobile_number";
          }
          
          $email_validation = mysqli_real_escape_string($conn, $getData[4]); 
          if(empty($email_validation) || !filter_var($email_validation, FILTER_VALIDATE_EMAIL))
          {
            $error_messages[] = "Invalid email: $email_validation";
          }
          
          // Country validation
          $get_country_name         = mysqli_real_escape_string($conn, $getData[6]);
          $get_country_id_query     = "SELECT id FROM country WHERE country_name = '$get_country_name'";
          $result_country_id_query  = mysqli_query($conn, $get_country_id_query);
          if(mysqli_num_rows($result_country_id_query) === 0)
          {
            $error_messages[] = "Invalid country: $get_country_name";
          }
          else
          {
            $row_country_id_query   = mysqli_fetch_assoc($result_country_id_query);
            $country_id             = $row_country_id_query['id'];
          }
                
                
          // State validation
          $get_state_name           = mysqli_real_escape_string($conn, $getData[7]);
          $get_state_id_query       = "SELECT id FROM states WHERE state_name = '$get_state_name'";
          $result_state_id_query    = mysqli_query($conn, $get_state_id_query);
          if(mysqli_num_rows($result_state_id_query) === 0)
          {
            $error_messages[] = "Invalid state:$get_state_name";
          } 
          else 
          {
            $row_state_id_query     = mysqli_fetch_assoc($result_state_id_query);
            $state_id               = $row_state_id_query['id'];
          }
                
          // City validation
          $get_city_name            = mysqli_real_escape_string($conn, $getData[8]);
          $get_city_id_query        = "SELECT id FROM cities WHERE city_name = '$get_city_name'";
          $result_city_id_query     = mysqli_query($conn, $get_city_id_query);
          if(mysqli_num_rows($result_city_id_query) === 0)
          {
            $error_messages[] = "Invalid city:$get_city_name";
          }
          else
          {
            $row_city_id_query      = mysqli_fetch_assoc($result_city_id_query);
            $city_id                = $row_city_id_query['id'];
          }

          // Gender validation
          $gender = strtolower(mysqli_real_escape_string($conn, $getData[9])); // Assuming gender is at index 9
          if($gender !== 'male' && $gender !== 'female')
          {
            $error_messages[] = "Invalid gender: $gender. Gender should be 'male' or 'female'.";
          }
          
          // Qualification validation
          $get_qualification_name         = mysqli_real_escape_string($conn, $getData[11]);
          $get_qualification_id_query     = "SELECT id FROM qualifications WHERE degree_name = '$get_qualification_name'";
          $result_qualification_id_query  = mysqli_query($conn, $get_qualification_id_query);
          if(mysqli_num_rows($result_qualification_id_query) === 0)
          {
              $error_messages[] = "Invalid qualification: $get_qualification_name";
          }
          else
          {
              $row_qualification_id_query    = mysqli_fetch_assoc($result_qualification_id_query);
              $qualification_id              = $row_qualification_id_query['id'];
          }

          //unique email .
          $email            = mysqli_real_escape_string($conn, $getData[4]);//unique email
          $check_query      = "SELECT COUNT(*) AS email_count FROM registration_form WHERE email = '$email'";
          $check_result     = mysqli_query($conn, $check_query);
          $row              = mysqli_fetch_assoc($check_result);
          if($row['email_count'] > 0)
          {
            $error_messages[]   = "Duplicate email: $email. This email already exists in the database.";
            $duplicate_email    = true;
          }
          
          //for csv file error handling.
          if (!empty($error_messages)) 
          {
            $error_messages_str    = implode(", ", $error_messages);
            $getData[]             = "Error"; // Empty for Success column if there's an error
            $getData[]             = $error_messages_str; // Add the error message
            fputcsv($combined_file, $getData);
          } 
          else
          {
            $getData[] = "Success"; // Add success message
            $getData[] = "Data inserted successfully"; // Empty for Error column since there are no errors
            fputcsv($combined_file, $getData);
          }
          //for csv file error handling close.
                      
                            
          //get country id
          $get_country_name                 = $getData[6]; 
          $get_country_id_query             = "SELECT id FROM country WHERE country_name = '$get_country_name'";
          $result_get_country_id_query      = mysqli_query($conn, $get_country_id_query);
          $row_get_country_id_query         = mysqli_fetch_assoc($result_get_country_id_query);
          $country_id                       = $row_get_country_id_query['id']; 
                    
          // get state id
          $get_state_name                   = $getData[7]; 
          $get_state_id_query               = "SELECT id FROM states WHERE state_name = '$get_state_name'";
          $result_get_State_id_query        = mysqli_query($conn, $get_state_id_query);
          $row_get_state_id_query           = mysqli_fetch_assoc($result_get_State_id_query);
          $state_id                         = $row_get_state_id_query['id'];
                    
          // get city id
          $get_city_name                    = $getData[8]; 
          $get_city_id_query                = "SELECT id FROM cities WHERE city_name = '$get_city_name'";
          $result_get_city_id_query         = mysqli_query($conn, $get_city_id_query);
          $row_get_city_id_query            = mysqli_fetch_assoc($result_get_city_id_query);
          $city_id                          = $row_get_city_id_query['id'];
                    
          // get qualification id
          $get_qualification_name               = $getData[11];
          $get_qualification_id_query           = "SELECT id FROM qualifications WHERE degree_name = '$get_qualification_name'";
          $result_get_qualification_id_query    = mysqli_query($conn, $get_qualification_id_query);
          $row_get_qualification_id_query       = mysqli_fetch_assoc($result_get_qualification_id_query);
          $qualification_id                     = $row_get_qualification_id_query['id'];
          
          if(empty($error_messages))
          {
            $sql = "INSERT into registration_form (first_name,last_name,age,mobile_number,email,address,country,state,city,gender,hobbies,qualification,password,cpassword,is_deleted,status) 
            values ('".$first_name."','".$last_name."','".$age."','".$mobile_number."','".$getData[4]."','".$getData[5]."','".$country_id."','".$state_id."','".$city_id."','".$getData[9]."','".$getData[10]."','".$qualification_id."','".$getData[12]."','".$getData[13]."',0,1)";
            $result = mysqli_query($conn, $sql);
          }
        }

        fclose($combined_file); 
        fclose($file);
        
        if(empty($error_messages))
        {
          $response['status']   = 'success';
          $response['message'] = 'CSV File has been successfully Imported.';
          echo json_encode($response);
        } 
        else
        {
          $response['status']   = 'failed';
          $response['message'] = 'some csv file may not imported please check combined file.';
          echo json_encode($response);
        }
      }
    }
  } 
?>
