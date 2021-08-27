<?php
   require_once("../db.php");
   $thisPage="general insurance";
   
   if(!isset($_SESSION['auth']['lId']))
    {
      echo '<script type="text/javascript">
                    window.location="login.php";
            </script>';
            exit;
    }
    
   $main_error = '';  
   $sub_error = '';
     
   if(isset($_POST["submit"]))  
   {           
      if($main_error == "" && $sub_error == "")  
      {  
         $main=mysqli_real_escape_string($conn,$_POST['main']);
         
         if(empty($_POST["sub"]))
         {
            $sql = "INSERT INTO generalinsurance (gMain, gSub, uploadedOn)VALUES ('".$main."','NON',now())";
         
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
         else
         {
            $sub = implode(',',$_POST['sub']);

            $sql = "INSERT INTO generalinsurance (gMain, gSub, uploadedOn)VALUES ('".$main."','".$sub."',now())";
         
            if ($conn->query($sql) === TRUE) 
            {
               $_SESSION['type'] = "success";
               $_SESSION['msg'] = "<strong>Done! </strong>Insurance Plan added successfully.";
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
                           <div class="field_wrapper">
                              <div class="form-group">
                                 <label>Main Plan Name <span class="text-danger">*</span></label>
                                 <input type="text" placeholder="Enter Main Plan Name" class="form-control" name="main">
                                 <span class="text-danger"><?php echo $main_error; ?></span>
                                 <a href="javascript:void(0);" class="add_button" title="Add field">
                                    <button style="margin-top:5px" type="button" class="btn btn-success">Add</button>
                                 </a>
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
                  <div class="card">
                     <div class="card-header">
                        <h3 class="card-title"><?php echo ucfirst($thisPage); ?> List</h3>
                     </div>
                     <!-- /.card-header -->
                     <div class="card-body">
                        <table id="example1" class="table table-bordered table-hover">
                           <thead>
                              <tr>
                                 <th>Sr. No.</th>
                                 <th>Main Plan</th>
                                 <th>Sub-Plan</th>
                                 <th>Edit</th>
                                 <th>Delete</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                                    $sr=1;
                                    $s=1;
                                    
                                    $sub_all='';
                                    $sql = "SELECT * FROM generalinsurance";
                                    $result = $conn->query($sql);
                                    $arr_data = [];
                                    if ($result->num_rows > 0) 
                                    {
                                        $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                                    }
                                    if(!empty($arr_data)) 
                                    {
                                        foreach($arr_data as $data) 
                                        {   
                                             $pizza  =$data['gSub'];
                                             $pieces = explode(",", $pizza);
                                        ?>
                              <tr>
                                 <?php 
                                          
                                          
                                        ?>
                                 <td><?php echo $sr; ?></td>
                                 <td><?php echo ucfirst($data['gMain']); ?> </td>
                                 <td>
                                    <?php
                                       if($pieces[0]=="NON")
                                       {
                                          echo'<b>N. A.</b>';
                                       }
                                       else
                                       {
                                          
                                          foreach($pieces as $i =>$key) 
                                          {

                                             echo"<p><b>".$s."</b> : ".$key ."</p>";
                                             $s++;
                                          }
                                       }
                                    ?>
                                 </td>
                                 <td>
                                    <button class="btn btn-info btn-sm" type="button">
                                          <a href="editgeneral.php?edit=<?php echo $data['gId']; ?>"
                                             onclick="return confirm('Do you want to Edit this Record?');">
                                             <i class="fa fa-edit text-light" aria-hidden="true"></i>
                                          </a>
                                    </button>
                                 </td>
                                 <td>
                                    <button class="delete btn btn-danger" id="del_<?php echo $data['gId']; ?>"
                                       data-id="<?php echo $data['gId']; ?>">
                                       <i class="fa fa-trash" aria-hidden="true"></i></button>
                                 </td>
                                 
                              </tr>
                              <?php $sr++; $s=1; }} ?>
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
                  '</span></label><input type="text" placeholder="Enter Sub-Plan Name" class="form-control" name="sub[]"/><span class="text-danger"><?php echo $sub_error; ?></span><a href="javascript:void(0);" class="remove_button"><button style="margin-top:5px" type="button" class="btn btn-danger">Remove</button></a></div>'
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
         $('.delete').click(function () {
            var el = this;

            // Delete id
            var deleteid = $(this).data('id');

            // Confirm box
            bootbox.confirm("Do you really want to delete record?", function (result) {

               if (result) {
                  // AJAX Request
                  $.ajax({
                     url: 'deletegeneral.php',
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