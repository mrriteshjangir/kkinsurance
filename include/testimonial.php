        <div class="testimonials py-lg-2" id="testi" >
         <div class="container py-1">
            <div class="title-section pb-1">
               <h3 class="main-title-agile"><?php echo testimonial; ?></h3>
               <span class="title-line" style="color: black;background-color: black">
               </span>
            </div>
            <div class="text-center py-lg-2">
               <div class="callbacks_container">
                  <ul class="rslides" id="slider3">
                  <?php
                    $sql = "SELECT * FROM testimonial ORDER BY tId DESC";
                    $result = $conn->query($sql);
                    $arr_data = [];
                    if ($result->num_rows > 0) 
                    {
                        $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                    }
                    ?>
                    <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
                     <li>
                        <div class="testi-agile">
                           <p class="mobi" style="color: black">
                              <i class="fas fa-quote-left" style="color: black"></i>
                                <?php echo substr($data['tMessage'],0,80); ?>
                                <span class="dots1" style="color: black">... </span>
                                <span class="more1" style="color: black">
                                  <?php echo substr($data['tMessage'],80); ?>
                                </span>
                                <button class="read1 btn btn-sm" style="background-color: black;color: goldenrod">More</button>
                              <i class="fas fa-quote-right" style="color: black"></i>
                           </p>
                           <p class="pc" style="color: black">
                              <i class="fas fa-quote-left" style="color: black"></i>
                                <?php echo substr($data['tMessage'],0,150); ?>
                                <span class="dots1" style="color: black">... </span>
                                <span class="more1" style="color: black">
                                  <?php echo substr($data['tMessage'],150); ?>
                                </span>
                                <button class="read1 btn btn-sm" style="background-color: black;color: goldenrod">More</button>
                              <i class="fas fa-quote-right" style="color: black"></i>
                           </p>
                        </div>
                        <div class="testi-pos">
                           <img src="admin/<?php echo $data['tImg'];?>" alt="<?php echo $data['tName'];?>" class="img-fluid rounded-circle mb-3" / style="height:150px;width:150px">
                           <h4 style="color: black"><?php echo $data['tName'];?></h4>
                           <span style="color: black"><?php echo ucfirst($data['tPost']);?></span>
                        </div>
                     </li>
                    <?php }} ?> 
                  </ul>
               </div>
            </div>
         </div>
      </div>