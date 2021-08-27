      <div id="home">
         <header>
            <h1>
               <a class="navbar-brand text-white" href="index.php">
                  <img src="images/logo/logo.png" class="kklogo1">
                  <img src="images/logo/logo2.png" class="kklogo2">
               </a>
            </h1>
            <nav class="navbar navbar-expand-lg navbar-light bg-gradient-secondary">
               <button class="navbar-toggler ml-md-auto mr-0" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                  aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"  style="margin-left: 50%;">
               <span class="navbar-toggler-icon mr-0"></span>
               </button>
               <div class="collapse navbar-collapse" id="navbarSupportedContent">
                  <ul class="navbar-nav ml-lg-auto text-center">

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
                                 echo '<li class="nav-item active  mr-lg-3 mt-lg-0 mt-3">
                                 <a class="nav-link" href="">'.$data["mTitle"].'
                                 <span class="sr-only">(current)</span>
                                 </a>
                              </li>';
                              }
                              else
                              {
                                 echo '<li class="nav-item  mr-lg-3 mt-lg-0 mt-3">
                                 <a class="nav-link scroll" href="#'.$data["mLink"].'">'.$data["mTitle"].'</a>
                              </li>';
                              }
                           }
                        }
                     ?>
                  </ul>
               </div>
            </nav>
         </header>
      </div>
      
      <div class="container-fluid" style="background-color: goldenrod">
         <marquee direction = "right" scrollamount = "10" class="slogan"><b>The Key For Your Care.</b></marquee>
      </div>