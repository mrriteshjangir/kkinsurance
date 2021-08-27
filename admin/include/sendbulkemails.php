<div class="card card-primary card-outline">
	<div class="card-header">
		<h3 class="card-title">Compose Bulk Emails</h3>
	</div>
	<form role="form" method="post" action="" enctype="multipart/form-data">
		<div class="card-body">
			<div class="form-group">
				<textarea class="form-control" type="text" id="selectedtext" name="email" row="1">
					<?php if($submitted==0){ echo $_POST['email'];} else{ echo "To:";}?>
				</textarea>
				<span class="text-danger"><?php echo $email_error; ?></span>
			</div>
			<div class="form-group">
				<input class="form-control" value="<?php if($submitted==0){ echo $_POST['subject'];}?>" type="text" name="subject" placeholder="Subject:">
				<span class="text-danger"><?php echo $subject_error; ?></span>
			</div>
			<div class="form-group">
				<textarea id="compose-textarea" type="text" name="body" class="form-control" row="5">
				<?php if($submitted==0){ echo $_POST['body'];}?>
				</textarea>
				<span class="text-danger"><?php echo $body_error; ?></span>
			</div>
			<div class="form-group">
				<div class="btn btn-default btn-file">
					<i class="fas fa-paperclip"></i> Attachment
					<input name="upload[]" id="file"  type="file" value="<?php if($submitted==0){ echo $_POST['upload'];}?>" onchange="javascript:updateList()" multiple>
				</div>
				<button style="display:<?php echo $showw; ?>" id="file-reset" class="btn-sm btn-danger dis mt-1">Rest</button>
				<p class="help-block">Max. 5MB</p>
				<span class="text-danger"><?php echo $file_error; ?></span>
				<p style="display:<?php echo $showw; ?>" class="dis">Selected files:</p>
				<div style="display:<?php echo $showw; ?>" class="dis" id="fileList"></div>
			</div>
		</div>
		<div class="card-footer">
			<div class="float-right">
				<button type="submit" name="sendemail" class="btn btn-primary"><i class="far fa-envelope"></i> Send</button>
			</div>
			<button type="reset" id="reset" name="reset" onclick="$('.dis').css({ 'display': 'none' });" class="btn btn-default"><i class="fas fa-times"></i> Discard</button>
		</div>
	</form>
</div>