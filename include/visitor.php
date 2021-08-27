<?php     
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

    $visitor_ip= getUserIpAddr();
    
    $query="SELECT * FROM visiter WHERE vIp='$visitor_ip'";
    $result= mysqli_query($conn,$query);
    if(!$result)
    {
        die('retriving query failed'.$query);
    }
    $total_visitors= mysqli_num_rows($result);
    if ($total_visitors<1)
    {
        $query="INSERT INTO visiter (vIp,visitOn) VALUES ('".$visitor_ip."',now()) ";
        $result= mysqli_query($conn,$query);
    }
?>
