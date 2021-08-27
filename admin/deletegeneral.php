<?php
    include "../db.php";
    if(isset($_POST['id']))
    {
        $id=  $_POST['id'];

        $sql = "DELETE FROM generalinsurance WHERE gId=".$id;
        mysqli_query($conn,$sql);
        echo 1;
        exit;
    }

    echo 0;
    exit;