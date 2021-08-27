<div class="contact-wthree" id="contact">
  <div class="container py-sm-3">
    <?php
      $sql = "SELECT * FROM contactus";
      $result = $conn->query($sql);
      $arr_data = [];
      if ($result->num_rows > 0) 
      {
         $arr_data = $result->fetch_all(MYSQLI_ASSOC);
      }
      ?>
    <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
    <div class="title-section py-2">
      <h3 class="main-title-agile"><?php echo contactus; ?></h3>
      <span class="title-line">
      </span>
    </div>
    <div class="row py-lg-2 py-2">
      <div class="col-lg-4">
        <div class="agile-contact-top">
          <h4 style="background-color:goldenrod;border-radius:10px;padding:5px;text-align:center"><?php echo $data['cName']?>
            <p style="font-size: .5em;text-decoration: underline;">Co-founder & MD</p>
         </h4>
          <p><i class="fas fa-mobile"></i><a href="tel:+91<?php echo $data['cMobile']?>"> +91 <?php echo $data['cMobile']?></a></p>
          <p><i class="fa fa-envelope" aria-hidden="true"></i><a href = "mailto: <?php echo $data['cEmail']?>"> <?php echo $data['cEmail']?></a></p>
          <i class="fas fa-home"></i>
          <address style="display:inline"><?php echo $data['cAddress']?></address>
        </div>
      </div>
      <?php }} ?>
      <div class="offset-2"></div>
      <div class="col-lg-6 mt-lg-0 mt-5">
        <?php include('mail.php'); ?>
        <!--  //register form grid ends here -->
      </div>
    </div>
    <iframe class="map" src="<?php echo $data['cMap']?>"  width="100%" height="400px" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
  </div>
</div>