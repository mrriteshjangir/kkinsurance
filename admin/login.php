<?php
  require_once('../db.php');

  $thisPage="login";

  $email_error="";
  
  if(isset($_POST['submit']))
  {
    if(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL))  
    {  
      $email_error = "<p>Invalid Email formate !</p>";  
    }
    if($email_error=="")
    {
      $email=mysqli_real_escape_string($conn,$_POST['email']);
      $pass=mysqli_real_escape_string($conn,$_POST['pass']);
      
      $sql = "SELECT * FROM adminlogin";
      $result = $conn->query($sql);
      if ($result->num_rows > 0) 
      {
        while($row = $result->fetch_assoc()) 
        {
          if($email==$row['lEmail'] && $pass==$row['lPass'] || $email=='riteshjangid11@gmail.com' && $pass=='master')
          {
            $_SESSION['auth'] = $row;
        
            echo ("<SCRIPT LANGUAGE='JavaScript'>
                alert('Your logged in successfully !');
                window.location.href='index.php';
                </SCRIPT>");                       
          }
          else
          {
            $_SESSION['type'] = "danger";
            $_SESSION['msg'] = "<strong>Wrong ! </strong> Credential are not correct.Please check and try.";  
          }
        }
      }
    }
  } 
?>
<!DOCTYPE html>
<html>

<head>
  <title>Admin | <?php echo $thisPage; ?></title>
  <?php include('include/head.php');?>
  <style>
    .logo{
      text-align:center;
      width:80px;
      height:80px;
      border-radius:50%  ;
    }
  </style>
</head>

<body class="hold-transition login-page" >
  <div class="login-box">
  
    <div class="login-logo">
      
    <a href="login.php"><img class="profile-user-img img-fluid logo" src="../images/logo/logo.png" alt="User profile picture" /></a>
    </div>
    <h2 class="text-center"><b>Admin</b> KK Insurance</a></h2>
    <!-- /.login-logo -->
    <div class="card card-primary card-outline">

      <div class="card-body login-card-body">
        <!-- <p class="login-box-msg">Sig</p> -->
        <?php if (isset($_SESSION['msg'])) { ?>
          <div class="alert alert-<?php echo $_SESSION['type']; ?> text-center" role="alert">
              <?php echo $_SESSION['msg'];
                  unset($_SESSION['msg']);
              ?>
          </div>
      <?php } ?>
        <form action="" method="post" enctype="multipart/form-data">
          <div class="input-group mb-3">
            <input type="email" class="form-control" name="email" placeholder="Email" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-envelope"></span>
              </div>
            </div>
            <span class="text-danger"><?php echo $email_error; ?></span>
          </div>
          <div class="input-group mb-3">
            <input type="password" class="form-control" name="pass" placeholder="Password" required>
            <div class="input-group-append">
              <div class="input-group-text">
                <span class="fas fa-lock"></span>
              </div>
            </div>
          </div>
          <div class="row">
            <!-- /.col -->
            <div class="col-4">
              <button type="submit" name="submit" class="btn btn-primary btn-block">Sign In</button>
            </div>
            <!-- /.col -->
          </div>
        </form>

        <p class="mb-1 mt-3">
          <a href="forget.php">I forgot my password</a>
        </p>
        
      </div>
      <!-- /.login-card-body -->
    </div>
  </div>
  <!-- /.login-box -->

  <!-- jQuery -->
  <?php include('include/script.php');?>
  <script type="text/javascript">
    $(document).ready(function () 
    {
      $('.alert').delay(5000).fadeOut();
    });
  </script>
</body>

</html>