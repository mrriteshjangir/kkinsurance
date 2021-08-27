<?php
  require_once('../db.php');
  
  $thisPage='Send Bulk Message';
  
  $showw="none";
  
  $tab="contact";
  
  $submitted=0;
  
  include('include/mailSender.php');
  
  if(!isset($_SESSION['auth']['lId']))
  {
  echo '<script type="text/javascript">
        window.location="login.php";
      </script>';
  exit;
  }
  
  $fname_error='';
  
  $lname_error='';
  
  $mobile_error='';
  $email_error = '';  
  $subject_error = '';
  $body_error='';
  $file_error='';
  $attch='';
  $attachName="";
  
  if(isset($_POST["add"]))  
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
  
    if($fname_error == "" && $lname_error == "" && $email_error == "" && $mobile_error == "")  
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

      if($chekka>1){
        $_SESSION['type'] = "danger";
        $_SESSION['msg'] = "<strong>Duplicate :  ! </strong> A contact alredy present with this Mobile & Email.";
      }
      elseif($checkrows>0) 
      {
        $_SESSION['type'] = "danger";
        $_SESSION['msg'] = "<strong>Duplicate :  ! </strong> A contact alredy present with this Mobile.";
      }
      elseif($checkrows1>0){
        $_SESSION['type'] = "danger";
        $_SESSION['msg'] = "<strong>Duplicate :  ! </strong> A contact alredy present with this Email.";
      }

      else
      {
        $sql = "INSERT INTO contacts (cName, cEmail,cMobile,receivedOn) VALUES ('".$name."','".strtolower($email)."','".$mobile."',now())";
        if ($conn->query($sql) === TRUE) 
        {
          $submitted=1;
  
          $tab="contact";
  
          $_SESSION['type'] = "success";
          $_SESSION['msg'] = "<strong>Saved ! </strong> Contact saved successfully.";
        } 
        else 
        {
          $_SESSION['type'] = "danger";
          $_SESSION['msg'] = "<strong>Error:  ! </strong>.$sql. <br> .$conn->error.";
        }
      }  
    }
  }
  
  
  if(isset($_POST["sendemail"]))  
  { 
    if(empty($_POST["email"]))
    {
      $email_error = "<p>Email can't be empty !</p>";
    }
    else
    {
      $pizza  =$_POST['email'];
      $pieces = explode(";", $pizza);
      foreach($pieces as $i =>$key) 
      {
        if(!filter_var($key, FILTER_VALIDATE_EMAIL))  
        {  
          $email_error = "<p>Invalid Email formate !</p>";  
        }
      }
    }
    if(empty($_POST["subject"]))
    {
      $subject_error = "<p>Subject can't be empty !</p>";
    }
    if(empty($_POST["body"]) && $_POST["body"]=="")
    {
      $body_error = "<p>Message body can't be empty !</p>";
    }
  
    if($email_error == "" && $subject_error=="" && $body_error=="")  
    {  
      if (!empty($_FILES['upload']['size']))
      {
        $files = array_filter($_FILES['upload']['name']); 
        $total_count = count($_FILES['upload']['name']);
        // size of files
        $total_size=$_FILES['upload']['size'];

        if($total_size>5242880)
        {
          // Loop through every file
          for( $i=0 ; $i < $total_count ; $i++ ) 
          {
            //The temp file path is obtained
            $tmpFilePath = $_FILES['upload']['tmp_name'][$i];
            //A file path needs to be present
            if ($tmpFilePath != "")
            {
              //Setup our new file path
              $newFilePath = "img/sent/" . $_FILES['upload']['name'][$i];
              //File is uploaded to temp dir
              if(!file_exists($newFilePath))
              {
                if(move_uploaded_file($tmpFilePath, $newFilePath)) 
                {}
              }
              else
              { 
                $showw="block;";
                $file_error = "<p>File with '".$_FILES['upload']['name'][$i]."'
                  Name is alredy present.Try another file or Try after changing name of file !</p>";
              }
            }
          }
          // File path
          $attch.="img/sent/" ;      
          $attch.= implode(',img/sent/', $files);

          // File Name
          $attachName.=implode(',', $files);
        }
        else
        {
          $file_error = "<p>Limit Over !!! Only <b>5MB<b> allowed !</p>";
        }
      }
   
      $email=mysqli_real_escape_string($conn,$_POST['email']);

      $subject=mysqli_real_escape_string($conn,$_POST['subject']);

      $body=mysqli_real_escape_string($conn,$_POST['body']);

      if($file_error=="")
      {
        $pizza  =$email;
        $pieces = explode(";", $pizza);
        foreach($pieces as $i =>$key) 
        {

          $sql = "INSERT INTO sent (sEmail, sSubject, sBody,sAttach,attachName,receivedOn)VALUES ('".strtolower($key)."','".$subject."','".$body."','".$attch."','".$attachName."',now())";
  
          if ($conn->query($sql) === TRUE) 
          {

            $to = $key;
            $from = 'key@kkinsuranceservices.com';
            $namee = 'KKInsurance';

            $error=attchmailer($to,$from, $namee ,$subject, $body,$attch);

            if($error==1)
            {
              $submitted=1;

              $tab="email";

              $_SESSION['type'] = "success";
              $_SESSION['msg'] = "<strong>Done! </strong> Message sent succssfully !";
            }
          } 
          else 
          {
            $_SESSION['type'] = "danger";
            $_SESSION['msg'] = "<strong>Error:  ! </strong>.$sql. <br> .$conn->error.";
          }
        }
      }    
    } 
  }   
