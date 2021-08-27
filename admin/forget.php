<?php
    require_once('../db.php');

    $thisPage="forget password";

    include('include/mailSender.php');   
    
    if(isset($_POST['submit']))
    {
        $email=mysqli_real_escape_string($conn,$_POST['email']);
      
        $sql = "SELECT * FROM adminlogin WHERE lId=1";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) 
        {
            while($row = $result->fetch_assoc()) 
            {
                if($email==$row['lEmail'])
                {
                    
                    $to   = $email;
                    $from = 'key@kkinsuranceservices.com';
                    $name = 'KKInsurance';
                    $subject = 'Admin Magic Key';
                    $msg = 'Your Password is <span style="color:goldenrod"> " '.$row["lPass"].' "</span>';

                    $error=smtpmailer($to,$from, $name ,$subject, $msg);
                    

                    
                    if($error==1)
                    {
                        $_SESSION['type'] = "success";
                        $_SESSION['msg'] = "<strong>Success!</strong> Password sent on your email !";
                    }
                    else 
                    {
                        $_SESSION['type'] = "danger";
                        $_SESSION['msg'] = "<strong>Error!</strong>Something went wrong.";
                    }
                }
                else
                {
                    $_SESSION['type'] = "danger";
                    $_SESSION['msg'] = "<strong>Not Found ! </strong>This Email is not valid.";  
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
        .logo {
            text-align: center;
            width: 80px;
            height: 80px;
            border-radius: 50%;
        }
    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="login-logo">
            <a href="login.php">
                <img class="profile-user-img img-fluid logo" src="../images/logo/logo.png"
                    alt="User profile picture" />
            </a>
        </div>
        <div class="card card-primary card-outline">
            <div class="card-body login-card-body">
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
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" name="submit" class="btn btn-primary btn-block">Get password</button>
                        </div>
                        <!-- /.col -->
                    </div>
                </form>
                <p class="mt-3 mb-1">
                    <a href="login.php">Login</a>
                </p>
            </div>
            <!-- /.login-card-body -->
        </div>
    </div>
    <!-- /.login-card-body -->
    <!-- /.login-box -->

    <!-- jQuery -->
    <?php include('include/script.php');?>
    <script type="text/javascript">
        $(document).ready(function () {
            $('.alert').delay(5000).fadeOut();
        });
    </script>
</body>

</html>