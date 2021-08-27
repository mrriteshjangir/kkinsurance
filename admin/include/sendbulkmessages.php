<div class="card card-primary card-outline">
	<div class="card-header">
		<h3 class="card-title">Compose Bulk Message</h3>
	</div>
	<form role="form" method="post" action="" enctype="multipart/form-data">
		<div class="card-body">
			<div class="form-group">
				<input class="form-control" id="selectedmobi" value="<?php if($submitted==0){ echo $_POST['mobile'];}?>" type="text" name="mobile" placeholder="Enter mobile number" min-length="10" required>
			</div>
			<div class="form-group">
				<textarea class="form-control" rows="3" placeholder="<?php if($submitted!=0){ echo 'Type Message';}?>" type="text" name="body" required>
					<?php if($submitted==0){ echo $_POST['body'];}?>
				</textarea>
			</div>
			
		</div>
		<div class="card-footer">
			<div class="float-right">
				<button type="submit" name="sendmsg" class="btn btn-primary"><i class="far fa-envelope"></i> Send</button>
			</div>
			<button type="reset" id="reset" name="reset"  class="btn btn-default"><i class="fas fa-times"></i> Discard</button>
		</div>
	</form>
</div>