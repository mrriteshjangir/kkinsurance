      <section class="agile_stats py-sm-3" id="more">
         <div class="container">
            <div class="title-section pb-1 mt-2">
               <h3 class="main-title-agile" style="color: black"><?php echo stats;?></h3>
               <span class="title-line">
               </span>
            </div>
            <div class="py-lg-5 w3-abbottom">
               <?php
                  $sql = "SELECT * FROM stats";
                  $result = $conn->query($sql);
                  $arr_data = [];
                  if ($result->num_rows > 0) 
                  {
                      $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                  }
               ?>
               <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
               <div class="row py-1" style="text-align:center">
                  <div class="counter col-lg-6 col-6">
                     <i class="far fa-smile" style="color: black"></i>
                     <div class="timer count-title count-number mt-2" style="color: black" data-to="<?php echo $data['sClient']; ?>" data-speed="200"></div>
                     <p class="count-text text-capitalize" style="color: black">Happy Clients</p>
                  </div>
                  <!-- <div class="counter col-lg-3 col-6">
                     <i class="fas fa-database"></i>
                     <div class="timer count-title count-number mt-2 text-white" data-to="971" data-speed="1500"></div>
                     <p class="count-text text-capitalize text-white">insurance projects</p>
                  </div>
                  <div class="counter col-lg-3 col-6 mt-lg-0 mt-4">
                     <i class="fas fa-users"></i>
                     <div class="timer count-title count-number mt-2 text-white" data-to="21" data-speed="1500"></div>
                     <p class="count-text text-capitalize text-white">professional agents</p>
                  </div> -->
                  <div class="counter col-lg-6 col-6">
                     <i class="fas fa-award" style="color: black"></i>
                     <div class="timer count-title count-number mt-2" style="color: black" data-to="<?php echo $data['sYear']; ?>" data-speed="200"></div>
                     <p class="count-text text-capitalize" style="color: black">years of experience</p>
                  </div>
               </div>
            <?php }} ?>
            </div>
         </div>
      </section>