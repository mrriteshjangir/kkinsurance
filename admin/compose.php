<?php
  require_once('../db.php');
  
  $thisPage='compose mail';
  
  $showw="none";

  $submitted=0;

  include('include/mailSender.php');
  
  if(!isset($_SESSION['auth']['lId']))
  {
    echo '<script type="text/javascript">
            window.location="login.php";
          </script>';
    exit;
  }
  
  $email_error = '';  
  $subject_error = '';
  $body_error='';
  $file_error='';
  $attch='';
  $dok=0;
  $attachName="";
  
  if(isset($_POST["draft"]))  
  {  
    if(empty($_POST["email"]))
    {
      $dok=1;
      if(empty($_POST["subject"]))
      {
        $dok=2;
        if(!preg_match("/^[a-zA-Z]*$/",$_POST["body"]))
        {
          $dok=3;
        }
      }
    }
  
    
    
    if($dok!=3)
    {
      if(!empty($_POST["email"]))  
      {  
        if(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL))  
        {  
          $email_error = "<p>Invalid Email formate !</p>";  
        } 
      }
  
      if($email_error == "")  
      {  
        $email=mysqli_real_escape_string($conn,$_POST['email']);
        
        $subject=mysqli_real_escape_string($conn,$_POST['subject']);
  
        $body=mysqli_real_escape_string($conn,$_POST['body']);
  
        $sql = "INSERT INTO draft (dEmail, dSubject, dBody, receivedOn)VALUES ('".strtolower($email)."','".$subject."','".$body."',now())";
        
        if ($conn->query($sql) === TRUE) 
        {
          $submitted=1;
          
          $_SESSION['type'] = "success";
          $_SESSION['msg'] = "<strong>Done! </strong> Message saved as draft.";
        } 
        else 
        {
          $_SESSION['type'] = "danger";
          $_SESSION['msg'] = "<strong>Error:  ! </strong>.$sql. <br> .$conn->error.";
        }
      }    
    }
    else
    {
      $_SESSION['type'] = "danger";
      $_SESSION['msg'] = "<strong>Alert! </strong> All fileds are can't empty.";
    }  
  }  
  
  
  
  if(isset($_POST["send"]))  
  { 
    if(empty($_POST["email"]))
    {
      $email_error = "<p>Email can't be empty !</p>";
    }
    else
    {
      if(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL))  
        {  
          $email_error = "<p>Invalid Email formate !</p>";  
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
        $files = array_filter($_FILES['upload']['name']); //Use something similar before processing 
          // Count the number of uploaded files in array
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
  
				   $sql="INSERT INTO sent(sEmail,sSubject,sBody,sAttach,attachName,receivedOn)VALUES('".strtolower($email)."','".$subject."','".$body."','".$attch."','".$attachName."',now())";
    
          if ($conn->query($sql) === TRUE) 
          {

            $to = $email;
            $from = 'key@kkinsuranceservices.com';
            $namee = 'KK Insurance Services';

            $error=attchmailer($to,$from, $namee ,$subject, $body,$attch);

            if($error==1)
            {
              $submitted=1;

              $_SESSION['type'] = "success";
              $_SESSION['msg'] = "<strong>Done! </strong> Email sent succssfully !";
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
          <!-- /.container-fluid -->
        </section>
        <!-- Main content -->
        <section class="content">
          <?php if (isset($_SESSION['msg'])) { ?>
          <div class="alert alert-<?php echo $_SESSION['type']; ?> text-center" role="alert">
            <?php echo $_SESSION['msg'];
              unset($_SESSION['msg']);
              ?>
          </div>
          <?php } ?>
          <div class="row">
            <div class="col-md-3">
              <a href="inbox.php" class="btn btn-primary btn-block mb-3">Back to Inbox</a>
              <?php include('include/folder.php');?>
              <!-- /.card -->
            </div>
            <!-- /.col -->
            <div class="col-md-9">
              <div class="card card-primary card-outline">
                <div class="card-header">
                  <h3 class="card-title">Compose New Message</h3>
                </div>
                <!-- /.card-header -->
                <form role="form" method="post" action="" enctype="multipart/form-data">
                  <div class="card-body">
                    <div class="form-group">
                      <input class="form-control" type="email" name="email" value="<?php if($submitted==0){ echo $_POST['email'];}?>" placeholder="To:">
                      <span class="text-danger"><?php echo $email_error; ?></span>
                    </div>
                    <div class="form-group">
                      <input class="form-control" value="<?php if($submitted==0){ echo $_POST['subject'];}?>" type="text" name="subject" placeholder="Subject:">
                      <span class="text-danger"><?php echo $subject_error; ?></span>
                    </div>
                    <div class="form-group">
                      <textarea id="compose-textarea" type="text" name="body" class="form-control" row="5">
                        <?php if($submitted==0){ echo $_POST['body'];}?>
                      </textarea>
                      <span class="text-danger"><?php echo $body_error; ?></span>
                    </div>
                    <div class="form-group">
                      <div class="btn btn-default btn-file">
                        <i class="fas fa-paperclip"></i> Attachment
                        <input name="upload[]" id="file"  type="file" value="<?php if($submitted==0){ echo $_POST['upload'];}?>" onchange="javascript:updateList()" multiple>
                      </div>
                      <button style="display:<?php echo $showw; ?>" id="file-reset" class="btn-sm btn-danger dis mt-1">Rest</button>
                      <p class="help-block">Max. 5MB</p>
                      <span class="text-danger"><?php echo $file_error; ?></span>
                      <p style="display:<?php echo $showw; ?>" class="dis">Selected files:</p>
                      <div style="display:<?php echo $showw; ?>" class="dis" id="fileList"></div>
                    </div>
                  </div>
                  <!-- /.card-body -->
                  <div class="card-footer">
                    <div class="float-right">
                      <button type="submit" name="draft" onclick="return confirm('Do you want to save this Message in draft ?');" class="btn btn-default"><i class="fas fa-pencil-alt"></i> Draft</button>
                      <button type="submit" name="send" class="btn btn-primary"><i class="far fa-envelope"></i> Send</button>
                    </div>
                    <button type="reset" id="reset" name="reset" onclick="$('.dis').css({ 'display': 'none' });" class="btn btn-default"><i class="fas fa-times"></i> Discard</button>
                  </div>
                  <!-- /.card-footer -->
              </div>
              </form>
              <!-- /.card -->
            </div>
            <!-- /.col -->
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
      </div>
      <!-- /.content-wrapper -->
      <?php include('include/footer.php'); ?>
      <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
    <?php include('include/script.php'); ?>
    <!-- Page Script -->
    <script>
      $(document).ready(function() {
       $('#file-reset #reset').on('click', function() {     
          $('#file').val('');
       });
      });
      $(document).ready(function ()
       {
      
        updateList = function() {
        $('.dis').css({ "display": "block" });
        var input = document.getElementById('file');
        var output = document.getElementById('fileList');
        var children = "";
        for (var i = 0; i < input.files.length; ++i) {
            children += '<li>' + input.files.item(i).name + '</li>';
        }
        output.innerHTML = '<ul>'+children+'</ul>';
      }
        $('.alert').delay(5000).fadeOut();
        bsCustomFileInput.init();
      });
      $(function () {
        //Add text editor
        $('#compose-textarea').summernote()
      });
    </script>
  </body>
</html>
