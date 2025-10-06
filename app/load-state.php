<?php
  include("connection.php");
  $country_id   = $_POST['id'];
  $sql          = "SELECT *FROM states WHERE country_id='$country_id'";
  $query        = mysqli_query($conn,$sql);
  $str          = "<option>select state</option>";
  while($row = mysqli_fetch_assoc($query)){
    $str .="<option value='{$row['id']}'>{$row['state_name']}</option>";  
  }
  echo $str;
?>