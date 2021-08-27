<?php
    require_once("../db.php");
    $thisPage="social link";
 
    $Page="Edit social link";

    if(!isset($_REQUEST['edit']))
    {
      echo '<script type="text/javascript">
                    window.location="socialLink.php";
            </script>';
            exit;
    }
   
    
    $q=$_REQUEST['edit'];
 
    $title_error = '';  
    $link_error = '';  

    if(isset($_POST["update"]))  
    {  
        if(!preg_match("/^[a-zA-Z ]*$/", $_POST["title"]))  
        {  
            $title_error = "<p>Only Letters and whitespace allowed !</p>";  
        }  
         
        if(!filter_var($_POST["link"], FILTER_VALIDATE_URL))  
        {  
            $link_error = "<p>Invalid Link formate !</p>";  
        }  
        
        if($title_error == "" && $link_error == "")  
        {  
            $title=mysqli_real_escape_string($conn,$_POST['title']);
            
            $link=mysqli_real_escape_string($conn,$_POST['link']);
            
            $sql = "UPDATE sociallink SET sTitle='".strtolower($title)."', sLink='".strtolower($link)."', editedOn=now() WHERE sId='".$q."'";
            
            if ($conn->query($sql) === TRUE) 
            {
                $_SESSION['type'] = "success";
                $_SESSION['msg'] = "<strong>Done! </strong> Link edited successfully.";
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
    <title>Admin | <?php echo ucfirst($Page); ?></title>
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
                                <h3 class="card-title">Add <?php echo ucfirst($Page); ?></h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form role="form" method="post" action="" enctype="multipart/form-data">
                                <div class="card-body">
                                    <?php
                                        $sql = "SELECT * FROM sociallink WHERE sId='".$q."'";
                                        $result = $conn->query($sql);
                                        $arr_data = [];
                                        if ($result->num_rows > 0) 
                                        {
                                        $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                                        }
                                    ?>
                                    <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Link Title <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Enter Link Title"
                                            name="title" value="<?php echo $data['sTitle'] ?>" maxlength="100" required>
                                        <span class="text-danger"><?php echo $title_error; ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword1">Link Address <span
                                                class="text-danger">*</span></label>
                                        <input type="text" value="<?php echo $data['sLink'] ?>" class="form-control" placeholder="Enter Link Address"
                                            name="link" maxlength="100" required>
                                        <span class="text-danger"><?php echo $link_error; ?></span>
                                    </div>
                                    <?php }} ?>
                                </div>
                                <!-- /.card-body -->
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