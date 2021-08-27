<?php
 require_once("../db.php");
 $thisPage="social link";
 
 if(!isset($_SESSION['auth']['lId']))
    {
      echo '<script type="text/javascript">
                    window.location="login.php";
            </script>';
            exit;
    }
 
 $title_error = '';  
 $link_error = '';  
 if(isset($_POST["submit"]))  
 {  
      if(empty($_POST["title"]))  
      {  
           $title_error = "<p>Please Enter Title !</p>";  
      }  
      else  
      {  
           if(!preg_match("/^[a-zA-Z ]*$/", $_POST["title"]))  
           {  
                $title_error = "<p>Only Letters and whitespace allowed !</p>";  
           }  
      }  
      if(empty($_POST["link"]))  
      {  
           $link_error = "<p>Please Enter Link !</p>";  
      }  
      else  
      {  
           if(!filter_var($_POST["link"], FILTER_VALIDATE_URL))  
           {  
                $link_error = "<p>Invalid Link formate !</p>";  
           }  
      }  
       
      if($title_error == "" && $link_error == "")  
      {  
        $title=mysqli_real_escape_string($conn,$_POST['title']);
        
        $link=mysqli_real_escape_string($conn,$_POST['link']);
        
        $sql = "INSERT INTO sociallink (sTitle, sLink, uploadedOn)VALUES ('".strtolower($title)."','".strtolower($link)."',now())";
        
        if ($conn->query($sql) === TRUE) 
        {
            $_SESSION['type'] = "success";
            $_SESSION['msg'] = "<strong>Done! </strong> Link added successfully.";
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
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="exampleInputEmail1">Link Title <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Enter Link Title"
                                            name="title" maxlength="100">
                                        <span class="text-danger"><?php echo $title_error; ?></span>
                                    </div>
                                    <div class="form-group">
                                        <label for="exampleInputPassword1">Link Address <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Enter Link Address"
                                            name="link" maxlength="100">
                                        <span class="text-danger"><?php echo $link_error; ?></span>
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
                                            <th>Link Title</th>
                                            <th>Link Address</th>
                                            <th>Edit</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sr=1;
                                            $sql = "SELECT * FROM sociallink ORDER BY sId DESC";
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
                                            <td><?php echo ucfirst($data['sTitle']); ?> <i
                                                    class="fab fa-<?php echo $data['sTitle']; ?>"></i>
                                            </td>
                                            <td><a href="<?php echo $data['sLink']; ?>"
                                                    target="_blank"><?php echo $data['sLink']; ?></a>
                                            </td>
                                            <td>
                                                <button class="btn btn-info btn-sm" type="button">
                                                    <a href="editsocial.php?edit=<?php echo $data['sId']; ?>"
                                                        onclick="return confirm('Do you want to Edit this Record?');">
                                                        <i class="fa fa-edit text-light" aria-hidden="true"></i>
                                                    </a>
                                                </button>
                                            </td>
                                            <td>
                                                <button class="delete btn btn-danger"
                                                    id="del_<?php echo $data['sId']; ?>"
                                                    data-id="<?php echo $data['sId']; ?>">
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
            $('.alert').delay(5000).fadeOut();

            bsCustomFileInput.init();

            // Delete 
            $('.delete').click(function () {
                var el = this;

                // Delete id
                var deleteid = $(this).data('id');

                // Confirm box
                bootbox.confirm("Do you really want to delete record?", function (result) {

                    if (result) {
                        // AJAX Request
                        $.ajax({
                            url: 'deletesocialLink.php',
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