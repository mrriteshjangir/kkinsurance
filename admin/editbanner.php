<?php
   require_once("../db.php");
   $thisPage="banner";
   $Page="Edit Banner";

   if(!isset($_REQUEST['edit']))
    {
      echo '<script type="text/javascript">
                    window.location="banner.php";
            </script>';
            exit;
    }
   
    $file=$_REQUEST['file'];
    $q=$_REQUEST['edit'];
   
    $img_error='';
    $title_error='';
    $note_error='';


    if(isset($_POST["update"]))  
    {  
        if(!preg_match("/^[a-zA-Z,. % # @ &() ]*$/", $_POST["title"]))  
        {  
            $title_error = "<p>Only Letters and whitespace allowed !</p>";  
        }
        if(!preg_match("/^[a-zA-Z,. % # @ &() ]*$/", $_POST["note"]))  
        {  
            $note_error = "<p>Only Letters and whitespace allowed !</p>";  
        }  
               
        if($title_error == "" && $note_error=="")  
        {  
            $title=mysqli_real_escape_string($conn,$_POST['title']);
            $note=mysqli_real_escape_string($conn,$_POST['note']);
            
            if(empty($_FILES['fileToUpload']['size']))
            {
                $sql = "UPDATE banner SET bTitle='".$title."',bNote='".$note."', editedOn=now() WHERE bId='".$q."'";
        
                if ($conn->query($sql) === TRUE) 
                {
                    $_SESSION['type'] = "success";
                    $_SESSION['msg'] = "<strong>Done! </strong> Banner edited successfully.";
                } 
                else 
                {
                    $_SESSION['type'] = "danger";
                    $_SESSION['msg'] = "<strong>Error:  ! </strong>.$sql. <br> .$conn->error.";
                }
            }
            else
            {
                include('include/img_valid.php');
                if($img_error=="")
                {
                    $sql = "UPDATE banner SET bTitle='".$title."',bNote='".$note."',bImg='".$target_file."', editedOn=now() WHERE bId='".$q."'";
                    if ($conn->query($sql) === TRUE) 
                    {
                    
                        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
                        {
                            unlink($file);
                            $_SESSION['type'] = "success";
                            $_SESSION['msg'] = "<strong>Done! </strong> Banner edited successfully.";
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
    <title>Admin | <?php echo ucfirst($Page); ?> </title>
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
                                <h3 class="card-title"><?php echo ucfirst($Page); ?></h3>
                            </div>
                            <!-- /.card-header -->
                            <!-- form start -->
                            <form role="form" method="post" action="" enctype="multipart/form-data">                           
                                <div class="card-body">
                                <?php
                                    $sql = "SELECT * FROM banner WHERE bId='".$q."'";
                                    $result = $conn->query($sql);
                                    $arr_data = [];
                                    if ($result->num_rows > 0) 
                                    {
                                    $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                                    }
                                ?>
                                <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
                                    <div class="row">                                 
                                        <div class="col-md-10 col-xs-8">
                                            <div class="form-group">
                                                <label for="exampleInputEmail1">Title</label>
                                                <input type="text" value="<?php echo $data['bTitle']; ?>" class="form-control"  
                                                    name="title" maxlength="100">
                                                <span class="text-danger"><?php echo $title_error; ?></span>
                                            </div>
                                            <div class="form-group">
                                                <label>Details</label>
                                                <input type="text" class="form-control" value="<?php echo $data['bNote']; ?>"
                                                        name="note" maxlength="100">
                                                <span class="text-danger"><?php echo $note_error; ?></span>
                                            </div>
                                            <div class="form-group">
                                                <label>Profile Image</label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" name="fileToUpload"
                                                        id="customFile">
                                                    <label class="custom-file-label" for="customFile">Choose
                                                    file</label>
                                                </div>
                                                <span class="text-danger"><?php echo $img_error; ?></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-2 col-xs-4">
                                            <div class="form-group">
                                                <label>Current Photo : </label>
                                                <img class="form-control"  src='<?php echo $data['bImg']; ?>' style='height:210px;'/>
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="card-footer">
                                        <button type="submit" name="update" class="btn btn-primary">Update</button>
                                        <button type="reset" name="reset" class="btn btn-danger">Clear</button>
                                    </div>
                                <?php }} ?>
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

            bsCustomFileInput.init();

            $('.alert').delay(5000).fadeOut();
            
        });
    </script>
</body>

</html>