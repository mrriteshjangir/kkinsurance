<div class="card card-primary card-outline">
	<div class="card-header">
		<h3 class="card-title">Add New Contact</h3>
	</div>				
	<form role="form" method="post" action="" enctype="multipart/form-data">
		<div class="card-body">
			<div class="row">
				<div class="col-md-6">
					<div class="form-group">
						<input class="form-control" type="text" name="fname" value="<?php if($submitted==0){ echo $_POST['fname'];}?>" placeholder="Enter First Name" required>
						<span class="text-danger"><?php echo $fname_error; ?></span>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<input class="form-control" type="text" name="lname" value="<?php if($submitted==0){ echo $_POST['lname'];}?>" placeholder="Enter Last Name" required>
						<span class="text-danger"><?php echo $lname_error; ?></span>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<input class="form-control" type="text" name="mobile" value="<?php if($submitted==0){ echo $_POST['mobile'];}?>" placeholder="Enter Mobile Number" min-length="10" max-length="10">
						<span class="text-danger"><?php echo $mobile_error; ?></span>
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						<input class="form-control" type="text" name="email" value="<?php if($submitted==0){ echo $_POST['email'];}?>" placeholder="Enter Email Address">
						<span class="text-danger"><?php echo $email_error; ?></span>
					</div>
				</div>
			</div>
		</div>
		<div class="card-footer">
			<div class="float-right">
				<button type="submit" name="add" class="btn btn-primary">
					<i class="fa fa-plus"></i> add
				</button>
			</div>
			<button type="reset" id="reset" name="reset" class="btn btn-default">
				<i class="fas fa-times"></i> Clear
			</button>
		</div>			
	</form>
</div>