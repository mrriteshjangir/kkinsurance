      <div class="about-w3sec py-sm-3">
         <div class="container py-1">
            <div class="title-section" >
               <h3 class="main-title-agile"><?php echo home; ?></h3>
               <span class="title-line"></span>
            </div>
            <div class="ins-sec1">
            <?php
               $sql = "SELECT * FROM homepage WHERE hId=1";
               $result = $conn->query($sql);
               $arr_data = [];
               if ($result->num_rows > 0) 
               {
                  $arr_data = $result->fetch_all(MYSQLI_ASSOC);
               }
               ?>
            <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>

               <div class="row d-flex home-big">
                  <div class="row justify-content-center">
                     <div class="col-md-4">
                        <div class="card home-card">
                           <img src="admin/<?php echo $data['hImg']; ?>" class="card-img-top" alt="<?php echo $data['hName']; ?>">
                           <div class="card-body home-body">
                              <h6 class="card-title text-center" style="margin-bottom:5px"><b><?php echo $data['hName']; ?></b></h6>
                              <p class="text-center" style="color:goldenrod"><?php echo $data['hPost']; ?></p>
                           </div>
                        </div>
                     </div>
                     <div class="col-md-8">
                        <p class="tt text-left" style="background-color:black;color:goldenrod;padding:5px;border-radius:5px"><?php echo substr($data['hDetail'],0,203); ?>
                        <span id="dots"> ...</span><span id="more1"><?php echo substr($data['hDetail'],203); ?></span><button class="btn btn-warning btn-block" onclick="myFunction()" id="myBtn">Read more</button>
                        </p>
                        <p class="tl text-left" style="background-color:black;color:goldenrod;padding:5px;border-radius:5px"><?php echo $data['hDetail']; ?></p>
                     </div>
                  </div>
               </div>
      
            <?php }} ?>
            </div>
         </div>
      </div>

