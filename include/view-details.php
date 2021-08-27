<?php
    require_once("../db.php");
    
    $i = $_GET['i'];
    $sr=1;
    $sql = "SELECT * FROM clients WHERE cPlan='".$i."'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) 
    {
        while($row = $result->fetch_assoc()) 
        {
            echo"
        	<h5 style='color:goldenrod!important'>".$sr." . <b>Insurer Name : </b>  ".$row['cCompany']."</h5>
            ";
            if(TRIM($row['cDetail'])!=NULL)
            {
                echo"
                <p style='color:goldenrod!important'><b>Details : </b> ".$row['cDetail']."</p>
                ";
            }
            if($sr>=1)
            {
                echo "<hr style='color:goldenrod!important;background-color:goldenrod!important'>";
            }

            $sr++;
        }
    } 
    else 
    {
        echo "Data Not Found";
    } 
    
?>