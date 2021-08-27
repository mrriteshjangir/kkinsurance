<?php
  require_once("../db.php");

  $thisPage="Send Bulk Message";

  $submitted=2;

  $Page="Edit Client Contacts";

  if(!isset($_REQUEST['edit']))
  {
    echo '<script type="text/javascript">
            window.location="sendbulk.php";
          </script>';
        exit;
  }
   
  $q=$_REQUEST['edit'];

  $fname_error='';
  $lname_error='';
  $mobile_error='';
  $email_error = ''; 

  if(isset($_POST["update"]))  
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
          
      $sql = "UPDATE contacts SET cName='".$name."',cEmail='".strtolower($email)."',cMobile='".$mobile."', editedOn=now() WHERE cId='".$q."'";
      
      if ($conn->query($sql) === TRUE) 
      {
        $submitted=1;

        $_SESSION['type'] = "success";
        $_SESSION['msg'] = "<strong>Done! </strong> Contact edited successfully.";
      } 
      else 
      {
        $submitted=0;

        $_SESSION['type'] = "danger";
        $_SESSION['msg'] = "<strong>Error:  ! </strong>.$sql. <br> .$conn->error.";
      }
    }       
  }  
 ?>


<!DOCTYPE html>
<html>
  <head>
    <title>Admin | <?php echo ucfirst($Page); ?></title>
    <?php include('include/head.php');?>
  </head>
  <body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
      <?php include('include/navbar.php');?>
      <?php include('include/sidebar.php');?>
      <div class="content-wrapper">
        <div class="content-header">
          <div class="container-fluid">
            <div class="row mb-2">
              <div class="col-sm-6">
                <h1 class="m-0 text-dark"><?php echo ucfirst($Page); ?></h1>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                  <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                  <li class="breadcrumb-item active"><?php echo ucfirst($Page); ?></li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <section class="content">
          <?php if (isset($_SESSION['msg'])) { ?>
            <div class="alert alert-<?php echo $_SESSION['type']; ?> text-center" role="alert">
              <?php echo $_SESSION['msg'];unset($_SESSION['msg']); ?>
            </div>
          <?php } ?>
          <div class="row">
            <div class="col-md-12">
              <div class="card card-primary">
                <div class="card-header">
                  <h3 class="card-title"><?php echo ucfirst($Page); ?></h3>
                </div>
                <form role="form" method="post" action="" enctype="multipart/form-data">
                  <div class="card-body">
                    <?php
                      $sql = "SELECT * FROM contacts WHERE cId='".$q."'";
                      $result = $conn->query($sql);
                      $arr_data = [];
                      if ($result->num_rows > 0) 
                      {
                        $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                      }
                    ?>
                    <?php 
                      if(!empty($arr_data)) 
                      { 
                        foreach($arr_data as $data) 
                        { 
                          $pizza  =$data['cName'];
                          $pieces = explode(" ", $pizza);
                          $fName=$pieces[0];
                          $lName=$pieces[1];
                    ?>
                    <div class="row">
                      <div class="col-md-6">
                        <div class="form-group">
                          <input class="form-control" type="text" name="fname" value="<?php if($submitted==0){ echo $_POST['fname'];}else{ echo $fName;}?>" placeholder="Enter First Name" required>
                          <span class="text-danger"><?php echo $fname_error; ?></span>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <input class="form-control" type="text" name="lname" value="<?php if($submitted==0){ echo $_POST['lname'];}else{ echo $lName;}?>" placeholder="Enter Last Name" required>
                          <span class="text-danger"><?php echo $lname_error; ?></span>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <input class="form-control" type="text" name="mobile" value="<?php if($submitted==0){ echo $_POST['mobile'];}else{ echo $data['cMobile'];}?>" placeholder="Enter Mobile Number" min-length="10" max-length="10">
                          <span class="text-danger"><?php echo $mobile_error; ?></span>
                        </div>
                      </div>
                      <div class="col-md-6">
                        <div class="form-group">
                          <input class="form-control" type="text" name="email" value="<?php if($submitted==0){ echo $_POST['email'];}else{ echo $data['cEmail'];}?>" placeholder="Enter Email Address">
                          <span class="text-danger"><?php echo $email_error; ?></span>
                        </div>
                      </div>
                    </div>
                    <?php }} ?>
                  </div>
                  <div class="card-footer">
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <button type="reset" name="reset" class="btn btn-danger">Clear</button>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </section>
      </div>
      <?php include('include/footer.php');?>
    </div>
    <?php include('include/script.php');?>
    <?php include('include/dTable.php');?>
    <script type="text/javascript">
      $(document).ready(function () {
        $('.alert').delay(5000).fadeOut();
      });
    </script>
  </body>
</html>