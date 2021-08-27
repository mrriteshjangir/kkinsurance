<?php
    require_once("../db.php");
    $thisPage="records";
 
    if(!isset($_SESSION['auth']['lId']))
    {
        echo '<script type="text/javascript">
            window.location="login.php";
        </script>';
        exit;
    }
 
    $client_error = '';  
    $year_error = ''; 

    if(isset($_POST["update"]))  
    {  
        if(!preg_match("/^[1-9{1}0-9{9}]*$/", $_POST["client"]))  
        {  
            $client_error = "<p>This is not a number!</p>";  
        }  
        if(!preg_match("/^[1-9{1}0-9{4}]*$/", $_POST["year"]))  
        {  
            $year_error = "<p>This is not a number !</p>";  
        }   
           
        if($client_error == "" && $year_error == "")  
        {  
            $client=mysqli_real_escape_string($conn,$_POST['client']);

            $year=mysqli_real_escape_string($conn,$_POST['year']);

            $sql = "UPDATE stats SET sClient='".$client."', sYear='".$year."', editedOn=now()";

            if ($conn->query($sql) === TRUE) 
            {
                $_SESSION['type'] = "success";
                $_SESSION['msg'] = "<strong>Done! </strong> Record updated successfully.";
            } 
            else 
            {
                $_SESSION['type'] = "danger";
                $_SESSION['msg'] = "<strong>Error:  ! </strong>.$sql. <br> .$conn->error.";
            }
        }       
    }  
?>


<!DOCTYPE html>
<html>

<head>
    <title>Admin | <?php echo ucfirst($thisPage); ?></title>
    <?php include('include/head.php');?>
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
                            <h1 class="m-0 text-dark"><?php echo ucfirst($thisPage); ?></h1>
                        </div>
                        <!-- /.col -->
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                                <li class="breadcrumb-item active"><?php echo ucfirst($thisPage); ?></li>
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
                                <h3 class="card-title">Add <?php echo ucfirst($thisPage); ?></h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form role="form" method="post" action="" enctype="multipart/form-data">
                                <?php
                                    $sql = "SELECT * FROM stats";
                                    $result = $conn->query($sql);
                                    $arr_data = [];
                                    if ($result->num_rows > 0) 
                                    {
                                        $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                                    }
                                ?>
                                <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Happy Clients<span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Happy Clients Number" value="<?php echo $data['sClient']; ?>" name="client" maxlength="10">
                                        <span class="text-danger"><?php echo $client_error; ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword1">Total Experience<span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Enter Experience Years" value="<?php echo $data['sYear']; ?>" name="year" maxlength="5">
                                        <span class="text-danger"><?php echo $year_error; ?></span>
                                    </div>
                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                                    <button type="reset" name="reset" class="btn btn-danger">Clear</button>
                                </div>
                            <?php }} ?>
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

    <script type="text/javascript">
        $(document).ready(function () {
            $('.alert').delay(5000).fadeOut();
        });
    </script>
</body>

</html>