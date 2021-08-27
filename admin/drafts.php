<?php
  require_once('../db.php');

  $thisPage='drafts';
  
  if(!isset($_SESSION['auth']['lId']))
  {
    echo '<script type="text/javascript">
                  window.location="login.php";
          </script>';
          exit;
  }

  $checkdel='';

  if(isset($_POST['delete']) && $_POST["checkdel"]!="")
  {
    $rowCount = count($_POST["checkdel"]);
    for($i=0;$i<$rowCount;$i++) 
    {
      $sql2= "DELETE FROM draft WHERE dId='" . $_POST["checkdel"][$i] . "'";
      if($conn->query($sql2) === TRUE) 
      {
        $_SESSION['type'] = "success";
        $_SESSION['msg'] = "<strong>Done! </strong> Message Deleted successfully.";
      }
    }
  }
    
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin | <?php echo ucfirst($thisPage);?></title>
  <?php include('include/head.php'); ?>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  <!-- Navbar -->
  <?php include('include/navbar.php'); ?>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <?php include('include/sidebar.php'); ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1><?php echo ucfirst($thisPage);?></h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="index.php">Home</a></li>
              <li class="breadcrumb-item active"><?php echo ucfirst($thisPage);?></li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
	  <?php if (isset($_SESSION['msg'])) { ?>
          <div class="alert alert-<?php echo $_SESSION['type']; ?> text-center" role="alert">
            <?php echo $_SESSION['msg'];
              unset($_SESSION['msg']);
              ?>
          </div>
          <?php } ?>
      <div class="row">
        <div class="col-md-3">
          <a href="inbox.php" class="btn btn-primary btn-block mb-3">Back to Inbox</a>

          <?php include('include/folder.php');?>
          
          <!-- /.card -->
        </div>
        <!-- /.col -->
        <div class="col-md-9">
          <div class="card card-primary card-outline">
            <div class="card-header">
              <h3 class="card-title"><?php echo ucfirst($thisPage);?></h3>

              
            </div>
            <!-- /.card-header -->
            <form action="" method="post" enctype="multipart/form-data">  
              <div class="card-body p-2">
                <div class="mailbox-controls">
                  <!-- Check all button -->
                  <div class="float-right mt-1">
                    <!-- 1-50/200 -->
                    <button type="button" class="btn btn-default btn-sm checkbox-toggle">
                    <i class="far fa-square"></i>
                  </button>
                  <div class="btn-group">
                    <button type="submit" onclick="return confirm('Do you want to Permanent delete this Message?');" name="delete" class="btn btn-default btn-sm"><i class="far fa-trash-alt"></i></button>
                  </div>
                  <!-- /.btn-group -->
                  <button type="button" id="reload" class="btn btn-default btn-sm"><i class="fas fa-sync-alt"></i></button>
                    <!-- /.btn-group -->
                  </div>
                  <!-- /.float-right -->
                </div>
                <table id="example1" class="table table-hover mailbox-messages">
                    <thead style="display: none">
                        <tr>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            
                        </tr>
                    </thead>
                    <tbody id="draft">
                    <?php include('include/draft.php');?>
                    </tbody>
                  </table>
                  <!-- /.table -->
                
                <!-- /.mail-box-messages -->
              </div>
            </form>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <?php include('include/footer.php'); ?>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->

<?php include('include/script.php'); ?>
<?php include('include/dTable.php');?>
<!-- Page Script -->
<script>

  // window.setInterval(function(){
  //   $("#mail").load("include/mail.php");
  //   $("#refresh").load("include/session_function.php");
  // }, 5000);

  $(function() {
    $("#reload").click(function() {
      $("#draft").load("include/draft.php");
      $("#refresh").load("include/session_function.php");
    })
  });

  

  
  $(function () {
    //Enable check and uncheck all functionality
    $('.checkbox-toggle').click(function () {
      var clicks = $(this).data('clicks')
      if (clicks) {
        //Uncheck all checkboxes
        $('.mailbox-messages input[type=\'checkbox\']').prop('checked', false)
        $('.checkbox-toggle .far.fa-check-square').removeClass('fa-check-square').addClass('fa-square')
      } else {
        //Check all checkboxes
        $('.mailbox-messages input[type=\'checkbox\']').prop('checked', true)
        $('.checkbox-toggle .far.fa-square').removeClass('fa-square').addClass('fa-check-square')
      }
      $(this).data('clicks', !clicks)
    })

  })
</script>
</body>
</html>
