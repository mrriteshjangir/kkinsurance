<?php
   require_once("../db.php");
   $thisPage="home detail";

   if(!isset($_SESSION['auth']['lId']))
    {
      echo '<script type="text/javascript">
                    window.location="login.php";
            </script>';
            exit;
    }
    
   $file='';
   
   $sql = "SELECT hImg FROM homepage WHERE hId=1";
   $result = $conn->query($sql);
   
   if ($result->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc())
     {
      $file="admin/" . $row["hImg"]. "" ;
    }
   }
   
   $img_error='';
   $name_error='';
   $post_error='';
   $detail_error = ''; 
   
   if(isset($_POST["submit"]))  
   {  
            
      if(empty($_POST["name"]))  
      {  
            $name_error = "<p>Please Enter Name !</p>";  
      }  
      else  
      {  
            if(!preg_match("/^[a-zA-Z ]*$/", $_POST["name"]))  
            {  
               $name_error = "<p> Only Letters and whitespace allowed !</p>";  
            }  
      }   
      if(empty($_POST["post"]))  
      {  
            $post_error = "<p>Please Enter Post !</p>";  
      }  
      else  
      {  
         if(!preg_match("/^[a-zA-Z,.() ]*$/", $_POST["post"]))  
         {  
               $post_error = "<p>Only Letters and whitespace allowed !</p>";  
         }  
      }
      if(empty($_POST["detail"]))  
      {  
         $detail_error = "<p>Please Enter Detail !</p>";  
      }  
      
      
      if($name_error == "" && $post_error == "" && $detail_error == "")  
      {  
         $name=mysqli_real_escape_string($conn,$_POST['name']);
         $post=mysqli_real_escape_string($conn,$_POST['post']);
         $detail=mysqli_real_escape_string($conn,$_POST['detail']);
         if(empty($_FILES['fileToUpload']['size']))
         {
               $sql = "UPDATE homepage SET hName='".strtoupper($name)."', hPost='".strtoupper($post)."', hDetail='".$detail."', uploadedOn=now()";
         
               if ($conn->query($sql) === TRUE) 
               {
                  $_SESSION['type'] = "success";
                  $_SESSION['msg'] = "<strong>Done! </strong> Home Detail added successfully.";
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
               $sql = "UPDATE homepage SET hImg='".$target_file."', hName='".strtoupper($name)."', hPost='".strtoupper($post)."', hDetail='".strtolower($detail)."', uploadedOn=now()";
            
               if ($conn->query($sql) === TRUE) 
               {
                  
                  if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
                  {
                     unlink($file);
                     $_SESSION['type'] = "success";
                     $_SESSION['msg'] = "<strong>Done! </strong> Home Detail added successfully.";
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
                           <?php
                              $sql = "SELECT * FROM homepage WHERE hId=1";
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
                                 <div class="col-md-9">
                                    <div class="form-group">
                                       <label for="exampleInputEmail1">Title<span
                                          class="text-danger">*</span></label>
                                       <input type="text" class="form-control" value="<?php echo $data['hName']; ?>" 
                                          name="name" maxlength="100">
                                       <span class="text-danger"><?php echo $name_error; ?></span>
                                    </div>
                                    <div class="form-group">
                                       <label>Post Title <span
                                          class="text-danger">*</span></label>
                                       <input type="text" class="form-control"
                                          value="<?php echo $data['hPost']; ?>"  name="post" maxlength="100">
                                       <span class="text-danger"><?php echo $post_error; ?></span>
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
                                 <div class="col-md-3">
                                    <div class="form-group">
                                       <label>Current Photo : </label>
                                       <img class="form-control"  src='<?php echo $data['hImg']; ?>' style='height:210px'/>
                                    </div>
                                 </div>
                                 <div class="col-md-12">
                                    <div class="form-group">
                                       <label>Details <span
                                          class="text-danger">*</span></label>
                                       <div class="form-group">
                                          <textarea id="compose-textarea" class="form-control" style="height: 300px" name="detail"
                                          placeholder="Enter ..."><?php echo $data['hDetail']; ?>
                                          
                                          </textarea>
                                          <span class="text-danger"><?php echo $detail_error; ?></span>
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
      <script type = "text/javascript">
        $(document).ready(function (){

        bsCustomFileInput.init();
        
        $('.alert').delay(5000).fadeOut();
         
         $('#compose-textarea').summernote();
        }); 
        </script>
   </body>
</html>