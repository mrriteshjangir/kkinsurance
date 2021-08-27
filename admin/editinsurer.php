<?php
   require_once("../db.php");

   $thisPage="insurer";

   $Page="Edit Insurer";

   if(!isset($_REQUEST['edit']))
    {
      echo '<script type="text/javascript">
                    window.location="clients.php";
            </script>';
            exit;
    }
   
    $q=$_REQUEST['edit'];
   
    
    if(isset($_POST["update"]))  
    {  
        $service=$_POST['service'];

        $plan=mysqli_real_escape_string($conn,$_POST['plan']);

        $company=mysqli_real_escape_string($conn,$_POST['company']);

        $detail=mysqli_real_escape_string($conn,$_POST['detail']);

        $sql = "UPDATE clients SET cService='".$service."',cPlan='".$plan."',cCompany='".$company."',cDetail='".$detail."',editedOn=now() WHERE cId='".$q."'";
                
        if ($conn->query($sql) === TRUE) 
        {
            $_SESSION['type'] = "success";
            $_SESSION['msg'] = "<strong>Done! </strong> Insurer Updated successfully.";
        }
        else 
        {
            $_SESSION['type'] = "danger";
            $_SESSION['msg'] = "<strong>Error:  ! </strong>.$sql. <br> .$conn->error.";
        }  
    }
   ?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin | <?php echo ucfirst($Page); ?> </title>
    <?php include('include/head.php');?>
    <script type="text/javascript">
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
          xmlhttp.open("GET","include/get_plan.php?q="+str,true);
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
                                    $sql = "SELECT * FROM clients WHERE cId='".$q."'";
                                    $result = $conn->query($sql);
                                    $arr_data = [];
                                    if ($result->num_rows > 0) 
                                    {
                                    $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                                    }
                                ?>
                                <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Select Service Name <span
                                          class="text-danger">*</span></label>
                                                <select class="form-control" id="service" name="service" onchange="showUser(this.value)" required="">
                                                    <option value="Life Insurance" <?php echo ($data['cService']=='Life Insurance')? "selected":"";?>>Life Insurance</option>
                                                    <option value="Health Insurance" <?php echo ($data['cService']=='Health Insurance')? "selected":"";?>>Health Insurance</option>
                                                    <option value="General Insurance" <?php echo ($data['cService']=='General Insurance')? "selected":"";?>>General Insurance</option> 
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Select Plan Type <span
                                          class="text-danger">*</span></label>
                                                <select class="form-control" id="txtHint" name="plan" required=""> 
                                                    <option value="<?php echo $data['cPlan']; ?>" selected><?php echo $data['cPlan']; ?></option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Insurer <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="company" value="<?php echo $data['cCompany']; ?>" maxlength="100">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Details <span class="text-danger">*</span></label>
                                                <div class="form-group">
                                                    <textarea id="compose-textarea" style="height: 300px" class="form-control" name="detail" plceholder="Enter ..."><?php echo $data['cDetail']; ?>
                                                    </textarea> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php }
                                }
                                ?>
                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <button  id="btn" type="submit" name="update" class="btn btn-primary">Submit</button>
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

    <script type="text/javascript">
        $(document).ready(function () {

            bsCustomFileInput.init();

            $('#compose-textarea').summernote();

            $('.alert').delay(5000).fadeOut();
            
        });
    </script>
</body>

</html>