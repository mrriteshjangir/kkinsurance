      <div class="about-w3sec py-sm-3" id="about">
         <div class="container py-1">
            <div class="title-section">
               <h3 class="main-title-agile about-title"><?php echo about; ?></h3>
               <span class="title-line"></span>
            </div>
            <div class="ins-sec1">
            <?php
               $sql = "SELECT * FROM aboutus WHERE aId=1";
               $result = $conn->query($sql);
               $arr_data = [];
               if ($result->num_rows > 0) 
               {
                  $arr_data = $result->fetch_all(MYSQLI_ASSOC);
               }
            ?>
            <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>

               <div class="row d-flex about-page mt-2">
                  <div class="row justify-content-center">
                     <div class="col-md-12">
                        <h3 class="text-center" style="text-decoration: underline;">Our Vision</h3>
                        <p class="text-left p-2" style="color: goldenrod"><?php echo $data['aVision']; ?></p>
                     </div>
                  </div>
               </div>
               <div class="row d-flex about-page mt-2">
                  <div class="row justify-content-center">
                     <div class="col-md-12">
                        <h3 class="text-center" style="text-decoration: underline;">Our Mission</h3>
                        <p class="text-left p-2"  style="color: goldenrod"><?php echo $data['aMission']; ?></p>
                     </div>                     
                  </div>
               </div>
               <?php if(TRIM($data['aRemark'])!=NULL)
                  {
                  echo '<div class="row d-flex about-page mt-2">
                           <div class="row justify-content-center">
                              <div class="col-md-12">
                                 <p class="text-left p-2" style="color: goldenrod">'.$data["aRemark"].'</p>
                              </div>
                           </div>
                        </div>';
                  }
               ?>
                     
                  
            <?php }} ?>
            </div>
         </div>
      </div>