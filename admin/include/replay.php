<div class="accordion mt-2" id="accordionExample">
<?php
	$s=1;
	$sql = "SELECT * FROM replay WHERE mId=".$q."";
	$result = $conn->query($sql);
	if ($result->num_rows > 0) 
	{
		while($data = $result->fetch_assoc()) 
		{
?>
  <div class="card">
    <div class="card-header pt-1 pb-1" id="headingTwo">
      <h2 class="mb-0">
        <button class="btn btn-link collapsed" type="button" data-toggle="collapse" data-target="#collapseTwo<?php echo $s;?>" aria-expanded="false" aria-controls="collapseTwo<?php echo $s;?>">
          Reply On <?php
			$phpdate = strtotime($data['receivedOn']);
			$mysqldate = date( 'm/d/y h:i:s A', $phpdate );
			echo $mysqldate;
			?>
        </button>
		<button class="btn btn-danger btn-sm pt-0 pb-0 pl-1 pr-1 mt-2" type="button" style="float:right!important">
               <a href="include/deletereplay.php?e=<?php echo $data['rId']; ?> & f=<?php echo $data['rAttach']; ?> " onclick="return confirm('Do you want to Delete this Record ?');"><i class="fa fa-trash text-light fa-xs" aria-hidden="true"></i>
               </a>
        </button>
      </h2>
    </div>
    <div id="collapseTwo<?php echo $s; ?>" class="collapse" aria-labelledby="headingTwo<?php echo $s;?>" data-parent="#accordionExample">
      	<div class="card-body">
        	<?php echo '<p>'.$data['rBody'].'</p>';
				$link = explode(",",$data['attachName']);
				foreach($link as $i =>$aname) 
				{			
					$ext = pathinfo($aname, PATHINFO_EXTENSION);
					if($ext=='jpg'||$ext=='png'||$ext=='jpeg'||$ext=='gif')
					{
						echo'<a href="img/replay/'.$aname.'" class="mt-1 ml-1" target="_blank" ><img src="img/replay/'.$aname.'" style="max-height:100px;max-width:100px;border: 1px;border-radius:5px">
						<p style="font-size:0.7em">'.$aname.'</p></a>';
					}
					elseif($ext=='webm'||$ext=='avi'||$ext=='wmv'||$ext=='mp4'||$ext=='3gp')
					{
						echo '<a href="img/replay/'.$aname.'" class="mt-1 ml-1"  target="_blank"><video width="100" height="100" controls>
								<source style="border: 1px;border-radius:5px" src="img/replay/'.$aname.'" type="video/'.$ext.'"></video><p style="font-size:0.7em">'.$aname.'</p></a>';	
					}
					elseif($ext=='pdf'||$ext=='doc'||$ext=='docx'||$ext=='ppt'||$ext=='xls')
					{
						echo '<object data="img/replay/'.$aname.'" class="mt-1 ml-1" style="border: 1px solid;border-radius:5px" type="application/'.$ext.'" width="40%" height="100%">
  									<p>Alternative text - include a link <a href="img/replay/'.$aname.'" target="_blank">to the '.strtoupper($ext).'!</a></p>
								</object>';

					}
					else
					{
						echo '<a href="img/replay/'.$aname.'" class="mt-1 ml-1" target="_blank" ><i class="fa fa-file fa-5x text-info" style="border: 1px;border-radius:5px"></i>
							<p style="font-size:0.7em">'.$aname.'</p></a>';
					}
				}
		  	?>
      </div>
    </div>
  </div>
<?php
	$s++;}
	}
?>
</div>