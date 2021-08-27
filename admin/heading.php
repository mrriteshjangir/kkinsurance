<?php
    require_once("../db.php");

    $thisPage="heading";

    if(!isset($_SESSION['auth']['lId']))
    {
        echo '<script type="text/javascript">
            window.location="login.php";
        </script>';
        exit;
    }
 
    $heading_error = '';  

    if(isset($_POST["update"]))  
    {  
        if(empty($_POST["heading"]))  
        {  
            $heading_error = "<p>Heading can't be empty!</p>";  
        }  
          
        $title=$_POST['title'];

        if($heading_error == "")  
        {  
            $heading=mysqli_real_escape_string($conn,$_POST['heading']);

            $sql = "UPDATE heading SET hHeading='".$heading."', editedOn=now() WHERE hTitle='".$title."'";

            if ($conn->query($sql) === TRUE) 
            {
                $_SESSION['type'] = "success";
                $_SESSION['msg'] = "<strong>Done! </strong> Heading updated successfully.";
            } 
            else 
            {
                $_SESSION['type'] = "danger";
                $_SESSION['msg'] = "<strong>Error:  ! </strong>.$sql. <br> .$conn->error.";
            }
        }       
    }

    $dis="disabled"; 
?>


<!DOCTYPE html>
<html>

<head>
    <title>Admin | <?php echo ucfirst($thisPage); ?></title>
    <?php include('include/head.php');?>
    <script>
        function showUser(str) 
        {
          if (str=="" || str=="none")
          {
            document.getElementById("txtHint").innerHTML="";
            var element = document.getElementById("btn");
              element.classList.add("disabled");
            return;
          }
          var xmlhttp=new XMLHttpRequest();
          xmlhttp.onreadystatechange=function() 
          {
            if (this.readyState==4 && this.status==200) 
            {
              document.getElementById("txtHint").innerHTML=this.responseText;
              var element = document.getElementById("btn");
              element.classList.remove("disabled");
            }
          }
          xmlhttp.open("GET","include/get_heading.php?q="+str,true);
          xmlhttp.send();
        }
    </script>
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
                                        <label>Select Heading Type</label>
                                        <select class="form-control" id="title" name="title" onchange="showUser(this.value)">
                                            <option value="none">-: Select :-</option>
                                            <option value="home">Home</option>
                                            <option value="about">About Us</option>
                                            <option value="services">Services</option>
                                            <option value="team">Team</option>
                                            <option value="stats">Stats (Records)</option>
                                            <option value="gallery">Gallery</option>
                                            <option value="testimonial">Testimonial</option>
                                            <option value="contactus">Contact Us</option>
                                            <option value="news">News</option> 
                                        </select>
                                    </div>
                                    <div class="form-group" id="txtHint">

                                    </div>
                                    <span class="text-danger"><?php echo $heading_error; ?></span>

                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <button type="submit" id="btn" name="update" class="btn btn-primary <?php echo $dis; ?>">Update</button>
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
                                            <th>Page Title</th>
                                            <th>Heading</th>
                                            <th>Edited On</th>
                                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sr=1;
                                            $sql = "SELECT * FROM heading";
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
                                            <td><?php echo ucfirst($data['hTitle']); ?></td>
                                            <td><?php echo ucfirst($data['hHeading']); ?></td>
                                            <td><?php
                                                  $phpdate = strtotime($data['editedOn']);
                                                  $mysqldate = date( 'jS F Y', $phpdate );

                                                  echo $mysqldate;
                                                ?></td>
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
            <?php include('include/dTable.php');?>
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