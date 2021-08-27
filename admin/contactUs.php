<?php
   require_once("../db.php");
   $thisPage="contact us";
   
   if(!isset($_SESSION['auth']['lId']))
    {
      echo '<script type="text/javascript">
                    window.location="login.php";
            </script>';
            exit;
    }
   
   $map_error = '';
   $name_error='';
   $mobile_error='';
   $email_error='';
   $address_error = ''; 
   
   if(isset($_POST["submit"]))  
   {  
        if(empty($_POST["map"]))  
        {  
             $map_error = "<p> Please Enter Map Address !</p>";  
        }  
                
        if(empty($_POST["name"]))  
        {  
             $name_error = "<p>Please Enter Name !</p>";  
        }  
        else  
        {  
             if(!preg_match("/^[a-zA-Z. ]*$/", $_POST["name"]))  
             {  
                  $name_error = "<p> Only Letters and whitespace allowed !</p>";  
             }  
        }
        if(empty($_POST["mobile"]))  
        {  
            $mobile_error = "<p>Please Enter Mobile Number!</p>";  
        }  
        else  
        {  
            if(!preg_match('/^[6-9]{1}[0-9]{9}+$/',$_POST["mobile"]))  
            {  
                    $mobile_error = "<p>Invalid Mobile Number formate !</p>";  
            }  
        } 
        if(empty($_POST["email"]))  
        {  
            $email_error = "<p>Please Enter Email !</p>";  
        }  
        else  
        {  
            if(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL))  
            {  
                    $email_error = "<p>Invalid Email formate !</p>";  
            }  
        }   
        
        if(empty($_POST["address"]))  
        {  
            $address_error = "<p>Please Enter Address !</p>";  
        }  
        
         
        if($map_error == "" && $name_error == "" && $email_error == "" && $mobile_error == "" && $address_error == "")  
        {  
            $map=mysqli_real_escape_string($conn,$_POST['map']);
            $name=mysqli_real_escape_string($conn,$_POST['name']);
            $email=mysqli_real_escape_string($conn,$_POST['email']);
            $mobile=mysqli_real_escape_string($conn,$_POST['mobile']);
            $address=mysqli_real_escape_string($conn,$_POST['address']);
            
            $sql = "UPDATE contactus SET cMap='".$map."', cName='".strtoupper($name)."', cMobile='".$mobile."', cEmail='".$email."', cAddress='".$address."', editedOn=now()";
          
            if ($conn->query($sql) === TRUE) 
            {
                $_SESSION['type'] = "success";
                $_SESSION['msg'] = "<strong>Done! </strong> Contact details updated successfully.";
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
                        <li class="breadcrumb-item"><a href="index.php">Dashborad</a></li>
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
                              $sql = "SELECT * FROM contactus WHERE cId=1";
                              $result = $conn->query($sql);
                              $arr_data = [];
                              if ($result->num_rows > 0) 
                              {
                                  $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                              }
                              ?>
                        <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
                        <div class="card-body">
                           <div class="row">
                              <div class="col-md-12">
                                 <div class="form-group">
                                    <label>Map Address</label>
                                    <div class="form-group">
                                       <textarea class="form-control" rows="3" name="map"
                                          placeholder="Enter Map Address"><?php echo $data['cMap']; ?>
                                          </textarea>
                                       <span class="text-danger"><?php echo $map_error; ?></span>
                                    </div>
                                 </div>
                              </div>

                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label for="exampleInputEmail1">Name<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" value="<?php echo $data['cName']; ?>"
                                       name="name" maxlength="100">
                                    <span class="text-danger"><?php echo $name_error; ?></span>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label>Mobile <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" value="<?php echo $data['cMobile']; ?>"
                                       name="mobile" maxlength="10">
                                    <span class="text-danger"><?php echo $mobile_error; ?></span>
                                 </div>
                              </div>
                              <div class="col-md-4">
                                 <div class="form-group">
                                    <label>Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" value="<?php echo $data['cEmail']; ?>"
                                       name="email" maxlength="100">
                                    <span class="text-danger"><?php echo $email_error; ?></span>
                                 </div>
                              </div>
                              <div class="col-md-12">
                                 <div class="form-group">
                                    <label>Address <span class="text-danger">*</span></label>
                                    <div class="form-group">
                                       <textarea id="compose-textarea" class="form-control" style="height: 400px"
                                          name="address" placeholder="Enter Address..."><?php echo $data['cAddress']; ?>
                                          
                                          </textarea>
                                       <span class="text-danger"><?php echo $address_error; ?></span>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <!-- /.card-body -->
                           <div class="card-footer">
                              <button type="submit" name="submit" class="btn btn-primary">Submit</button>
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
   <?php include('include/dTable.php');?>
   <script type="text/javascript">
      $(document).ready(function () {

         bsCustomFileInput.init();

         $('.alert').delay(5000).fadeOut();

         $('#compose-textarea').summernote();
      });
   </script>
</body>

</html>