<?php
	require_once('../db.php');
	
	$thisPage='Read Mail';
	
	$submitted=0;

	include('include/mailSender.php');

	if(!isset($_REQUEST['edit']))
	{
		echo '<script type="text/javascript">
	                  window.location="inbox.php";
	          </script>';
		exit;
	}
	     
	$q=$_REQUEST['edit'];

	$showw="none";
	  
	mysqli_query($conn, "UPDATE mail SET mSeen=1 WHERE mId='".$q."'");

	if(isset($_POST['delete']))
	{	
		$sql = "SELECT * FROM reply WHERE mId='".$q."'";
      	$result = $conn->query($sql);
      
      	if ($result->num_rows > 0) 
      	{
        	while($row = $result->fetch_assoc())
        	{
          		$pieces = explode(",", $row['rAttach']);
          		foreach($pieces as $i =>$key) 
          		{
            		unlink($key);
          		}
        	}
      	}
		
		$sql2= "DELETE FROM mail WHERE mId='".$q."'";
		if($conn->query($sql2) === TRUE) 
		{
			
		  mysqli_query($conn, "DELETE FROM replay WHERE mId='".$q."'");
			
		  echo ("<SCRIPT LANGUAGE='JavaScript'>
			  alert('Mail deleted successfully !');
			  window.location.href='inbox.php';
			</SCRIPT>");
		}
	}
	$sql = "SELECT * FROM mail WHERE mId='".$q."'";
	$result = $conn->query($sql);
	if ($result->num_rows > 0) 
	{
		while($data = $result->fetch_assoc()) 
		{
			$email=$data['mEmail'];
			$subject=$data['mSubject'];
		}
	}
	
	$body_error='';
  	$file_error='';
  	$attch='';
	$attachName='';

	if(isset($_POST["send"]))  
	{ 
		if(empty($_POST["body"]) && $_POST["body"]=="")
		{
			$body_error = "<p>Message body can't be empty !</p>";
		}

		if($body_error=="")  
		{  
		  	if (!empty($_FILES['upload']['size']))
		  	{
				$files = array_filter($_FILES['upload']['name']); //Use something similar before processing 
			  	// Count the number of uploaded files in array
				$total_count = count($_FILES['upload']['name']);
				// size of files
				$total_size=$_FILES['upload']['size'];

				if($total_size>5242880)
				{
			  		// Loop through every file
			  		for( $i=0 ; $i < $total_count ; $i++ ) 
			  		{
						//The temp file path is obtained
						$tmpFilePath = $_FILES['upload']['tmp_name'][$i];
						//A file path needs to be present
						if ($tmpFilePath != "")
						{
				  			//Setup our new file path
				  			$newFilePath = "img/replay/" . $_FILES['upload']['name'][$i];
				  			//File is uploaded to temp dir
				  			if(!file_exists($newFilePath))
							{
				  				if(move_uploaded_file($tmpFilePath, $newFilePath)) 
				  				{

				  				}
							}
							else
							{	
								$showw="block;";
								$file_error = "<p>File with '".$_FILES['upload']['name'][$i]."'
												Name is alredy present.Try another file or Try after changing name of file !</p>";
							}
						}
			  		}
					//path of file
			  		$attch.="img/replay/" ;      
			  		$attch.= implode(',img/replay/', $files);
					//Name of File
					$attachName.=implode(',', $files);
				}
				else
				{
				  	$file_error = "<p>Limit Over !!! Only <b>5MB<b> allowed !</p>";
				}
		  	}

		  	$body=mysqli_real_escape_string($conn,$_POST['body']);

		  	if($file_error=="")
		  	{
			  	$sql = "INSERT INTO replay (mId,rBody,rAttach,attachName,receivedOn)VALUES ('".$q."','".$body."','".$attch."','".$attachName."',now())";

			  	if ($conn->query($sql) === TRUE) 
			  	{
					
				  	$to = $email;
				 	$from = 'key@kkinsuranceservices.com';
				  	$namee = 'KKInsurance';

				  	$error=attchmailer($to,$from, $namee ,$subject, $body,$attch);

				  	if($error==1)
				  	{
				  		$submitted=1;

					  	$_SESSION['type'] = "success";
					  	$_SESSION['msg'] = "<strong>Done! </strong> Message sent succssfully !";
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
					<form method="post" action="" enctype="multipart/form-data">
					<div class="row">
						<div class="col-md-3">
							<a href="inbox.php" class="btn btn-primary btn-block mb-3">Back to Inbox</a>
							<?php include('include/folder.php');?>
						</div>
						<?php
							$s=1;
							$sql = "SELECT * FROM mail WHERE mId='".$q."'";
							$result = $conn->query($sql);
							if ($result->num_rows > 0) 
							{
							    while($data = $result->fetch_assoc()) 
							    {
							?>
						<div class="col-md-9">
							<div class="card card-primary card-outline">
								<div class="card-header">
									<h3 class="card-title">Read Mail</h3>
								</div>
								<div class="card-body p-0">
									<div class="mailbox-read-info">
										<h5><?php echo $data['mSubject']; ?></h5>
										<h6>From: <?php echo $data['mEmail']; ?>
											<span class="mailbox-read-time float-right">
											<?php
												$phpdate = strtotime($data['receivedOn']);
												$mysqldate = date( 'm/d/y h:i:s A', $phpdate );
												
												echo $mysqldate;
												?></span>
										</h6>
									</div>
									<div class="mailbox-read-message">
										
										<?php echo $data['mBody']; ?>
										
										<?php include('include/replay.php');?>
										
										<div style="display:<?php echo $showw ?>" id="replay">
											<div class="form-group mt-2">
												<textarea id="compose-textarea" type="text" name="body" class="form-control">
													<?php if($submitted==0){ echo $_POST['body'];}?>
												</textarea>
											</div>
											<div class="form-group">
												<div class="btn btn-default btn-file">
													<i class="fas fa-paperclip"></i> Attachment
													<input name="upload[]" id="file"  type="file" onchange="javascript:updateList()" multiple>
												</div>
												<button style="display: none" id="file-reset" class="btn-sm btn-danger dis mt-1">Rest</button>
												<p class="help-block">Max. 5MB</p>
												<span class="text-danger"><?php echo $file_error; ?></span>
												<p style="display:none" class="dis">Selected files:</p>
												<div style="display:none" class="dis" id="fileList"></div>
											</div>
											<button type="submit" name="send" onclick="return confirm('Do you want to send this Message ?');" 
													class="btn btn-success"><i class="fas fa-pencil-alt"></i> Send</button>
										</div>
									</div>
								</div>
								<div class="card-footer">
									<div class="float-right">
										<button type="button" name="okay" onclick="document.getElementById('replay').style.display='block';" class="btn btn-default"><i class="fas fa-reply"></i> Reply</button>
									</div>
									<button type="submit" name="delete" onclick="return confirm('Do you want to delete this Message ?');" class="btn btn-default"><i class="far fa-trash-alt"></i> Delete</button>
								</div>
							</div>
							
						</div>
						<?php }} ?>
					</div>
					</form>
				</section>
			</div>
			<?php include('include/footer.php'); ?>
		</div>
		<?php include('include/script.php'); ?>
		<!-- Page Script -->
		<script>
			$(document).ready(function ()
			   {
				  $('#file-reset #reset').on('click', function() {     
					$('#file').val('');
				  });
				  updateList = function() 
				  {
					$('.dis').css({ "display": "block" });
					var input = document.getElementById('file');
					var output = document.getElementById('fileList');
					var children = "";
					for (var i = 0; i < input.files.length; ++i) 
					{
					  children += '<li>' + input.files.item(i).name + '</li>';
					}
					output.innerHTML = '<ul>'+children+'</ul>';
				  }

				  $('.alert').delay(5000).fadeOut();

				  bsCustomFileInput.init();

				  $('#compose-textarea').summernote();
			  });
		</script>
	</body>
</html>