<?php
  require_once('db.php');
  
  include('include/visitor.php');
  
  include('admin/include/mailSender.php');
  
  if(isset($_POST["done"])) 
  {  
    // $visitor_ip= getUserIpAddr();
  
    $review=mysqli_real_escape_string($conn,$_POST['review']);
  
    $sql2= "UPDATE rate SET review='".$review."',reviewOn=now() WHERE ip='".$visitor_ip."'";
    if($conn->query($sql2) === TRUE) 
    {
      $_SESSION['type'] = "success";
      $_SESSION['msg'] = "<strong>Thank You , </strong> for your feedback.";
    } 
    else 
    {
      $_SESSION['type'] = "danger";
      $_SESSION['msg'] = "<strong>Please:  ! </strong> Rate us befor feedback !";
    }     
  }      
  
  $fname_error = '';  
  $lname_error = '';  
  $email_error = '';
  $mobile_error='';
  $intrest_error='';
  $intrest='';
  
  if(isset($_POST["send"]))  
  {  
    if(!preg_match("/^[a-zA-Z ]*$/", $_POST["fname"]))  
    {  
      $fname_error = "<p>Only Letters and whitespace allowed !</p>";  
    } 
  
    if(!preg_match("/^[a-zA-Z ]*$/", $_POST["lname"]))  
    {  
      $lname_error = "<p>Only Letters and whitespace allowed !</p>";  
    } 
  
    if(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL))  
    {  
      $email_error = "<p>Invalid Email formate !</p>";  
    }  
  
    if(!preg_match("/^[6-9{1}0-9{9}]*$/", $_POST["mobile"]))  
    {  
      $mobile_error = "<p>Invalid mobile number formate !</p>";  
    }
  
    if(empty($_POST["check"]))  
    {  
      $intrest_error = "<p>Please select aleast one Plan !</p>";  
    }
   
    if($fname_error == "" && $lname_error == "" && $email_error == "" && $mobile_error == "" && $intrest_error=="")  
    {  
      $email=mysqli_real_escape_string($conn,$_POST['email']);
  
      $name=mysqli_real_escape_string($conn,ucfirst($_POST['fname'])).' '.mysqli_real_escape_string($conn,ucfirst($_POST['lname']));
  
      $mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
      
      $chekka=0;
  
      $check=mysqli_query($conn,"SELECT * FROM contacts WHERE cMobile='".$mobile."'");
      
      $checkrows=mysqli_num_rows($check);
  
      $check1=mysqli_query($conn,"SELECT * FROM contacts WHERE cEmail='".$email."'");
      
      $checkrows1=mysqli_num_rows($check1);
  
      $chekka=$checkrows+$checkrows1;
  
      if($chekka>0) 
      {
        
      }
  
      else
      {
        mysqli_query($conn, "INSERT INTO contacts (cName, cEmail,cMobile,receivedOn) VALUES ('".$name."','".strtolower($email)."','".$mobile."',now())");
      }
      
      $intrest = implode(',',$_POST['check']);
  
      $sub="Inquiry Regarding ".$intrest."";
  
      $subject=mysqli_real_escape_string($conn,$sub);
  
      $body1="Hello Sir, My self ".$name.".<br>I'm quite interested in ".$intrest.". Kindly, share me quotations for the following,<br>
        Here are my contact details :<br> 
        Name : ".$name."<br>
        Mobile : ".$mobile."<br>
        Email : ".$email."<br>
        Interested Plan :".$intrest."";
  
      $body=mysqli_real_escape_string($conn,$body1);
     
      $to   = $email;
      $from = 'key@kkinsuranceservices.com';
      $namee = 'KK Insurance Services';
      $subjectt = 'Thank You';
  
      $msg = '<!DOCTYPE html>
        <html lang="en">
        <head>
          <meta charset="utf-8">
          <meta name="viewport" content="width=device-width, initial-scale=1">
          <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
          <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
          <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
          <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
          <style type="text/css">
            body{
              background-color: goldenrod;  
            }
            .data{
              color:goldenrod!important;
              margin:5px 0px;
            }
            ul,li{
              display:inline;
            }
            a{
              color: goldenrod;
              margin-right: 5%;
            }
            a:hover{
              color: goldenrod;
              text-decoration: none;
            }
            .container{
              margin-top: 5%;
              border-radius:5px;
              background-color: black;
              text-align: center;
            }
            .main-logo
            {
              width: 200px;
              border-radius:5px!important;
              margin-top: 2%;
            }
            .main{
              text-align: left;
              margin: 2% 5%;
            }
  
            .footer{
              text-align: left;
              margin:2% 5%;
            }
            .link{
              text-align: center;
            }
            li .fa{
              padding: 5px;
              border-radius: 25px
            }
  
            .footer-logo{
              width: 150px;
              border-radius:5px!important
            }
            
            @media only screen and (max-width: 600px) 
            {
            
            .container{
                margin:10% auto 10% auto;
                border-radius:0;
                background-color: black;
                text-align: center;
              }
              .main-logo{
                width: 200px;
                border-radius:5px!important;
                margin-top: 2%;
              }
              .main{
                text-align: left;
                
              }
  
              .footer{
                text-align: left;
               
              }
              .link{
                text-align: left;
                margin-bottom: 2%
              }
              li .fa{
                padding: 5px;
                border-radius: 25px
              }
  
              .footer-logo{
                width: 150px;
                border-radius:5px!important
              }
          }
          </style>
        </head>
        <body>
          
        <div class="container">
          <img class="main-logo" src="data:image/jpeg;base64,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"/>
          <h3 class="mt-3 data" >Welcome to the KK Insurance Services</h3>
          <hr style="color: goldenrod;background-color: goldenrod">
            <div class="row main">
              <div class="col-md-12">
                <p style="color:goldenrod"><b>Hello '.$name.',</b><br>
                Thanks for your interest shown towards the following Insurance plan.<br>
                We are analyzing your need according your submitted form.<br>
                We will definitely get back to you very soon, with proper information.
            </div>
            </div>
            <hr style="color: goldenrod;background-color: goldenrod">
            <div class="row footer">
              <div class="col-md-6">
                <h4 class="data">Regards,</h4>
                <h3 class="data">Shubham S. Kalode</h3>
                <p class="data"><a href="tel:+918837533057" class="data"> +91 8837533057</a></p>
                <p class="data">Co-founder & MD</p>
                <p class="data">KK Insurance Services</p>
                <p class="data"><a href="mailto: key@kkinsuranceservices.com" class="data"> key@kkinsuranceservices.com</a></p>
              </div>
          </div>
        </body>
        </html>';
  
      $error=smtpmailer($to,$from, $namee ,$subjectt, $msg);
      
      if($error==1)
      {
        $sql = "INSERT INTO mail (mName, mEmail,mMobile,mIntrest,mSubject,mBody,receivedOn) VALUES ('".$name."','".strtolower($email)."','".$mobile."','".$intrest."','".$subject."','".$body."',now())";
        if ($conn->query($sql) === TRUE) 
        {
          $_SESSION['type'] = "success";
          $_SESSION['msg'] = "<strong>Thank You ! </strong> We will response you soon.";
        } 
        else 
        {
          $_SESSION['type'] = "danger";
          $_SESSION['msg'] = "<strong>Error:  ! </strong>.$sql. <br> .$conn->error.";
        }
      }
      else
      {
        $_SESSION['type'] = "danger";
        $_SESSION['msg'] = "<strong>Wrong :  ! </strong>Please provide a valid mail address !";
      }
    }       
  }
  include('include/headings.php') ;  
  ?>
