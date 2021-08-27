        <div class="more-services py-lg-3" id="team">
         <div class="container pt-sm-3">
            <div class="title-section py-1">
               <h3 class="main-title-agile"><?php echo team; ?></h3>
               <span class="title-line">
               </span>
            </div>
            <div class="row grid pt-sm-5">
            <?php
               $sql = "SELECT * FROM team";
               $result = $conn->query($sql);
               $arr_data = [];
               if ($result->num_rows > 0) 
               {
                  $arr_data = $result->fetch_all(MYSQLI_ASSOC);
               }
               ?>
            <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
            	<div class="col-lg-3 col-6">
                    <figure style="background-color:transparent">
                        <img src="admin/<?php echo $data['tImg'];?>" alt="<?php echo $data['tPost'];?>" >
                      	<div class="card-body" style="background-color:black;color:goldenrod;border-radius:0 0 5px 5px;padding: 5px">
            			  <h6 class="card-title text-center" style="margin-bottom:0px"><b><?php echo $data['tPost']; ?></b></h6>
                    <p class="text-center" style="color:goldenrod;font-size:0.9em;padding-top: 0px"><?php echo $data['tName']; ?></p>
            			</div>
                    </figure>
                </div>
                
            <?php }} ?>
            </div>
         </div>
      </div>

    