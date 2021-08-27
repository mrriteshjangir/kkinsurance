<?php

    $sql = "SELECT * FROM banner"; 
    $result = $conn->query($sql);
   
    $image_count = 0;
    $button_html = '';
    $slider_html = '';

    if ($result->num_rows > 0)
    {
        while($rows = $result->fetch_assoc())
        {
            $active_class = "";
            if(!$image_count) 
            {
                $active_class = 'active';
                $image_count = 1;
            }
            $image_count++;
            $slider_html.= "<div class='carousel-item ".$active_class."'>";
            $slider_html.= "<img src='admin/".$rows['bImg']."' alt='1.jpg' class='flyr'>";
            $slider_html.= "<div class='carousel-caption'><h3 class='btitle'>".$rows['bTitle']."</h3>
            <p class='bnote'>".$rows['bNote']."</p></div></div>";
    
            // Button html
            $button_html.= "<li data-target='#demo' data-slide-to='".$image_count."' class='".$active_class."'></li>";
        }
    }
?>
    <div id='demo' class='carousel slide' data-ride='carousel'>
        <!-- Indicators -->
        <ul class='carousel-indicators'>
        <?php echo $button_html; ?>
        </ul>
        <!-- The slideshow -->
        <div class='carousel-inner'>
        <?php echo $slider_html; ?>
        </div>
        <!-- Left and right controls -->
        <a class='carousel-control-prev' href='#demo' data-slide='prev'>
        <span class='carousel-control-prev-icon'></span>
        </a>
        <a class='carousel-control-next' href='#demo' data-slide='next'>
        <span class='carousel-control-next-icon'></span>
        </a>
    </div>
    





