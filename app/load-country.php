<?php
  include("connection.php");
  $sql       = "SELECT *FROM country";
  $query     = mysqli_query($conn,$sql)or die("query unsuccessful.");
  $str       = "";
  while($row = mysqli_fetch_assoc($query))
  {
    $str .="<option value='{$row['id']}'>{$row['country_name']}</option>";  
  }
  echo $str;
?>