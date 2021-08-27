<?php
   require_once("../db.php");
   $thisPage="testimonial";
   
   if(!isset($_SESSION['auth']['lId']))
    {
      echo '<script type="text/javascript">
                    window.location="login.php";
            </script>';
            exit;
    }
   
   $message_error = '';
   $img_error='';
   $name_error='';
   $post_error='';
   
   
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
        if(empty($_POST["message"]))  
        {  
            $message_error = "<p>Please Enter Message !</p>";  
        }  
        include('include/img_valid.php');
        
        if(empty($_FILES['fileToUpload']['size']))
        {
            $img_error="Please select any Image to upload !";
        }
         
        if($img_error == "" && $name_error == "" && $post_error == "" && $message_error == "")  
        {  
            $name=mysqli_real_escape_string($conn,$_POST['name']);
            $post=mysqli_real_escape_string($conn,$_POST['post']);
            $message=mysqli_real_escape_string($conn,$_POST['message']);

            $sql = "INSERT INTO testimonial (tImg, tName, tPost, tMessage, uploadedOn) VALUES ('".$target_file."','".$name."','".$post."','".$message."',now())";
                
            if ($conn->query($sql) === TRUE) 
            {
                
                if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file))
                {
                    $_SESSION['type'] = "success";
                    $_SESSION['msg'] = "<strong>Done! </strong> Testimonial added successfully.";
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
      <script>
        function showUser(str) 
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
          xmlhttp.open("GET","include/view-more.php?q="+str,true);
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
                                 <div class="col-md-4">
                                    <div class="form-group">
                                       <label for="exampleInputEmail1">Name<span
                                          class="text-danger">*</span></label>
                                       <input type="text" class="form-control"  
                                          name="name" maxlength="100">
                                       <span class="text-danger"><?php echo $name_error; ?></span>
                                    </div>
                                 </div>
                                 <div class="col-md-4">
                                    <div class="form-group">
                                       <label>Post Title <span
                                          class="text-danger">*</span></label>
                                       <input type="text" class="form-control"
                                            name="post" maxlength="100">
                                       <span class="text-danger"><?php echo $post_error; ?></span>
                                    </div>
                                 </div>
                                 <div class="col-md-4">
                                    <div class="form-group">
                                       <label>Profile Image <span
                                          class="text-danger">*</span></label>
                                       <div class="custom-file">
                                          <input type="file" class="custom-file-input" name="fileToUpload"
                                             id="customFile">
                                          <label class="custom-file-label" for="customFile">Choose
                                          file</label>
                                       </div>
                                       <span class="text-danger"><?php echo $img_error; ?></span>
                                    </div>
                                 </div>
                                 <div class="col-md-12">
                                    <div class="form-group">
                                       <label>Message <span
                                          class="text-danger">*</span></label>
                                       <div class="form-group">
                                          <textarea class="form-control" rows="4" name="message"
                                          placeholder="Enter ..."></textarea>
                                          <span class="text-danger"><?php echo $message_error; ?></span>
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
                                <table id="example1" class="table table-bordered ">
                                    <thead>
                                        <tr>
                                            <th style="width: 5%">S.N.</th>
                                            <th>Person</th>
                                            <th>Message</th>
                                            <th>Uploded On</th>
                                            <th>Edit</th>
                                            <th>Delete</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $sr=1;
                                            $sql = "SELECT * FROM testimonial ORDER BY tId DESC";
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
                                            <td class="text-center"><img src="<?php echo $data['tImg']; ?>" style="height:200px;width:auto;border:solid 1px">
                                                <h6 class="text-info"><b>Name : </b><?php echo $data['tName']; ?></h6>
                                                <p><b>Post : </b> <?php echo $data['tPost']; ?></p>
                                            </td>
                                            <td>
                                                <input class="btn btn-info btn-sm"  type="button" onclick="showUser(<?php echo $data['tId']; ?>)" data-toggle="modal" data-target="#myModal" value="View Message">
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
                                                    <a href="edittesti.php?edit=<?php echo $data['tId']; ?> & file=<?php echo $data['tImg']; ?> " onclick="return confirm('Do you want to Edit this Record?');">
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
                bootbox.confirm("Do you really want to delete record?", function (result) {

                    if (result) {
                        // AJAX Request
                        $.ajax({
                            url: 'deletetesti.php',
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