<?php
  require_once('../db.php');
  
  $thisPage='Read Mail';
  
  if(!isset($_REQUEST['edit']))
  {
    echo '<script type="text/javascript">
            window.location="sent.php";
          </script>';
          exit;
  }
 
  $q=$_REQUEST['edit'];

  $file=$_REQUEST['file'];
  
  if(isset($_POST['delete']))
  {
    $pieces = explode(",", $file);
    foreach($pieces as $i =>$key) 
    {
      unlink($key);
    }

    $sql2= "DELETE FROM sent WHERE sId='".$q."'";
    if($conn->query($sql2) === TRUE) 
    {
      echo ("<SCRIPT LANGUAGE='JavaScript'>
          alert('Mail deleted successfully !');
          window.location.href='inbox.php';
        </SCRIPT>");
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
          </div>
          <!-- /.container-fluid -->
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
              <a href="inbox.php" class="btn btn-primary btn-block mb-3">Inbox</a>
              <?php include('include/folder.php');?>
            </div>
            <?php
              $s=1;
              $sql = "SELECT * FROM sent WHERE sId='".$q."'";
              $result = $conn->query($sql);
              if ($result->num_rows > 0) 
              {
                  while($data = $result->fetch_assoc()) 
                  {
              ?>
              <div class="col-md-9">
                <form action="" method="POST" enctype="multipart/form-data">
                <div class="card card-primary card-outline">
                  <div class="card-header">
                    <h3 class="card-title">Read Mail</h3>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body p-0">
                    <div class="mailbox-read-info">
                      <h5><?php echo $data['sSubject']; ?></h5>
                      <h6>From: <?php echo $data['sEmail']; ?>
                        <span class="mailbox-read-time float-right">
                        <?php
                          $phpdate = strtotime($data['receivedOn']);
                          $mysqldate = date( 'm/d/y h:i:s A', $phpdate );
                          echo $mysqldate;
                          ?>
                        </span>
                      </h6>
                    </div>
                    <div class="mailbox-read-message">
                      <?php echo '<p>'.$data['sBody'].'</p>';

                        $link = explode(",",$data['attachName']);
                        foreach($link as $i =>$aname) 
                        {     
                          $ext = pathinfo($aname, PATHINFO_EXTENSION);

                          if($ext=='jpg'||$ext=='png'||$ext=='jpeg'||$ext=='gif')
                          {
                            echo'<a href="img/sent/'.$aname.'" class="mt-1 ml-1" target="_blank" ><img src="img/sent/'.$aname.'" style="max-height:100px;max-width:100px;border: 1px;border-radius:5px">
                            <p style="font-size:0.7em">'.$aname.'</p></a>';
                          }
                          elseif($ext=='webm'||$ext=='avi'||$ext=='wmv'||$ext=='mp4'||$ext=='3gp')
                          {
                            echo '<a href="img/sent/'.$aname.'" class="mt-1 ml-1"  target="_blank"><video width="100" height="100" controls>
                                <source style="border: 1px;border-radius:5px" src="img/sent/'.$aname.'" type="video/'.$ext.'"></video><p style="font-size:0.7em">'.$aname.'</p></a>'; 
                          }
                          elseif($ext=='pdf'||$ext=='doc'||$ext=='docx'||$ext=='ppt'||$ext=='xls')
                          {
                            echo '<object data="img/sent/'.$aname.'" class="mt-1 ml-1" style="border: 1px solid;border-radius:5px" type="application/'.$ext.'" width="40%" height="100%">
                                    <p>Alternative text - include a link <a href="img/sent/'.$aname.'" target="_blank">to the '.strtoupper($ext).'!</a></p>
                                </object>';

                          }
                          else
                          {
                            echo '<a href="img/sent/'.$aname.'" class="mt-1 ml-1" target="_blank" ><i class="fa fa-file fa-5x text-info" style="border: 1px;border-radius:5px"></i>
                              <p style="font-size:0.7em">'.$aname.'</p></a>';
                          }
                        }
                      ?>
                    </div>
                  </div>
                  <div class="card-footer">
                    <button type="submit" name="delete" onclick="return confirm('Do you want to Delete this Message?');" class="btn btn-default"><i class="far fa-trash-alt"></i> Delete</button>
                  </div>
                </div>
                </form>
              </div>
            <?php }} ?>
          </div>
        </section>
      </div>
      <!-- /.content-wrapper -->
      <?php include('include/footer.php'); ?>
      <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->
    <?php include('include/script.php'); ?>
    <!-- Page Script -->
    <script>
      $(document).ready(function () {
        $('.alert').delay(5000).fadeOut();
        bsCustomFileInput.init();
      });
      $(function () {
        $('#compose-textarea').summernote()
      });
    </script>
  </body>
</html>