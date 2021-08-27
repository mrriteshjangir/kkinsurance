<?php
  require_once("../../db.php");
  
  $q = $_GET['q'];

  $sql = "SELECT * FROM menu WHERE mLink='".$q."'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) 
  {
    // output data of each row
    while($row = $result->fetch_assoc()) 
    {
      echo '<label>Menu Title <span class="text-danger">*</span></label>
      <textarea type="text" class="form-control" placeholder="Enter Menu Title" name="title" required>'.$row['mTitle'].'</textarea>' ;
    }
  }
?>