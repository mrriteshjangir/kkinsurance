<?php
  require_once('../db.php');
  
  $thisPage='sent';
  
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
      $sql = "SELECT * FROM sent WHERE sId='" . $_POST["checkdel"][$i] . "'";
      $result = $conn->query($sql);
      
      if ($result->num_rows > 0) 
      {
        while($row = $result->fetch_assoc())
        {
          $pieces = explode(",", $row['sAttach']);
          foreach($pieces as $i =>$key) 
          {
            unlink($key);
          }
        }
      }
      $mpl= "DELETE FROM sent WHERE sId='" . $_POST["checkdel"][$i] . "'";
      if($conn->query($mpl) === TRUE) 
      {
        $_SESSION['type'] = "success";
        $_SESSION['msg'] = "<strong>Done! </strong> Mail deleted successfully.";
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
      <?php include('include/navbar.php'); ?>
      <?php include('include/sidebar.php'); ?>
      <div class="content-wrapper">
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
          </div>
        </section>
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
              <a href="inbox.php" class="btn btn-primary btn-block mb-3">Inbox</a>
              <?php include('include/folder.php');?>
            </div>
            <div class="col-md-9">
              <div class="card card-primary card-outline">
                <div class="card-header">
                  <h3 class="card-title"><?php echo ucfirst($thisPage);?></h3>
                </div>
                <form action="" method="post" enctype="multipart/form-data">
                  <div class="card-body p-2">
                    <div class="mailbox-controls">
                      <div class="float-right mt-1">
                        <button type="button" class="btn btn-default btn-sm checkbox-toggle">
                        <i class="far fa-square"></i>
                        </button>
                        <div class="btn-group">
                          <button type="submit" onclick="return confirm('Do you want to Delete this Message?');" name="delete" class="btn btn-default btn-sm"><i class="far fa-trash-alt"></i></button>
                        </div>
                        <button type="button" id="reload" class="btn btn-default btn-sm"><i class="fas fa-sync-alt"></i></button>
                      </div>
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
                      <tbody id="sent">
                        <?php include('include/sent.php');?>
                      </tbody>
                    </table>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </section>
      </div>
      <?php include('include/footer.php'); ?>
    </div>
    <?php include('include/script.php'); ?>
    <?php include('include/dTable.php');?>
    <script>
      $(function() {
        $("#reload").click(function() {
          $("#sent").load("include/sent.php");
          $("#refresh").load("include/session_function.php");
        })
      });
      $(function () {
        $('.alert').delay(5000).fadeOut();
        $('.checkbox-toggle').click(function () {
          var clicks = $(this).data('clicks')
          if (clicks) {
            $('.mailbox-messages input[type=\'checkbox\']').prop('checked', false)
            $('.checkbox-toggle .far.fa-check-square').removeClass('fa-check-square').addClass('fa-square')
          } else {
            $('.mailbox-messages input[type=\'checkbox\']').prop('checked', true)
            $('.checkbox-toggle .far.fa-square').removeClass('fa-square').addClass('fa-check-square')
          }
          $(this).data('clicks', !clicks)
        })
      });
    </script>
  </body>
</html>