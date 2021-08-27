<div class="footerv4-w3ls" id="footer">
         <div class="footerv4-top">
            <div class="container">
               <div class="row">
                  <div class="col-lg-4 col-xs-6 footv4-left">
                     <h3>visiters</h3>
                     <?php
                        $sql = "SELECT * FROM visiter";
                        $result = $conn->query($sql);
                        if(!$result)
                        {
                           die();
                        }
                        $num=mysqli_num_rows($result);
                        ?>
                     <h5><span class="badge badge-warning mr-1"><?php echo $num; ?></span></h5>
                     <div class="footerv4-social">
                        <h3>stay connected</h3>
                        <ul>
                           <?php include("include/socialLink.php"); ?>
                        </ul>
                     </div>
                     <!-- //footer social -->
                  </div>
                  <div class="col-lg-4 col-xs-6 footv4-content mt-sm-0 mt-4">
                     <h3>featured content</h3>
                     <ul class="v4-content">
                        <?php
                           $sql = "SELECT * FROM menu";
                           $result = $conn->query($sql);
                           $arr_data = [];
                           if ($result->num_rows > 0) 
                           {
                              $arr_data = $result->fetch_all(MYSQLI_ASSOC);
                           }
                           if(!empty($arr_data)) 
                           { 
                              foreach($arr_data as $data) 
                              { 
                                 if($data['mLink']=="home")
                                 {
                                    echo '
                                    <li>
                                       <a href="/">'.$data["mTitle"].'</a>
                                    </li>';
                                 }
                                 else
                                 {
                                    echo '
                                    <li>
                                       <a href="#'.$data["mLink"].'" class="scroll">'.$data["mTitle"].'</a>
                                    </li>';
                                 }
                              }
                           }
                        ?>
                     </ul>
                  </div>
                  <div class="col-lg-4 footv4-left rateus text-danger">
                     <h3 class="mb-2">Rate Us !</h3>
                     <form method="post" action="" enctype="multipart/form-data">
                        <div class="row" id="rate_list"></div>                 
                        <textarea class="form-control mt-2" rows="5" placeholder="Write your review here..." name="review" required></textarea>
                        <button class="btn btn-default btn-sm btn-info" type="submit" name="done">Submit</button>
                     </form>
                  </div>
               </div>
            </div>
            <!-- /footerv4-top -->
         </div>
      </div>
      <!-- //footer -->
      <div class="cpy-right">
         <p>© 2020 KK Insurance Services. All rights reserved | Design by
            <a href="https://www.linkedin.com/in/ritesh-jangir-a6089a1b6/" style="color:black"> Jangir Web Solutions.</a>
         </p>
      </div>