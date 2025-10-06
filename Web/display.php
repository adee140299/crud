<?php
    session_start();
   // echo "welcome ".$_SESSION['user_email'];
    
    include('../app/import_csv_file.php');
    include('../app/export_csv_file.php');
?>
<html>
  <head>
    <link href = "https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>display page</title>
    <link rel = "stylesheet" href = "../Aws/css/display_style.css">
    <link rel="stylesheet" href="../Aws/Basic-Twitter-like-Notify-Bar-Plugin-with-jQuery/css/jquery.notifyBar.css">
  </head>
 <body>
    <h1 style = 'text-align:center'>Data from database</h1>
    <a href = "../app/logout.php"><input class = "logout_button btn btn-danger" type = "submit" name = "" value = "logout"></a>
    <div id = "search_bar">
        <label>Search:</label>
        <input type = "text" id = "search" autocomplete = "off">
    </div>    
    <form  action ="" method = "post" enctype = "multipart/form-data" id = "csv_form">
        <button class = " new_form_button btn btn-success"><a href = "../Web/form.php" class = "new_form">Add new form</a></button><br>
        <label class = "label_import_file">Select file to import:</label>
        <input id = "csv_file" class = "import_file" type = "file" name = "csv_file"  required>
        <button class = "import_button btn btn-primary" onclick = "import_csv_data()" type = "button" name = "Import">Import</button>
    </form>
    <div>
        <form action = "" method = "post" enctype = "multipart/form-data" id = "export_form">
          <button class = "export_button btn btn-primary" type = "button"  name = "Export" onclick = "export_data()" >Export</button>
        </form>
    </div>
    <div class = "select_all">
       <label>select all:</label>
       <input type = 'checkbox' name = 'select_all_checkbox' id = 'select_all_checkbox'>
    </div>
    <?php
        include("../app/connection.php");
        $userprofile = $_SESSION['user_email'];
        if($userprofile == true)
        {

        }
        else
        {
            
           ?>
           <meta http-equiv = "refresh" content = "0; url = http://localhost/php_practice/Web/login_display.php"/>
           <?php
        }
            $now=time();
            if ($now > $_SESSION['expire']) {
                session_destroy();
                ?>
                   <meta http-equiv = "refresh" content = "0; url = http://localhost/php_practice/Web/login_display.php"/>
                <?php
            }

        $query       = "SELECT *FROM registration_form WHERE status = 1 AND is_deleted = 0";//ORDER BY id DESC LIMIT 1";
        $counter     = 0;
        $data        = mysqli_query($conn,$query);
        $total       = mysqli_num_rows($data);


        if($total != 0)
        {
    ?>
    <table class = 'table table-striped table-bordered '  >
        <thead>
            <th>ch</th>   
            <th>sr.</th>   
            <th>Name</th>
            <th>Mobile Number</th>
            <th>Email</th>
            <th>Address</th>
            <th>country</th>
            <th>state</th>
            <th>city</th>
            <th>Gender</th>
            <th>Qualification</th>
            <th>Operation</th>
        </thead>
        <tbody id="table_data">
        <?php
                while($result = mysqli_fetch_assoc($data))
                {
                    $country_id = 0;
                    echo "<tr>
                    <td><input type = 'checkbox' class ='export_checkbox' name = 'selected_rows[]' value = '" . $result['id'] . "'></td>
                    <td>".++$counter."</td>
                    <td>".$result['first_name']." ".$result['last_name']."</td>
                    <td>".$result['mobile_number']."</td>
                    <td>".$result['email']."</td>
                    <td>".$result['address']."</td>";
                    
                    $get_country_id                = $result['country'];
                    $get_country_name_query        = "SELECT country_name FROM country WHERE id = $get_country_id";
                    $result_country_name_query     = mysqli_query($conn,$get_country_name_query);
                    $get_row_country_name_query    = mysqli_fetch_assoc($result_country_name_query);
                    $country_name                  = $get_row_country_name_query['country_name'];
                    echo "<td>".$country_name."</td>";

                    $get_state_id                  = $result['state'];
                    $get_state_name_query          = "SELECT state_name FROM states WHERE id = $get_state_id";
                    $result_state_name_query       = mysqli_query($conn,$get_state_name_query);
                    $get_row_state_name_query      = mysqli_fetch_assoc($result_state_name_query);
                    $state_name                    = $get_row_state_name_query['state_name'];
                    echo "<td>".$state_name."</td>";
                                
                    $get_city_id                   = $result['city'];
                    $get_city_name_query           = "SELECT city_name FROM cities WHERE id = $get_city_id";
                    $result_city_name_query        = mysqli_query($conn,$get_city_name_query);
                    $get_row_city_name_query       = mysqli_fetch_assoc($result_city_name_query);
                    $city_name                     = $get_row_city_name_query['city_name'];
                    echo"<td>".$city_name."</td>
                            
                    <td>".$result['gender']."</td>";
                                
                    $get_qualification_id              = $result['qualification'];
                    $get_qualification_name_query      = "SELECT degree_name FROM qualifications WHERE id =  $get_qualification_id ";
                    $result_qualification_name_query   = mysqli_query($conn,$get_qualification_name_query);
                    $get_row_qualification_name_query  = mysqli_fetch_assoc($result_qualification_name_query);
                    $qualification_name                = $get_row_qualification_name_query['degree_name'];
                    echo "<td>".$qualification_name."</td>
                                
                    <td>
                       <div class='btn-group' role='group'>
                            <a href='update_design.php?id=$result[id]&countryID=$result[country]&stateID=$result[state]&cityID=$result[city]&qualification_id=$result[qualification]'><input class='btn btn-success btn-sm' type ='submit' value ='Edit' style = 'background-color:green;color:white;cursor:pointer'>
                            </a>
                            &nbsp
                            <input class='btn btn-danger btn-sm' type = 'submit' value='Delete' style='background-color:red;color:white;cursor:pointer' onclick='return user_delete($result[id])'>
                        </div>        
                    </td>
                    
                    </tr>";
                    
                }
            }
            else
            {
                echo "no records found.";
            }
        ?>
        </tbody>
    </table>

    <script src = "https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src = "../Aws/Basic-Twitter-like-Notify-Bar-Plugin-with-jQuery/jquery.notifyBar.js"></script>
    <script src = "https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src = "https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>

    <!-- select all checkboxes logic and selected checkbox export logic -->
    <script>
        const select_all_checkbox      = document.getElementById('select_all_checkbox');
        const export_selected_button   = document.getElementById('export_selected');
        select_all_checkbox.addEventListener('click', function ()
        {
            const checkboxes = document.querySelectorAll('input[type = "checkbox"][name = "selected_rows[]"]');
            checkboxes.forEach(function(checkbox)
            {
                checkbox.checked = select_all_checkbox.checked;
            });
        });
    </script>
    <script src="../Aws/js/delete_user_data.js"></script>
    <script src="../Aws/js/import_csv_ajax.js"></script>
    <script src="../Aws/js/export_ajax.js"></script>
    <script src="../Aws/js/search_ajax.js"></script>
    <script src="https://kit.fontawesome.com/993864e4ed.js" crossorigin="anonymous"></script>
   

 </body>
</html>
