<?php
    require_once("../db.php");
    $thisPage="profile";
 
    $Page="Edit Profile";

    if(!isset($_SESSION['auth']['lId']))
    {
      echo '<script type="text/javascript">
                    window.location="login.php";
            </script>';
            exit;
    }
    
    $current_pass=$_SESSION['auth']['lPass'];
    
    $name_error = '';  
    $email_error = ''; 
    $mobile_error='';


    if(isset($_POST["update"]))  
    {  
        if(!preg_match("/^[a-zA-Z ]*$/", $_POST["name"]))  
        {  
            $name_error = "<p>Only Letters and whitespace allowed !</p>";  
        }  
         
        if(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL))  
        {  
            $email_error = "<p>Invalid Link formate !</p>";  
        }
        
        if(!preg_match("/^[6-9{1}0-9{9}]*$/", $_POST["mobile"]))  
        {  
            $mobile_error = "<p>Invalid mobile number formate !</p>";  
        } 
          
        
        if($name_error == "" && $email_error == "" && $mobile_error=="")  
        {  
            $name=mysqli_real_escape_string($conn,$_POST['name']);
            
            $email=mysqli_real_escape_string($conn,$_POST['email']);

            $mobile=mysqli_real_escape_string($conn,$_POST['mobile']);

            $pass=mysqli_real_escape_string($conn,$_POST['pass']);

            // $newpass=mysqli_real_escape_string($conn,$_POST['newpass']);

            // $confpass=mysqli_real_escape_string($conn,$_POST['confpass']);
            if($pass==$current_pass)
            {
                $sql = "UPDATE adminlogin SET lUser='".ucfirst($name)."',lEmail='".$email."',lMobile='".$mobile."', updatedOn=now() WHERE lId=1";
                
                if ($conn->query($sql) === TRUE) 
                {
                    $_SESSION['type'] = "success";
                    $_SESSION['msg'] = "<strong>Done! </strong> Account edited successfully.";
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
                $_SESSION['msg'] = "<strong>Wrong ! </strong>Password is not correct.";
            }
        }       
    }
    if(isset($_POST["change"]))  
    {  
        $opass=mysqli_real_escape_string($conn,$_POST['opass']);

        $npass=mysqli_real_escape_string($conn,$_POST['npass']);

        $cpass=mysqli_real_escape_string($conn,$_POST['cpass']);

        if($npass==$cpass)
        {
            if($opass==$current_pass)
            {
                $sql = "UPDATE adminlogin SET lPass='".$npass."' WHERE lId=1";
                
                if ($conn->query($sql) === TRUE) 
                {
                    $_SESSION['type'] = "success";
                    $_SESSION['msg'] = "<strong>Done! </strong> Password changed successfully.";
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
                $_SESSION['msg'] = "<strong>Wrong ! </strong>Password is not correct.";
            }
        }
        else 
        {
            $_SESSION['type'] = "danger";
            $_SESSION['msg'] = "<strong>Wrong ! </strong>New password & confirm password not matched.";
        }     
    }    
 ?>


<!DOCTYPE html>
<html>

<head>
    <title>Admin | <?php echo ucfirst($Page); ?></title>
    <?php include('include/head.php');?>
    <style>
        .p input{
            margin-bottom:5px;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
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
                            <h1 class="m-0 text-dark"><?php echo ucfirst($Page); ?></h1>
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                                <li class="breadcrumb-item active"><?php echo ucfirst($Page); ?></li>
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
                <?php if (isset($_SESSION['msg'])) { ?>
                <div class="alert alert-<?php echo $_SESSION['type']; ?> text-center" role="alert">
                    <?php echo $_SESSION['msg'];
                            unset($_SESSION['msg']);
                        ?>
                </div>
                <?php } ?>
                <div class="row">
                    <!-- left column -->
                    <div class="col-md-12">
                        <!-- general form elements -->
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><?php echo ucfirst($Page); ?></h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="card-body">
                                    <?php
                                        $sql = "SELECT * FROM adminlogin WHERE lId=1";
                                        $result = $conn->query($sql);
                                        $arr_data = [];
                                        if ($result->num_rows > 0) 
                                        {
                                        $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                                        }
                                    ?>
                                    <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
                                    <div class="form-group">
                                        <label>Edit Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name" value="<?php echo $data['lUser'] ?>" maxlength="25" minlength="2" required>
                                        <span class="text-danger"><?php echo $name_error; ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label>Edit Email<span class="text-danger">*</span></label>
                                        <input type="email" value="<?php echo $data['lEmail'] ?>" class="form-control" name="email" maxlength="30" minlength="8" required>
                                        <span class="text-danger"><?php echo $email_error; ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label>Edit Mobile<span class="text-danger">*</span></label>
                                        <input type="text" value="<?php echo $data['lMobile'] ?>" class="form-control" name="mobile" maxlength="10" minlength="10" required>
                                        <span class="text-danger"><?php echo $mobile_error; ?></span>
                                    </div>
                                    <?php }} ?>
                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <button type="button" data-toggle="modal" data-target="#myModal" name="update1" class="btn btn-primary">Update</button>
                                    <!-- The Modal -->
                                    <div class="modal fade" id="myModal">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                    
                                                <!-- Modal Header -->
                                                <div class="modal-header">
                                                    <h4 class="modal-title text-center">Enter Your Current Password </h4>
                                                </div>
                                    
                                                <!-- Modal body -->
                                                <div class="modal-body">
                                                    <input type="password" maxlength="8" minlength="4"  class="form-control" placeholder="Enter Password" name="pass" autofocus required>
                                                </div>
                                    
                                                <!-- Modal footer -->
                                                <div class="modal-footer">
                                                    <button type="submit" name="update" class="btn btn-success">Update</button>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                </div>
                                    
                                            </div>
                                        </div>
                                    </div>
                                    <button type="reset" name="reset" class="btn btn-danger">Clear</button>
                                </form>
                                <form method="post" action="" enctype="multipart/form-data">
                                    <button type="button" data-toggle="modal" data-target="#myModal1" name="change1" class="btn btn-warning float-right">Change Password</button>
                                    <div class="modal fade" id="myModal1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                    
                                                <!-- Modal Header -->
                                                <div class="modal-header">
                                                    <h4 class="modal-title text-center">Change Password</h4>
                                                </div>
                                    
                                                <!-- Modal body -->
                                                <div class="modal-body p">
                                                    <input type="text" maxlength="8" minlength="4"  class="form-control" placeholder="Enter Password" name="npass" autofocus required> 
                                                    <input type="password" maxlength="8" minlength="4"  class="form-control" placeholder="confirm Password" name="cpass" autofocus required>
                                                    <input type="password" maxlength="8" minlength="4"  class="form-control" placeholder="Current Password" name="opass" autofocus required>
                                                </div>
                                    
                                                <!-- Modal footer -->
                                                <div class="modal-footer">
                                                    <button type="submit" name="change" class="btn btn-success">Change</button>
                                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                </div>
                                    
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <?php include('include/footer.php');?>
    </div>
    <!-- ./wrapper -->
    <?php include('include/script.php');?>

    <?php include('include/dTable.php');?>
    <script type="text/javascript">
        $(document).ready(function () {
            $('.alert').delay(5000).fadeOut();
        });
    </script>
</body>

</html>