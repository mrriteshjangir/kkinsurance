<?php
    require_once "db.php";
    require_once "functions.php";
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
    $outputString = '';
    $userRating = userRating($visitor_ip, $conn);
    $totalRating = totalRating($conn);
    $outputString .= '
           <div class="col-xs-6 ml-3"> <ul class="list-inline"  onMouseLeave="mouseOutRating(' . $userRating . ');"> ';
    
    for ($count = 1; $count <= 5; $count ++) 
    {
        $starRatingId = $count;
        
        if ($count <= $userRating)
        {
            
            $outputString .= '<li onMouseOver="mouseOverRating('. $count . ');" value="' . $count . '" id="' . $starRatingId . '" onclick="addRating('.$count .');" class="star selected" >&#9733;</li>';
        } 
        else 
        {
            $outputString .= '<li value="' . $count . '"  id="' . $starRatingId . '" class="star" onclick="addRating('.$count .');" onMouseOver="mouseOverRating('. $count . ');">&#9733;</li>';
        }
    } // endFor
    
    $outputString .= '
 </ul></div>
 <div class="col-xs-6 ml-2 text-center" style="margin-top: 0.75rem !important">
    
</div>';

    echo $outputString;
    // <span>Total </span>
    // <h3 style="display:inline" class="ml-1">
    // <b>'.round($AVGRATE,1).'</b> 
    // <i class="fa fa-star" data-rating="2" style="font-size:20px;color:#ff9f00;"></i>
    // </h3>
?>