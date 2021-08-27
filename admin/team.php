<?php
   require_once("../db.php");
   $thisPage="team";
   
   if(!isset($_SESSION['auth']['lId']))
    {
      echo '<script type="text/javascript">
                    window.location="login.php";
            </script>';
            exit;
    }
   
   
   $img_error='';
   
   $post_error='';
   
   $name_error='';

   if(isset($_POST["submit"]))  
   {          
        include('include/img_valid.php');
        
        if(preg_match("/^[0-9]*$/", $_POST['name']))
        {
            $name_error="Invalid name formate.";
        }
        if(empty($_FILES['fileToUpload']['size']))
        {
            $img_error="Please select any Image to upload !";
        }
         
        if($img_error == ""&& $post_error == "" && $name_error=="")  
        {  
            $post=mysqli_real_escape_string($conn,$_POST['post']);
             
            $name=mysqli_real_escape_string($conn,$_POST['name']);

            $sql = "INSERT INTO team (tImg,tPost,tName,uploadedOn) VALUES ('".$target_file."','".$post."','".$name."',now())";
                
            if ($conn->query($sql) === TRUE) 
            {
                
                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
                {
                    $_SESSION['type'] = "success";
                    $_SESSION['msg'] = "<strong>Done! </strong> Team Member added successfully.";
                }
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
    <title>Admin | <?php echo ucfirst($thisPage); ?> </title>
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

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="name" maxlength="30" minlength="2" required="">
                                                <span class="text-danger"><?php echo $name_error; ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Designation </label>
                                                <input type="text" class="form-control" name="post" maxlength="30" minlength="2">
                                                <span class="text-danger"><?php echo $post_error; ?></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Profile Image <span class="text-danger">*</span></label>
                                                <div class="custom-file">
                                                    <input type="file" class="custom-file-input" name="fileToUpload"
                                                        id="customFile" required="">
                                                    <label class="custom-file-label" for="customFile">Choose
                                                        file</label>
                                                </div>
                                                <span class="text-danger"><?php echo $img_error; ?></span>
                                            </div>
                                        </div>

                                    </div>
                                    <!-- /.card-body -->
                                    <div class="card-footer">
                                        <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                        <button type="reset" name="reset" class="btn btn-danger">Clear</button>
                                    </div>

                            </form>
                        </div>
                    </div>
                </div>

            </section>
            <section class="content">
                <div class="row">
                    <div class="col-12">
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title"><?php echo ucfirst($thisPage); ?> List</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <table id="example1" class="table table-bordered ">
                                    <thead>
                                        <tr>
                                            <th style="width: 5%">S.N.</th>
                                            <th>Person</th>
                                            <th>Uploded On</th>
                                            <th>Edit</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sr=1;
                                            $sql = "SELECT * FROM team ORDER BY tId DESC";
                                            $result = $conn->query($sql);
                                            $arr_data = [];
                                            if ($result->num_rows > 0) 
                                            {
                                                $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                                            }
                                        ?>
                                        <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
                                        <tr>
                                            <td><?php echo $sr; ?></td>
                                            <td class="text-center"><img src="<?php echo $data['tImg']; ?>"
                                                    style="height:150px;width:auto;border:solid 1px">
                                                <h6 class="text-info mt-2"><b>Name : </b>
                                                    <?php echo $data['tName']; ?></h6>
                                                <p class="text-info mt-2"><b>Designation : </b>
                                                    <?php echo $data['tPost']; ?></p>
                                            </td>

                                            <td>
                                                <?php
                                                  $phpdate = strtotime($data['uploadedOn']);
                                                  $mysqldate = date( 'jS F Y', $phpdate );

                                                  echo $mysqldate;
                                                ?>
                                                
                                            </td>
                                            <td>
                                                <button class="btn btn-info btn-sm" type="button">
                                                    <a href="editteam.php?edit=<?php echo $data['tId']; ?> & file=<?php echo $data['tImg']; ?> "
                                                        onclick="return confirm('Do you want to Edit this Record?');">
                                                        <i class="fa fa-edit text-light" aria-hidden="true"></i>
                                                    </a>
                                                </button>
                                            </td>
                                            <td style="text-align:center">
                                                <button class="delete btn btn-danger"
                                                    id="del_<?php echo $data['tId']; ?>"
                                                    data-id="<?php echo $data['tId']; ?>">
                                                    <i class="fa fa-trash" aria-hidden="true"></i></button>
                                            </td>
                                            <?php $sr++ ?>
                                        </tr>
                                        <?php }} ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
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
            $('#compose-textarea').summernote();

            bsCustomFileInput.init();

            $('.alert').delay(5000).fadeOut();

            $('.delete').click(function () {
                var el = this;

                // Delete id
                var deleteid = $(this).data('id');

                // Confirm box
                bootbox.confirm("Do you really want to delete record ?", function (result) {

                    if (result) {
                        // AJAX Request
                        $.ajax({
                            url: 'deleteteam.php',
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
                                } else {
                                    bootbox.alert('Record not deleted.');
                                }

                            }
                        });
                    }

                });

            });

        });
    </script>
</body>

</html>