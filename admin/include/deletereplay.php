<?php
    include "../../db.php";

    $file=$_REQUEST['f'];

    $q=$_REQUEST['e'];

	if(!empty($_REQUEST['f']))
	{
		$pieces = explode(",",$file);
		foreach($pieces as $i =>$key)
		{
			unlink('../'.$key);
		}
	}

	$sql = "DELETE FROM replay WHERE rId='".$q."'";

	if ($conn->query($sql) === TRUE) 
	{
		$_SESSION['type'] = "success";
        $_SESSION['msg'] = "<strong>Done! </strong> Reply Deleted successfully.";
		
  		 echo '<script type="text/javascript">
            window.history.back();
        </script>';
        exit;
	} 
	else 
	{
  		$_SESSION['type'] = "danger";
        $_SESSION['msg'] = "<strong>Error ! </strong> Reply  Not Deleted.";
		
  		 echo '<script type="text/javascript">
            window.history.back();
        </script>';
        exit;
	}
    
?>
        