<?php
  require_once('../db.php');
  $thisPage="dashboard";
  
  if(!isset($_SESSION['auth']['lId']))
  {
    echo '<script type="text/javascript">
                  window.location="login.php";
          </script>';
          exit;
  }
  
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
          $slider_html.= "<img src='".$rows['bImg']."' alt='".$rows['bTitle']."' class='d-block w-100 flr'>";
          $slider_html.= "<div class='carousel-caption'><h3 class='btitle''>".$rows['bTitle']."</h3>
          <p class='bnote'>".$rows['bNote']."</p></div></div>";
  
          // Button html
          $button_html.= "<li data-target='#carouselExampleIndicators' data-slide-to='".$image_count."' class='".$active_class."'></li>";
      }
   }
  
   
  ?>
<!DOCTYPE html>
<html>
  <head>
    <title>Admin | Dashboard</title>
    <?php include('include/head.php');?>
    <style type="text/css">
      #overlay{
      position:fixed;
      z-index:99999;
      top:0;
      left:0;
      bottom:0;
      right:0;
      background:rgba(0,0,0,0.9);
      transition: 1s 0.4s;
      }
      #progress{
      height:1px;
      background:#fff;
      position:absolute;
      width:0;
      top:50%;
      }
      #progstat{
      font-size:0.7em;
      letter-spacing: 3px;
      position:absolute;
      top:50%;
      margin-top:-40px;
      width:100%;
      text-align:center;
      color:#fff;
      }
    </style>
    <script type="text/javascript">
      (function(){
      function id(v){return document.getElementById(v); }
      function loadbar() {
        var ovrl = id("overlay"),
            prog = id("progress"),
            stat = id("progstat"),
            img = document.images,
            c = 0;
            tot = img.length;
      
        function imgLoaded(){
          c += 1;
          var perc = ((100/tot*c) << 0) +"%";
          prog.style.width = perc;
          stat.innerHTML = "Loading "+ perc;
          if(c===tot) return doneLoading();
        }
        function doneLoading(){
          ovrl.style.opacity = 0;
          setTimeout(function(){ 
            ovrl.style.display = "none";
          }, 1200);
        }
        for(var i=0; i<tot; i++) {
          var tImg     = new Image();
          tImg.onload  = imgLoaded;
          tImg.onerror = imgLoaded;
          tImg.src     = img[i].src;
        }    
      }
      document.addEventListener('DOMContentLoaded', loadbar, false);
      }())
    </script>   
  </head>
  <body class="hold-transition sidebar-mini layout-fixed">
    <div id="overlay">
      <div id="progstat"></div>
      <div id="progress"></div>
    </div>
    <div class="wrapper">
    <!-- Navbar -->
    <?php include('include/navbar.php');?>
    <!-- /.navbar -->
    <!-- Main Sidebar Container -->
    <?php include('include/sidebar.php');?>
    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <div class="content-header">
        <div class="container-fluid">
          <div class="row mb-2">
            <div class="col-sm-6">
              <h1 class="m-0 text-dark">Dashboard</h1>
            </div>
            <!-- /.col -->
            <div class="col-sm-6">
              <ol class="breadcrumb float-sm-right">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
              </ol>
            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </div>
        <!-- /.container-fluid -->
      </div>
      <!-- /.content-header -->
      <section class="content">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?php echo $_SESSION['all']; ?></h3>
                <p>Enquiries</p>
              </div>
              <div class="icon">
                <i class="ion ion-search"></i>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <?php
                  $rpl=($_SESSION['replay']*100)/$_SESSION['all'];
                  ?>
                <h3><?php echo round($rpl);?><sup style="font-size: 20px">%</sup></h3>
                <p>Responses</p>
              </div>
              <div class="icon">
                <i class="ion ion-reply-all"></i>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?php echo $_SESSION['team']; ?></h3>
                <p>Team Members</p>
              </div>
              <div class="icon">
                <i class="fa fa-users"></i>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3><?php echo $_SESSION['visiter']; ?></h3>
                <p>Unique Visitors</p>
              </div>
              <div class="icon">
                <i class="ion ion-pie-graph"></i>
              </div>
            </div>
          </div>
          <div class="col-lg-12 col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">User Ratings Analysis</h3>
              </div>
              <div class="card-body text-center">
                <div class="row">
                  <div class="col-md-6 col-6">
                    <h1>
                      <b><?php echo round($AVGRATE,1);?></b> 
                      <i class="fa fa-star" data-rating="2" style="font-size:35px;color:#ff9f00;"></i>
                    </h1>
                    <h5><?=$Total;?> ratings and <?=$Total_review;?> reviews</h5>
                  </div>
                  <div class="col-md-6 col-6">
                    <?php
                      while($db_rating= mysqli_fetch_array($rating))
                      {
                        if($db_rating["rating"]==1)
                        {
                        echo'<h5>
                              Total '.$db_rating["rating"].' <i class="fa fa-star text-danger" data-rating="2" style="font-size:20px;">
                            </i> 
                            ratings are '.$db_rating["Total"].'
                          </h5>';
                        }
                        elseif($db_rating["rating"]==2)
                        {
                        echo'<h5>
                              Total '.$db_rating["rating"].' <i class="fa fa-star text-warning" data-rating="2" style="font-size:20px">
                            </i> 
                            ratings are '.$db_rating["Total"].'
                          </h5>';
                        }
                        if($db_rating["rating"]==3)
                        {
                        echo'<h5>
                              Total '.$db_rating["rating"].' <i class="fa fa-star text-primary" data-rating="2" style="font-size:20px;">
                            </i> 
                            ratings are '.$db_rating["Total"].'
                          </h5>';
                        }
                        if($db_rating["rating"]==4)
                        {
                        echo'<h5>
                              Total '.$db_rating["rating"].' <i class="fa fa-star text-info" data-rating="2" style="font-size:20px">
                            </i> 
                            ratings are '.$db_rating["Total"].'
                          </h5>';
                        }
                        elseif($db_rating["rating"]==5)
                        {
                        echo'<h5>
                              Total '.$db_rating["rating"].' <i class="fa fa-star
                              text-success" data-rating="2" style="font-size:20px;">
                            </i> 
                            ratings are '.$db_rating["Total"].'
                          </h5>';
                        }
                      }
                      ?>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="content">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Rating List</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <table id="example1" class="table table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>Sr. No.</th>
                      <th>Rating</th>
                      <th>Review</th>
                      <th>Date</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                      $sr=1;
                      $cl="text-success";
                      $review = mysqli_query($conn,"SELECT * FROM rate WHERE review IS NOT NULL order by rId desc");
                      while($db_review= mysqli_fetch_array($review))
                      {
                        if($db_review['rating']==1)
                        {
                          $cl="text-danger";
                        }
                        elseif($db_review['rating']==2)
                        {
                          $cl="text-warning";
                        }
                        elseif($db_review['rating']==3)
                        {
                          $cl="text-primary";
                        }
                        elseif($db_review['rating']==4)
                        {
                          $cl="text-info";
                        }
                        elseif($db_review['rating']==5)
                        {
                          $cl="text-success";
                        }
                      ?>
                    <tr>
                      <td><?php echo $sr; ?></td>
                      <td><?=$db_review['rating'];?>
                        <i class="fa fa-star fa-lg <?php echo $cl;?>" data-rating="2"></i>
                      </td>
                      <td>
                        <?=$db_review['review'];?>
                      </td>
                      <td>
                        <?php
                          $phpdate = strtotime($db_review['reviewOn']);
                          $mysqldate = date( 'jS F Y', $phpdate );
                          
                          echo $mysqldate;
                          ?>
                      </td>
                    </tr>
                    <?php 
                      $sr++;}
                      ?>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
      </section>
    </div>
    <?php include('include/footer.php');?>
    <?php include('include/script.php');?>
    <?php include('include/dTable.php');?>
  </body>
</html>