<?php
    require_once("../../db.php");
    
    $q = $_GET['q'];
    
    $sql = "SELECT * FROM gallery WHERE gId='".$q."'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) 
    {
        // output data of each row
        while($row = $result->fetch_assoc()) 
        {
            echo"
            
        	<h4 style='margin-top:1%'>Details : </h4>
        	".$row['gDetails']."
        ";
        }
    }  
    
?>