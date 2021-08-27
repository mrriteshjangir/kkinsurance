<?php
   require_once("../db.php");

   $thisPage="insurer";
   
   if(!isset($_SESSION['auth']['lId']))
    {
      echo '<script type="text/javascript">
                    window.location="login.php";
            </script>';
            exit;
    }

   // $img_error=''; 

   if(isset($_POST["submit"]))  
   {    
        // include('include/img_valid.php');

        // if(empty($_FILES['fileToUpload']['size']))
        // {
        //     $img_error="Please select any Logo to upload !";
        // }

        $service=$_POST['service'];

        $plan=mysqli_real_escape_string($conn,$_POST['plan']);

        $company=mysqli_real_escape_string($conn,$_POST['company']);

        $detail=mysqli_real_escape_string($conn,$_POST['detail']);

        $sql = "INSERT INTO clients (cService,cPlan,cCompany,cDetail,uploadedOn) VALUES ('".$service."','".$plan."','".$company."','".$detail."',now())";
                
        if ($conn->query($sql) === TRUE) 
        {
            $_SESSION['type'] = "success";
            $_SESSION['msg'] = "<strong>Done! </strong> Insurer added successfully.";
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
    <title>Admin | <?php echo ucfirst($thisPage); ?> </title>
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
          xmlhttp.open("GET","include/get_plan.php?q="+str,true);
          xmlhttp.send();
        }

        function showDetails(str) 
        {
          if (str=="")
          {
            document.getElementById("show").innerHTML="";
            return;
          }
          var xmlhttp=new XMLHttpRequest();
          xmlhttp.onreadystatechange=function() 
          {
            if (this.readyState==4 && this.status==200) 
            {
              document.getElementById("show").innerHTML=this.responseText;
            }
          }
          xmlhttp.open("GET","include/view-details.php?i="+str,true);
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
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Select Service Name <span
                                          class="text-danger">*</span></label>
                                                <select class="form-control" id="service" name="service" onchange="showUser(this.value)" required="">
                                                    <option value="none">-: Select :-</option>
                                                    <option value="Life Insurance">Life Insurance</option>
                                                    <option value="Health Insurance">Health Insurance</option>
                                                    <option value="General Insurance">General Insurance</option> 
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label>Select Plan Type <span
                                          class="text-danger">*</span></label>
                                                <select class="form-control" id="txtHint" name="plan" required=""> 
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Insurer Name <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control" name="company" maxlength="100">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Details <span class="text-danger">*</span></label>
                                                <div class="form-group">
                                                    <textarea id="compose-textarea" style="height: 300px" class="form-control" name="detail" plceholder="Enter ...">
                                                    </textarea> 
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- <div class="form-group">
                                        <label>Client Logo</label>
                                        <div class="custom-file">
                                            <input type="file" class="custom-file-input" name="fileToUpload"
                                                id="customFile">
                                            <label class="custom-file-label" for="customFile">Choose
                                                file</label>
                                        </div>
                                        <span class="text-danger"><?php  $img_error; ?></span>
                                    </div> -->
                                </div>
                                <!-- /.card-body -->
                                <div class="card-footer">
                                    <button  id="btn" type="submit" name="submit" class="btn btn-primary">Submit</button>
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
                                <table id="example1" class="table table-bordered table-responsive">
                                    <thead>
                                        <tr>
                                            <th style="width: 5%">S.N.</th>
                                            <th>Insurer</th>
                                            <th>Details</th>
                                            <th>Uploded On</th>
                                            <th>Edit</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sr=1;
                                            $sql = "SELECT * FROM clients ORDER BY cId DESC";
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
                                            <td><?php echo $data['cCompany']; ?>
                                            </td>
                                            <td>
                                                <input class="btn btn-info btn-sm"  type="button" onclick="showDetails(<?php echo $data['cId']; ?>)" data-toggle="modal" data-target="#myModal" value="View">
                                                                        <!-- The Modal -->
                                                <div class='modal fade' id='myModal'>
                                                    <div class='modal-dialog modal-lg'>
                                                        <div class='modal-content'>
                                                            <div class='modal-body' id='show'>
                                                                
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <?php
                                                  $phpdate = strtotime($data['uploadedOn']);
                                                  $mysqldate = date( 'jS F Y', $phpdate );

                                                  echo $mysqldate;
                                                ?>
                                            </td>
                                            <td>
                                                <button class="btn btn-info btn-sm" type="button" >
                                                    <a href="editinsurer.php?edit=<?php echo $data['cId']; ?>" onclick="return confirm('Do you want to Edit this Record?');">
                                                        <i class="fa fa-edit text-light" aria-hidden="true"></i>
                                                    </a>
                                                </button>
                                            </td>
                                            <td style="text-align:center">
                                                <button class="delete btn btn-danger"
                                                    id="del_<?php echo $data['cId']; ?>"
                                                    data-id="<?php echo $data['cId']; ?>">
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
        </div>
        <?php include('include/footer.php');?>
    </div>
    <!-- ./wrapper -->
    <?php include('include/script.php');?>
    <?php include('include/dTable.php');?>
    <script type="text/javascript">

        $(document).ready(function () {

            bsCustomFileInput.init();

            $('#compose-textarea').summernote();

            $('.alert').delay(5000).fadeOut();

            $('.delete').click(function () 
            {
                var el = this;
                var deleteid = $(this).data('id');
                bootbox.confirm("Do you really want to delete record?", function (result) 
                {
                    if (result) 
                    {
                        $.ajax({
                            url: 'deleteinsurer.php',
                            type: 'POST',
                            data: {
                                id: deleteid
                            },
                            success: function (response) 
                            {
                                if (response == 1) 
                                {
                                    $(el).closest('tr').css('background', 'tomato');
                                    $(el).closest('tr').fadeOut(800, function () 
                                    {
                                        $(this).remove();
                                    });
                                } 
                                else 
                                {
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