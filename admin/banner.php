<?php
    require_once("../db.php");
    $thisPage="banner";
    if(!isset($_SESSION['auth']['lId']))
    {
      echo '<script type="text/javascript">
                    window.location="login.php";
            </script>';
            exit;
    }
    $img_error=''; 
    $title_error='';
    $note_error='';
    if(isset($_POST["submit"]))  
    {    

        if(!preg_match("/^[a-zA-Z.,*&% ]*$/", $_POST["title"]))  
        {  
            $title_error = "<p> Only Letters,.,*,&,%, and whitespace allowed !</p>";  
        }  
        

        if(!preg_match("/^[a-zA-Z.,*&% ]*$/", $_POST["note"]))  
        {  
            $note_error = "<p> Only Letters,.,*,&,%, and whitespace allowed !</p>";  
        }  
        
        include('include/img_valid.php');
        
        if($img_error=="" && $title_error=="" && $note_error=="")
        {
            $title=mysqli_real_escape_string($conn,$_POST['title']);
            $note=mysqli_real_escape_string($conn,$_POST['note']);

            $sql = "INSERT INTO banner (bTitle,bNote,bImg, uploadedOn) VALUES ('".$title."','".$note."','".$target_file."',now())";
                
            if ($conn->query($sql) === TRUE) 
            {
                
                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
                {
                    $_SESSION['type'] = "success";
                    $_SESSION['msg'] = "<strong>Done! </strong> Banner added successfully.";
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
                                                    <label>Gallery Image <span class="text-danger">*</span></label>
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" name="fileToUpload"
                                                            id="customFile" required>
                                                        <label class="custom-file-label" for="customFile">Choose
                                                            file</label>
                                                    </div>
                                                    <span class="text-danger"><?php echo $img_error; ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                <label >Title</label>
                                                <input type="text" class="form-control" name="title" maxlength="100">
                                                <span class="text-danger"><?php echo $title_error; ?></span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                <label>Note</label>
                                                <input type="text" class="form-control"
                                                      name="note" maxlength="200">
                                                <span class="text-danger"><?php echo $note_error; ?></span>
                                                </div>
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
                                <table id="example1" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>Sr. No.</th>
                                            <th>Image</th>
                                            <th>Title</th>
                                            <th>Note</th>
                                            <th>Edit<th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sr=1;
                                            $sql = "SELECT * FROM banner ORDER BY bId DESC";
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
                                            <td><img src="<?php echo $data['bImg']; ?>" style="height:200px;max-width:300px"></td>
                                            <td><p><?php echo $data['bTitle']; ?></p></td>
                                            <td><p><?php echo $data['bNote']; ?></p></td>
                                            <td>
                                                <button class="btn btn-info btn-sm" type="button" >
                                                    <a href="editbanner.php?edit=<?php echo $data['bId']; ?> & file=<?php echo $data['bImg']; ?> " onclick="return confirm('Do you want to Edit this Record?');">
                                                        <i class="fa fa-edit text-light" aria-hidden="true"></i>
                                                    </a>
                                                </button>
                                            </td>
                                            <td>
                                                <button class="delete btn btn-danger" id="del_<?php echo $data['bId']; ?>"
                                                    data-id="<?php echo $data['bId']; ?>">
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

            bsCustomFileInput.init();

            $('.alert').delay(5000).fadeOut();

            $('.delete').click(function () {
                var el = this;

                // Delete id
                var deleteid = $(this).data('id');

                // Confirm box
                bootbox.confirm("Do you really want to delete record?", function (result) {

                    if (result) {
                        // AJAX Request
                        $.ajax({
                            url: 'deletebanner.php',
                            type: 'POST',
                            data: { id: deleteid },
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