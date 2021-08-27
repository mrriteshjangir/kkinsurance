<?php
    require_once("../db.php");
    $thisPage="general insurance";
   
 
    $Page="Edit general insurance";

    if(!isset($_REQUEST['edit']))
    {
      echo '<script type="text/javascript">
                    window.location="generalinsurance.php";
            </script>';
            exit;
    }
   
    
    $q=$_REQUEST['edit'];
    
    $main_error = '';  
    $sub_error = '';
     
    if(isset($_POST["update"]))  
    {           
        if($main_error == "" && $sub_error == "")  
        {  
            $main=mysqli_real_escape_string($conn,$_POST['main']);
         
            if(empty($_POST["sub"]))
            {
                $sql = "UPDATE generalinsurance SET gMain='".$main."', gSub='NON', editedOn=now() WHERE gId='".$q."'";
         
                if ($conn->query($sql) === TRUE) 
                {
                    $_SESSION['type'] = "success";
                    $_SESSION['msg'] = "<strong>Done! </strong>Insurance Plan updated successfully.";
                } 
                else 
                {
                    $_SESSION['type'] = "danger";
                    $_SESSION['msg'] = "<strong>Error:  ! </strong>.$sql. <br> .$conn->error.";
                }
            }
            else
            {
                $sub = implode(',',$_POST['sub']);

                $sql = "UPDATE generalinsurance SET gMain='".$main."', gSub='".$sub."', uploadedOn=now() WHERE gId='".$q."'";
         
                if ($conn->query($sql) === TRUE) 
                {
                    $_SESSION['type'] = "success";
                    $_SESSION['msg'] = "<strong>Done! </strong>Insurance Plan updated successfully.";
                } 
                else 
                {
                    $_SESSION['type'] = "danger";
                    $_SESSION['msg'] = "<strong>Error:  ! </strong>.$sql. <br> .$conn->error.";
                }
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
                     <?php
                        $s=1;
                        $sql = "SELECT * FROM generalinsurance WHERE gId='".$q."'";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) 
                        {
                            // output data of each row
                            while($row = $result->fetch_assoc()) 
                            {
                                $pizza  =$row['gSub'];
                                $pieces = explode(",", $pizza);
                        ?>
                            <form role="form" method="post" action="" enctype="multipart/form-data">
                            <div class="card-body">
                                <div class="field_wrapper">
                                    <div class="form-group">
                                        <label>Edit Main Plan Name <span class="text-danger">*</span></label>
                                        <input type="text" placeholder="Enter Main Plan Name" value="<?php echo $row['gMain'] ?>" class="form-control" name="main" required>
                                        
                                        <a href="javascript:void(0);" class="add_button" title="Add field">

                                        <button style="margin-top:5px" type="button" class="btn btn-success mb-2">Add</button>
                                        </a>
                                        <?php
                                            if($pieces[0]=="NON")
                                            {
                                                echo'';
                                            }
                                            else
                                            {
                                                foreach($pieces as $i =>$key) 
                                                {
                                                    echo'
                                                        <div class="form-group ml-5"> 
                                                            <label>Edit Sub-Plan Name <span class="text-danger">'.$s.'</span></label>
                                                            <input type="text" class="form-control" value="'.$key .'" name="sub[]" value="" required>
                                                            
                                                            <a href="javascript:void(0);" class="remove_button">
                                                                <button style="margin-top:5px" type="button" class="btn btn-danger">Remove</button>
                                                            </a>
                                                        </div>
                                                        ';
                                                    $s++;
                                                }
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <!-- /.card-body -->
                            <div class="card-footer">
                                <button type="submit" name="update" class="btn btn-primary">Submit</button>
                                <button type="reset" name="reset" class="btn btn-danger">Clear</button>
                            </div>
                        </form>
                        <?php
                            }
                        }   
                    ?>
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
      
      $(document).ready(function () 
      {
         var x = 0;
         var maxField = 10; //Input fields increment limitation
         var addButton = $('.add_button'); //Add button selector
         var wrapper = $('.field_wrapper'); //Input field wrapper
         //Initial field counter is 1

         //Once add button is clicked
         $(addButton).click(function () 
         {
            //Check maximum number of input fields
            if (x < maxField) 
            {
               x++; //Increment field counter
               $(wrapper).append(
                  '<div class="form-group ml-5"> <label>Sub-Plan Name <span class="text-danger">' + x +
                  '</span></label><input type="text" placeholder="Enter Sub-Plan Name" class="form-control" name="sub[]" required><span class="text-danger"><?php echo $sub_error; ?></span><a href="javascript:void(0);" class="remove_button"><button style="margin-top:5px" type="button" class="btn btn-danger">Remove</button></a></div>'
               ); //Add field html
            }
            else 
            {
               bootbox.alert("Limit Exceed !")
            }
         });


         //Once remove button is clicked
         $(wrapper).on('click', '.remove_button', function (e) 
         {
            e.preventDefault();
            $(this).parent('div').remove(); //Remove field html
            x--; //Decrement field counter
         });


         $('.alert').delay(5000).fadeOut();

         bsCustomFileInput.init();
         // Delete 
         
      });
   </script>
</body>

</html>