?>
<!DOCTYPE html>
<html>
  <head>
    <title>Admin | <?php echo ucfirst($thisPage);?></title>
    <?php include('include/head.php'); ?>
  </head>
  <body class="hold-transition sidebar-mini">
    <div class="wrapper">
      <!-- Navbar -->
      <?php include('include/navbar.php'); ?>
      <!-- /.navbar -->
      <!-- Main Sidebar Container -->
      <?php include('include/sidebar.php'); ?>
      <!-- Content Wrapper. Contains page content -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1><?php echo ucfirst($thisPage);?></h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                  <li class="breadcrumb-item active"><?php echo ucfirst($thisPage);?></li>
                </ol>
              </div>
            </div>
          </div>
        </section>
        <section class="content">
          <?php if (isset($_SESSION['msg'])) { ?>
          <div class="alert alert-<?php echo $_SESSION['type']; ?> text-center" role="alert">
            <?php echo $_SESSION['msg'];
              unset($_SESSION['msg']);
              ?>
          </div>
          <?php } ?>
          <div class="row">
            <div class="col-md-12">
              <nav>
                <div class="nav nav-tabs" id="nav-tab" role="tablist">
                  <a class="nav-item nav-link <?php if($tab=='contact'){echo 'active';} ?>" id="nav-home-tab" data-toggle="tab" href="#nav-home" role="tab" aria-controls="nav-home" aria-selected="<?php if($tab=='contact'){echo 'true';} ?>">Add Contacts</a>
                  <a class="nav-item nav-link <?php if($tab=='message'){echo 'active';} ?>" id="nav-profile-tab" data-toggle="tab" href="#nav-profile" role="tab" aria-controls="nav-profile" aria-selected="<?php if($tab=='contact'){echo 'true';} ?>">Send Bulk Messages</a>
                  <a class="nav-item nav-link <?php if($tab=='email'){echo 'active';} ?>" id="nav-contact-tab" data-toggle="tab" href="#nav-contact" role="tab" aria-controls="nav-contact" aria-selected="<?php if($tab=='contact'){echo 'true';} ?>">Send Bulk Mail</a>
                </div>
              </nav>
              <div class="tab-content" id="nav-tabContent">
                <div class="tab-pane fade <?php if($tab=='contact'){echo 'show active';} ?>" id="nav-home" role="tabpanel" aria-labelledby="nav-home-tab">
                  <?php 
                    include('include/addcontact.php');
                    include('include/viewcontact.php');
                    ?>
                </div>
                <div class="tab-pane fade <?php if($tab=='message'){echo 'show active';} ?>" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
                  <?php
                    include('include/sendbulkmessages.php');
                    include('include/viewbulkmessages.php');
                    ?>
                </div>
                <div class="tab-pane fade <?php if($tab=='email'){echo 'show active';} ?>" id="nav-contact" role="tabpanel" aria-labelledby="nav-contact-tab">
                  <?php 
                    include('include/sendbulkemails.php'); 
                    include('include/viewbulkemails.php');
                    ?>
                </div>
              </div>
            </div>
          </div>
          <!-- /.row -->
        </section>
      </div>
      <?php include('include/footer.php'); ?>
    </div>
    <?php include('include/script.php'); ?>
    <?php include('include/dTable.php');?>
    <script>
      $(document).ready(function() {
        $('#file-reset #reset').on('click', function() {     
          $('#file').val('');
        });
      
        updateList = function() 
        {
          $('.dis').css({ "display": "block" });
          var input = document.getElementById('file');
          var output = document.getElementById('fileList');
          var children = "";
          for (var i = 0; i < input.files.length; ++i) 
          {
            children += '<li>' + input.files.item(i).name + '</li>';
          }
          output.innerHTML = '<ul>'+children+'</ul>';
        }
        
        $('.alert').delay(5000).fadeOut();
        
        bsCustomFileInput.init();
        
        $('.delete').click(function () {
          var el = this;

          // Delete id
          var deleteid = $(this).data('id');

          // Confirm box
          bootbox.confirm("Do you really want to delete record?", function (result) {

            if (result) {
              // AJAX Request
              $.ajax({
                url: 'deletecontact.php',
                type: 'POST',
                data: {
                  id: deleteid
                },
                success: function (response) {

                // Removing row from HTML Table
                  if (response == 1) {
                    $(el).closest('tr').css('background', 'tomato');
                    $(el).closest('tr').fadeOut(800, function () {
                      $(this).remove();
                    });
                  } 
                  else {
                    bootbox.alert('Record not deleted.');
                  }
                }
              });
            }

          });
        });
      });
      
      $(function () {
        // Text area
        $('#compose-textarea').summernote();
        
        // all checkbox
        $('.checkbox-toggle').click(function () {
          var clicks = $(this).data('clicks')
          if (clicks) {
            $('.mailbox-messages input[type=\'checkbox\']').prop('checked', false)
            $('.checkbox-toggle .far.fa-check-square').removeClass('fa-check-square').addClass('fa-square')
          } else {
            $('.mailbox-messages input[type=\'checkbox\']').prop('checked', true)
            $('.checkbox-toggle .far.fa-square').removeClass('fa-square').addClass('fa-check-square')
          }
          $(this).data('clicks', !clicks)
        })

        $('.checkbox-toggle1').click(function () {
          var clicks = $(this).data('clicks')
          if (clicks) {
            $('.m-box input[type=\'checkbox\']').prop('checked', false)
            $('.checkbox-toggle1 .far.fa-check-square').removeClass('fa-check-square').addClass('fa-square')
          } else {
            $('.m-box input[type=\'checkbox\']').prop('checked', true)
            $('.checkbox-toggle1 .far.fa-square').removeClass('fa-square').addClass('fa-check-square')
          }
          $(this).data('clicks', !clicks)
        })
      });
    </script>

    <script type="text/javascript">
      $(document).ready(function(){
        $('.chkbx').click(function(){
          var text="";
          $('.chkbx:checked').each(function(){
            text+=$(this).val()+';';
          });
          text=text.substring(0,text.length-1);
          $('#selectedtext').val(text);
        });
      });

      $(document).ready(function(){
        $('.checkbox-toggle').click(function(){
          var text="";
          $('.chkbx:checked').each(function(){
            text+=$(this).val()+';';
          });
          text=text.substring(0,text.length-1);
          $('#selectedtext').val(text);
        });
      });

    
      $(document).ready(function(){
        $('.chkbx1').click(function(){
          var text="";
          $('.chkbx1:checked').each(function(){
            text+=$(this).val()+';';
          });
          text=text.substring(0,text.length-1);
          $('#selectedmobi').val(text);
        });
      });

      $(document).ready(function(){
        $('.checkbox-toggle1').click(function(){
          var text="";
          $('.chkbx1:checked').each(function(){
            text+=$(this).val()+';';
          });
          text=text.substring(0,text.length-1);
          $('#selectedmobi').val(text);
        });
      });
    </script>
  </body>
</html>