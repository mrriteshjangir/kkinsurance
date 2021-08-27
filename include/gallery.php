      <div class="more-services py-lg-3" id="gallery">
         <div class="container pt-sm-3">
            <div class="title-section py-1">
               <h3 class="main-title-agile"><?php echo gallery; ?></h3>
               <span class="title-line">
               </span>
            </div>
            <div class="row grid pt-sm-5">

            <?php
               $sql = "SELECT * FROM gallery ORDER BY gId DESC";
               $result = $conn->query($sql);
               $arr_data = [];
               if ($result->num_rows > 0) 
               {
                  $arr_data = $result->fetch_all(MYSQLI_ASSOC);
               }
               ?>
            <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
                <div class="col-lg-3 col-6">
                    <figure style="background-color:transparent;">
                        <?php if(TRIM($data['gDetails'])!=NULL)
                          { 
                        ?>
                          <img src="admin/<?php echo $data['gImg'];?>" alt="<?php echo $data['gDetails'];?>" class="myIm img-fluid" />
                        <?php 
                          } 
                          else
                          {
                        ?>
                        <img src="admin/<?php echo $data['gImg'];?>" alt="Gallery Images" class="myIm img-fluid" />
                      <?php 
                          }
                      ?>

                      <div class="myModa moda">
                        <span class="clos">&times;</span>
                        <img class="modal-conten img01">
                        <div class="captio"></div>
                      </div>
                    </figure>
                </div>
            <?php }} ?>
            </div>
         </div>
      </div>

      <!-- javaScript for model images -->

      <script type="text/javascript">
        // Get the modal
        var modal = document.getElementsByClassName("myModa")[0];
        
        // Get the image and insert it inside the modal - use its "alt" text as a caption
        var img = document.getElementsByClassName("myIm")[0];
        var modalImg = document.getElementsByClassName("img01")[0];
        var captionText = document.getElementsByClassName("captio")[0];
        img.onclick = function()
        {
              modal.style.display = "block";
              modalImg.src = this.src;
              captionText.innerHTML = this.alt;
        }
        
        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("clos")[0];
        
        // When the user clicks on <span> (x), close the modal
        span.onclick = function() 
        { 
              modal.style.display = "none";
        }
      </script>

    