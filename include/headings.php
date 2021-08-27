<?php
    $sqlH = "SELECT * FROM heading";
    $resultH = $conn->query($sqlH);
    $arr_dataH = [];
    if ($resultH->num_rows > 0) 
    {
      $arr_dataH = $resultH->fetch_all(MYSQLI_ASSOC);
    }
  	if(!empty($arr_dataH)) 
  	{ 
  		foreach($arr_dataH as $dataH) 
  		{
  			if($dataH['hTitle']=='home')
  			{
  				define('home',$dataH['hHeading']);
  			}
        elseif($dataH['hTitle']=='about')
        {
          define('about',$dataH['hHeading']);
        }
  			elseif($dataH['hTitle']=='services')
  			{
  				define('services',$dataH['hHeading']);
  			}
  			elseif($dataH['hTitle']=='team')
  			{
  				define('team',$dataH['hHeading']);
  			}
  			elseif($dataH['hTitle']=='stats')
  			{
  				define('stats',$dataH['hHeading']);
  			}
  			elseif($dataH['hTitle']=='gallery')
  			{
  				define('gallery',$dataH['hHeading']);
  			}
  			elseif($dataH['hTitle']=='testimonial')
  			{
  				define('testimonial',$dataH['hHeading']);
  			}
  			elseif($dataH['hTitle']=='contactus')
  			{
  				define('contactus',$dataH['hHeading']);
  			}
  			elseif($dataH['hTitle']=='news')
  			{
  				define('news',$dataH['hHeading']);
  			}
        elseif($dataH['hTitle']=='clients')
        {
          define('clients',$dataH['hHeading']);
        } 
  		}
  	}
?>


