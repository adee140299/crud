<?php
    include('connection.php');
    $response = [];
    if ($_SERVER['REQUEST_METHOD'] === 'POST' )
    {
        $user_id = $custom_filter = '';
        $selected=isset($_POST['selected_id'])? $_POST['selected_id']:[];
        if(count($selected) > 0)
        {
            $user_id        = implode(",", $selected);
            $custom_filter  = "rf.id IN ($user_id) AND ";
        }
        
       // $export_all_data = empty($selected);
        
        $select_query_export  = "SELECT DISTINCT
                                rf.first_name,
                                rf.last_name,
                                rf.age, 
                                rf.mobile_number,
                                rf.email, 
                                rf.address, 
                                c.country_name, 
                                s.state_name,
                                ci.city_name,
                                rf.gender, 
                                rf.hobbies, 
                                q.degree_name AS qualification 
                                FROM registration_form rf 
                                LEFT JOIN country c ON rf.country = c.id
                                LEFT JOIN states s ON rf.state = s.id
                                LEFT JOIN cities ci ON rf.city = ci.id
                                LEFT JOIN qualifications q ON rf.qualification = q.id
                                WHERE $custom_filter rf.status = 1 AND rf.is_deleted = 0 ORDER BY rf.id ASC";
            // echo "query:".$select_query_export;die;

            $result = mysqli_query($conn, $select_query_export);
            if (!$result) 
            {   
                $response['status'] = 'failed';
                $response['message'] = 'Error executing query: ' . mysqli_error($conn);
                // exit(json_encode($response));
            } 
            if(mysqli_num_rows($result) > 0)
            {
                    
                    $filename = "../app/exports/" . "data".uniqid() . ".csv";
                    $output = fopen( $filename, "w");
                    $header = array('first_name', 'last_name', 'age', 'mobile_number', 'email', 'address', 'country', 'state', 'city', 'gender', 'hobbies', 'qualification');
                    fputcsv($output, $header);
                    while ($row = mysqli_fetch_assoc($result)) 
                    {
                        fputcsv($output, $row);
                    }
                    fclose($output);
                
            } 
            else 
            {
                    $response['status'] = 'failed';
                    $response['message'] = 'No data found for the selected IDs.';
                    echo json_encode($response);
                // exit(json_encode($response));
            }
        
    } 
    else 
    {
        $response['status'] = 'failed';
        $response['message'] = 'Invalid request or missing selected_id parameter.';
        // echo json_encode($return_array);
        //exit(json_encode($response));
    }
    if (!isset($response['status'])) 
    {
        $response['status'] = 'success';
        $response['message'] = 'Data exported successfully.';
        // echo"<pre>";print_r($response);die;

        echo json_encode($response);
    // exit(json_encode($response));
    }
?>
