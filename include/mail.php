
    <div class="register-top1">
        <form action="" method="post" enctype="multipart/form-data" class="register-wthree">
        <div class="form-group">
            <div class="row">
                <div class="col-md-6">
                    <h4>
                    First name
                    </h4>
                    <input class="form-control" type="text" placeholder="Your Name" maxlength="15" minlength="2" name="fname"
                    required="">
                    <p style="color:red;background: black"><?php echo $fname_error; ?></p>
                </div>
                <div class="col-md-6 mt-md-0 mt-4">
                    <h4>
                    Last name
                    </h4>
                    <input class="form-control" type="text" placeholder="Your Surname"  maxlength="15" minlength="2" name="lname" required="">
                    <p style="color:red;background: black"><?php echo $lname_error; ?></p>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="row">
                <div class="col-md-6">
                    <h4>
                    Mobile
                    </h4>
                    <input class="form-control" type="text"  maxlength="10" minlength="10" placeholder="xxxx xxxxx" name="mobile"
                    required="">
                    <p style="color:red;background: black"><?php echo $mobile_error; ?></p>
                </div>
                <div class="col-md-6 mt-md-0 mt-4">
                    <h4>
                    Email
                    </h4>
                    <input class="form-control" type="email"  maxlength="50" minlength="6" placeholder="example@email.com" name="email"
                    required="">
                    <p style="color:red;background: black"><?php echo $email_error; ?></p>
                </div>
            </div>
        </div>
        <div class="form-group">
            <div class="row">
                <div class="col-md-12">
                    <h4>
                    Intrested 
                    </h4>
                    <p style="color:red;background: black"><?php echo $intrest_error; ?></p>
                    <div class="form-check">
                    <label class="form-check-label">
                    <input type="checkbox" name="check[]" class="form-check-input" value="Life Insurance">Life Insurance
                    </label>
                    </div>
                    <div class="form-check">
                    <label class="form-check-label">
                    <input type="checkbox" name="check[]" class="form-check-input" value="Health Insurance">Health Insurance
                    </label>
                    </div>
                    <div class="form-check">
                    <label class="form-check-label">
                    <input type="checkbox" name="check[]" class="form-check-input" value="General Insurance">General Insurance
                    </label>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-12">
                <button type="submit" name="send" class="btn btn-agile btn-block w-100 font-weight-bold text-uppercase mn">Send</button>
            </div>
        </div>
        </form>
    </div>