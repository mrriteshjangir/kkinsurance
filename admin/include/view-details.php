<?php
    require_once("../../db.php");
    
    $i = $_GET['i'];
    
    $sql = "SELECT * FROM clients WHERE cId='".$i."'";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) 
    {
        // output data of each row
        while($row = $result->fetch_assoc()) 
        {
            echo"
        	<h4 style='margin-top:1%'> <b>Service Type : </b> ".$row['cService']."</h4>
            <h5><b>Plan Name : </b> ".$row['cPlan']."</h5>
            <h6><b>Insurer Name : </b> ".$row['cCompany']."</h6>
            <p><b>Details : </b> ".$row['cDetail']."</p>
        ";
        }
    }  
    
?>