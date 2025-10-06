<?php
include ("../app/connection.php");
$search_value = $_POST['search'];
// $search_query = "SELECT * from registration_form WHERE first_name like '%{$search_value}%' OR last_name like '%{$search_value}%' OR mobile_number like '%{$search_value}%' ";
$search_query = "SELECT * FROM registration_form WHERE status = 1 AND(
                first_name LIKE '%{$search_value}%' OR 
                last_name LIKE '%{$search_value}%' OR 
                mobile_number LIKE '%{$search_value}%' OR 
                email LIKE '%{$search_value}%' OR 
                address LIKE '%{$search_value}%' OR 
                gender LIKE '%{$search_value}%')";


$search_query_result = mysqli_query($conn,$search_query);
$output = "";
if(mysqli_num_rows($search_query_result)>0)
{
    $counter = 0;
    
    while ($result = mysqli_fetch_assoc($search_query_result)) {
        // Fetch country name
        $country_id = $result['country'];
        $get_country_name_query = "SELECT country_name FROM country WHERE id = $country_id";
        $result_country_name_query = mysqli_query($conn, $get_country_name_query);
        $country_name = mysqli_fetch_assoc($result_country_name_query)['country_name'];

        // Fetch state name
        $state_id = $result['state'];
        $get_state_name_query = "SELECT state_name FROM states WHERE id = $state_id";
        $result_state_name_query = mysqli_query($conn, $get_state_name_query);
        $state_name = mysqli_fetch_assoc($result_state_name_query)['state_name'];

        // Fetch city name
        $city_id = $result['city'];
        $get_city_name_query = "SELECT city_name FROM cities WHERE id = $city_id";
        $result_city_name_query = mysqli_query($conn, $get_city_name_query);
        $city_name = mysqli_fetch_assoc($result_city_name_query)['city_name'];

        // Fetch qualification name
        $qualification_id = $result['qualification'];
        $get_qualification_name_query = "SELECT degree_name FROM qualifications WHERE id = $qualification_id";
        $result_qualification_name_query = mysqli_query($conn, $get_qualification_name_query);
        $qualification_name = mysqli_fetch_assoc($result_qualification_name_query)['degree_name'];

        // Your HTML structure for displaying search results
        $output .= "<tr>
                        <td><input type='checkbox' class='export_checkbox' name='selected_rows[]' value='" . $result['id'] . "'></td>
                        <td>" . ++$counter . "</td>
                        <td>" . $result['first_name'] . " " . $result['last_name'] . "</td>
                        <td>" . $result['mobile_number'] . "</td>
                        <td>" . $result['email'] . "</td>
                        <td>" . $result['address'] . "</td>
                        <td>" . $country_name . "</td>
                        <td>" . $state_name . "</td>
                        <td>" . $city_name . "</td>
                        <td>" . $result['gender'] . "</td>
                        <td>" . $qualification_name . "</td>
                        <td>
                            <div class='btn-group' role='group'>
                                <a href='update_design.php?id=$result[id]&countryID=$country_id&stateID=$state_id&cityID=$city_id&qualification_id=$qualification_id'>
                                    <input type='submit' value='Edit' class='btn btn-success btn-sm'>
                                </a>
                                &nbsp
                                <input type='submit' value='Delete' class='btn btn-danger btn-sm' onclick='return user_delete($result[id])'>
                            </div>
                        </td>
                    </tr>";
    }

    // Close Bootstrap table structure
    $output .= "</tbody></div>";
}
else {
    $output = "<tr><td colspan='11'>No records found.</td></tr>";
}

// Output the result to be sent back to the AJAX request
echo $output;

?>