<!DOCTYPE html>
<html lang="eng">
  <head>
    <title>KK Insurance Services</title>
    <?php include('include/head.php');?>
    <style type="text/css">
      /* Make the image fully responsive */
      .carousel-inner img {
      width: 100%;
      height: 100%;
      }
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
      .blink-me {
      animation: blinker 1s linear infinite;
      }
      @keyframes blinker {
      50% {
      color: transparent;
      }
      }
      .more1{
      display: none;
      }
      .myIm {
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
      }
      .myIm:hover {opacity: 0.7;}
      /* The Modal (background) */
      .moda {
      display: none; /* Hidden by default */
      position: fixed; /* Stay in place */
      z-index: 1; /* Sit on top */
      padding-top: 100px; /* Location of the box */
      left: 0;
      top: 0;
      width: 100%; /* Full width */
      height: 100%; /* Full height */
      overflow: auto; /* Enable scroll if needed */
      background-color: rgb(0,0,0); /* Fallback color */
      background-color: rgba(0,0,0,0.9); /* Black w/ opacity */
      }
      /* Modal Content (image) */
      .modal-conten {
      margin: auto;
      display: block;
      width: 50%;
      max-width: 400px;
      }
      /* Caption of Modal Image */
      .captio {
      margin: auto;
      display: block;
      width: 80%;
      max-width: 700px;
      text-align: center;
      color: #ccc;
      padding: 10px 0;
      height: 150px;
      }
      /* Add Animation */
      .modal-conten, .captio {  
      -webkit-animation-name: zoom;
      -webkit-animation-duration: 0.6s;
      animation-name: zoom;
      animation-duration: 0.6s;
      }
      @-webkit-keyframes zoom {
      from {-webkit-transform:scale(0)} 
      to {-webkit-transform:scale(1)}
      }
      @keyframes zoom {
      from {transform:scale(0)} 
      to {transform:scale(1)}
      }
      /* The Close Button */
      .clos {
      position: absolute;
      top: 15px;
      right: 35px;
      color: #f1f1f1;
      font-size: 40px;
      font-weight: bold;
      transition: 0.3s;
      }
      .clos:hover,
      .clos:focus {
      color: #bbb;
      text-decoration: none;
      cursor: pointer;
      }
      /* 100% Image Width on Smaller Screens */
      @media only screen and (max-width: 700px){
      .modal-conten {
      width: 100%;
      }
      }
      @media only screen and (min-width: 1200px){
      .modal-conten {
      width: 70%;
      }
      }
    </style>
    <script type="text/javascript">
      function showDetails(str) 
      {
        if (str=="")
        {
          document.getElementById("showPlan").innerHTML="";
          return;
        }
        var xmlhttp=new XMLHttpRequest();
        xmlhttp.onreadystatechange=function() 
        {
          if (this.readyState==4 && this.status==200) 
          {
            document.getElementById("showPlan").innerHTML=this.responseText;
          }
        }
        xmlhttp.open("GET","include/view-details.php?i="+str,true);
        xmlhttp.send();
      }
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
  <body onload="showData('getRatingData.php')">
    <div id="overlay">
      <div id="progstat"></div>
      <div id="progress"></div>
    </div>
    <!-- logo/navbar -->
    <?php include('include/header.php') ?>
    <!-- bannaer/flear -->
    <?php include('include/banner.php'); ?>
    <!-- Notification -->
    <div class="container mt-2">
      <?php if (isset($_SESSION['msg'])) { ?>
      <div class="alert alert-<?php echo $_SESSION['type']; ?> text-center" role="alert">
        <?php echo $_SESSION['msg'];
          unset($_SESSION['msg']);
          ?>
      </div>
      <?php } ?>
    </div>
    <!-- Home -->
    <?php include('include/homeDetail.php');?>
    <?php include('include/about.php');?>
    <!-- Services -->
    <div class="about-w3sec py-sm-3 ser" id="services" style="background-color:#F0E68C">
      <div class="container py-1">
        <div class="title-section pb-4">
          <h3 class="main-title-agile"><?php echo services; ?></h3>
          <span class="title-line">
          </span>
        </div>
        <div class="ins-sec1" style='margin-top:1rem'>
          <div class="row">
            <?php include('include/life.php'); ?>
            <?php include('include/health.php'); ?>
            <?php include('include/general.php'); ?>
          </div>
        </div>
      </div>
    </div>
    <div class='modal fade' id='planModal'>
      <div class='modal-dialog modal-lg'>
        <div class='modal-content' style="background-color: black;color: goldenrod">
          <div class='modal-body' id='showPlan'>
          </div>
          <div class="modal-footer">
            <a href="#contact"><button type="button" id="diss" onclick="diss()" class="btn btn-warning">Get Quote</button></a>
            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
    <!-- //services -->
    <?php include('include/team.php'); ?>
    <!-- stats -->
    <?php include('include/stats.php'); ?>
    <!-- gallery -->
    <?php include('include/gallery.php');?>
    
    <?php include('include/testimonial.php'); ?>
    <!-- contact -->
    <?php include('include/contactUs.php'); ?>
    <!-- News -->
    <?php include('include/news.php'); ?>
    <!-- footer -->
    <?php include('include/footer.php');?>
    <!-- js -->
    <?php include('include/script.php'); ?>
    <script type="text/javascript">
      function diss()
      {
        $('#planModal').modal('hide');
      }
    </script>
    <script type="text/javascript">
      $(document).ready(function()
      {
        $(".read1").click(function()
        { 
          $(this).prev().toggle();
      
          $(this).siblings('.dots1').toggle();
      
          if($(this).text()=='More1')
          { 
            $(this).text('Less');
          } 
          else
          {
            $(this).text('More');
          }
        });
      });
    </script>
    <script>
      (function($){
        $(document).on('contextmenu', 'img', function() {
            return false;
        })
      })(jQuery);
    </script>
  </body>
</html>