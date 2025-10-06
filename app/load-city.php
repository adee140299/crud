<?php
  include("connection.php");
  $state_id     = $_POST['id'];
  $sql          = "SELECT *FROM cities WHERE state_id='$state_id'";
  $query        = mysqli_query($conn,$sql);
  $str          = "<option>select city</option>";
  while($row = mysqli_fetch_assoc($query))
  {
    $str .="<option value='{$row['id']}'>{$row['city_name']}</option>";  
  }
  echo $str;
?>