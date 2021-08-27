<?php
    include "../db.php";
    if(isset($_POST['id']))
    {
        $id=  $_POST['id'];
        $sql = "SELECT gImg FROM gallery WHERE gId=".$id;
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            // output data of each row
            while($row = $result->fetch_assoc())
            {
            unlink($row["gImg"]);
            }
        }

        $sql = "DELETE FROM gallery WHERE gId=".$id;
        mysqli_query($conn,$sql);
        echo 1;
        exit;
    }

    echo 0;
    exit;