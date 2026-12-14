<?php

  $newsApiKey = (string) getenv('NEWS_API_KEY');
  $url_news="http://newsapi.org/v2/everything?domains=insurancejournal.com&q=insurance&sortBy=publishedAt&apiKey=" . rawurlencode($newsApiKey) . "";
  $response=$newsApiKey !== '' ? @file_get_contents($url_news) : false;
  $NewsData=json_decode($response ?: '{"articles":[]}') ;
   
  $news_count = 0;
  $news_html = '';
  $button_html ='';
  $fetch= '';

?>
<?php 
    foreach (($NewsData->articles ?? []) as $News)
    {
      $active_class = "";
      if(!$news_count) 
      {
          $active_class = 'active';
          $news_count = 1;
      }
      $news_count++;

      $news_html.= "<div class='carousel-item text-center ".$active_class."'>";
      $news_html.= "<h5 class='mobi' style='color:goldenrod'>".substr($News->title,0,20)."</h5>";
      $news_html.= "<h5 class='pc' style='color:goldenrod'>".substr($News->title,0,40)."</h5>";
      $news_html.= "<h6>".date('Y-m-d h:i:s A', strtotime($News->publishedAt))."</h6>";
      $news_html.= "<p class='mobi'>
                      ".substr($News->description,0,60)."
                      <span class='dots1'>... </span>
                      <span class='more1'>
                        ".substr($News->description,60)."
                      </span>
                      <button class='read1 btn btn-sm ml-2' style='background-color: black;color: goldenrod;'>More</button>
                    </p>";
      
      $news_html.= "<p class='pc'>
                      ".substr($News->description,0,120)."
                      <span class='dots1'>... </span>
                      <span class='more1'>
                        ".substr($News->description,120)."
                      </span>
                      <button class='read1 btn btn-sm ml-2' style='background-color: black;color: goldenrod;'>More</button>
                    </p>";
      $news_html.="<button type='button' class='btn btn-warning mt-1 mb-1'><a href=".$News->url." target='_blank'>Full News</a></button></div>";

      $button_html.= "<li data-target='#news' data-slide-to='".$image_count."' class='".$active_class."'></li>";

      $fetch.="";
    }
?>
<div class="jumbotron mb-0" style="background-color: khaki;">
  <div class="container-fluid text-center">
    <h3 class="main-title-agile"><i class="fa fa-star ex-star blink-me" style="color: goldenrod;margin-right: 2px"></i><i class="fa fa-star blink-me" style="color: goldenrod;margin-right: 2px"></i><i class="fa fa-star blink-me" style="color: goldenrod;margin-right: 2px"></i><?php echo defined('news') ? constant('news') : 'News'; ?><i class="fa fa-star blink-me" style="color: goldenrod;margin-left: 2px"></i><i class="fa fa-star blink-me" style="color: goldenrod;margin-left: 2px"></i><i class="fa fa-star ex-star blink-me" style="color: goldenrod;margin-left: 2px" ></i></h3>
    <span class="title-line">
               </span>  
    <div id='news' class='carousel slide mt-1' data-ride='carousel' data-interval="2500">
    <!-- The slideshow -->
      <div class='carousel-inner'>
        <?php echo $news_html; ?>
      </div>
    <!-- Left and right controls -->
      <a class='carousel-control-prev' href='#news' data-slide='prev'>
        <span class='carousel-control-prev-icon'></span>
      </a>
      <a class='carousel-control-next' href='#news' data-slide='next'>
        <span class='carousel-control-next-icon'></span>
      </a>
      
    </div>
  </div>
</div>