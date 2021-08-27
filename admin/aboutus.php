<?php
  require_once("../db.php");

  $thisPage="about us";
  
  if(!isset($_SESSION['auth']['lId']))
  {
     echo '<script type="text/javascript">
            window.location="login.php";
           </script>';
          exit;
  }
  
  if(isset($_POST["submit"]))  
  {  
         
    $vision=mysqli_real_escape_string($conn,$_POST['vision']);
    $mission=mysqli_real_escape_string($conn,$_POST['mission']);
    $remark=mysqli_real_escape_string($conn,$_POST['remark']);


    $sql = "UPDATE aboutus SET aVision='".$vision."',aMission='".$mission."',aRemark='".$remark."',editedOn=now()";

    if ($conn->query($sql) === TRUE) 
    {
      $_SESSION['type'] = "success";
      $_SESSION['msg'] = "<strong>Done! </strong> About details updated successfully.";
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
                <h3 class="card-title"><?php echo ucfirst($thisPage); ?></h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form role="form" method="post" action="" enctype="multipart/form-data">
                <?php
                  $sql = "SELECT * FROM aboutus WHERE aId=1";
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
                        <label>Our Vision <span class="text-danger">*</span></label>
                        <div class="form-group">
                          <textarea id="compose-textarea" class="form-control" style="height: 400px"
                            name="vision" placeholder="Enter vision..." required><?php echo $data['aVision']; ?>
                          </textarea>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label>Our Mission <span class="text-danger">*</span></label>
                        <div class="form-group">
                          <textarea id="compose-textarea1" class="form-control" style="height: 400px"
                            name="mission" placeholder="Enter mission..." required><?php echo $data['aMission']; ?>  
                          </textarea>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-12">
                      <div class="form-group">
                        <label>Reamrk</label>
                        <div class="form-group">
                          <textarea  class="form-control" style="height: 200px"
                            name="remark" placeholder="Enter Remark..."><?php echo $data['aRemark']; ?>
                          </textarea>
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
         
         $('#compose-textarea1').summernote();
      });
    </script>
  </body>
</html>