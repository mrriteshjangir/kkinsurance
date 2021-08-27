<?php
  require_once("../../db.php");
  
  $q = $_GET['q'];

  $sql = "SELECT * FROM heading WHERE hTitle='".$q."'";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) 
  {
    // output data of each row
    while($row = $result->fetch_assoc()) 
    {
      echo '<label>Heading <span class="text-danger">*</span></label>
      <textarea type="text" class="form-control" placeholder="Enter heading" name="heading" required>'.$row['hHeading'].'</textarea>' ;
    }
  }
?>