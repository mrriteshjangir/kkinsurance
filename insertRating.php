<?php
require_once ('db.php');
// Here the user id is harcoded.
// You can integrate your authentication code here to get the logged in user id

function getUserIpAddr()
{
    if(!empty($_SERVER['HTTP_CLIENT_IP']))
    {
        //ip from share internet
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    }
    elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR']))
    {
        //ip pass from proxy
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    }
    else
    {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return $ip;
}

if(isset($_POST["index"])) 
{   
    $visitor_ip= getUserIpAddr();

    $rating = $_POST["index"];

    $checkIfExistQuery = "select * from rate where ip = '" . $visitor_ip . "'";
    if ($result = mysqli_query($conn, $checkIfExistQuery)) 
    {
        $rowcount = mysqli_num_rows($result);
    }
    
    if ($rowcount == 0) 
    {
        $sql1= "INSERT INTO rate (ip, rating,ratedOn) VALUES ('" . $visitor_ip . "','" . $rating . "',now())" ;
        if($conn->query($sql1) === TRUE) 
        {
          echo "Thank Your for rating !";
        } 
        else 
        {
          echo "error";
        }
    }
    else
    {
        $up= "UPDATE rate SET rating='" . $rating . "',ratedOn=now() WHERE ip='" . $visitor_ip . "'";
        if($conn->query($up) === TRUE) 
        {
          echo "Your rating  updated !";
        } 
        else 
        {
          echo "Your daily rate limit is over.";
        }
    }     
} 
