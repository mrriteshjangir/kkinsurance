<?php
    require_once("../../db.php");
    
    $q = $_GET['q'];
    
    $sql = "SELECT * FROM testimonial WHERE tId='".$q."'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) 
    {
        // output data of each row
        while($row = $result->fetch_assoc()) 
        {
            echo"
            
        	<h4 style='margin-top:1%'>Message : </h4>
        	".$row['tMessage']."
        ";
        }
    }  
    
?>