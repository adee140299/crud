<?php
include('connection.php');
$response=[];

if (isset($_POST['delete_id']))
{
    $delete_id            = $_POST['delete_id'];
    $update_query         = "UPDATE registration_form SET is_deleted = 1, status = 0 WHERE id = $delete_id";
    $update_query_result  = mysqli_query($conn, $update_query);

    if($update_query_result)
    {
        $response['status']   = "success";
        $response['message'] = 'Record deleted successfully';
        echo json_encode($response);
        
    } 
    else 
    {
        $error_message        = mysqli_error($conn);
        $response['status']    = "failed";
        $response['message']  = 'Failed to delete record. Error: ' . $error_message;
        echo json_encode($response);   
    }
}
else
{
    $response['status']     = "failed";
    $response['message']   = 'Invalid request';
    echo json_encode($response);
}
 // Close the database connection
    mysqli_close($conn);

?>