<?php
   mysqli_query($conn, "DELETE FROM mail WHERE mTrashedOn < DATE_SUB(NOW() , INTERVAL 1 MONTH)");
   
   $sql = "SELECT * FROM reply WHERE rTrashedOn < DATE_SUB(NOW() , INTERVAL 1 MONTH)";
   $result = $conn->query($sql);
   
   if ($result->num_rows > 0) 
   {
       while ($row = $result->fetch_assoc()) 
       {
           $pieces = explode(",", $row['rAttach']);
           foreach ($pieces as $i => $key) 
           {
               unlink($key);
           }
       }
   }
   
   mysqli_query($conn, "DELETE FROM replay WHERE rTrashedOn < DATE_SUB(NOW() , INTERVAL 1 MONTH)");
   
   
   if(!file_exists("../db.php")) 
   {
       require_once("../../db.php");
   }
   
   else 
   {
       require_once("../db.php");
   }
   
   
   $sql = "SELECT * FROM mail WHERE mTrash=0";
   $result = $conn->query($sql);
   if(!$result)
   {
       die();
   }
   
   $anum=mysqli_num_rows($result);
   $_SESSION['all']=$anum;
   
   
   $sql = "SELECT * FROM mail WHERE mSeen=0 and mTrash=0";
   $result = $conn->query($sql);
   if(!$result)
   {
       die();
   }
   
   $num=mysqli_num_rows($result);
   $_SESSION['mail']=$num;
   
   
   $sql = "SELECT * FROM mail WHERE mTrash=1";
   $result = $conn->query($sql);
   if(!$result)
   {
       die();
   }
   
   $num=mysqli_num_rows($result);
   $_SESSION['trash']=$num;
   
   $sql = "SELECT * FROM draft ";
   $result = $conn->query($sql);
   if(!$result)
   {
       die();
   }
   
   $numd=mysqli_num_rows($result);
   $_SESSION['draft']=$numd;
   
   $sql = "SELECT DISTINCT mID FROM replay ";
   $result = $conn->query($sql);
   if(!$result)
   {
       die();
   }
   
   $numc=mysqli_num_rows($result);
   $_SESSION['replay']=$numc;
   
   $sql = "SELECT * FROM sent ";
   $result = $conn->query($sql);
   if(!$result)
   {
       die();
   }
   
   $numd=mysqli_num_rows($result);
   $_SESSION['sent']=$numd;
   
   $sql = "SELECT * FROM visiter";
   $result = $conn->query($sql);
   if(!$result)
   {
       die();
   }
   $vist=mysqli_num_rows($result);
   $_SESSION['visiter']=$vist;
   
   $sql = "SELECT * FROM team";
   $result = $conn->query($sql);
   if(!$result)
   {
   die();
   }
   $team=mysqli_num_rows($result);
   $_SESSION['team']=$team;
   
   
   $sql = "SELECT lUser FROM adminlogin ORDER BY lId DESC LIMIT 1";
   
   $result = $conn->query($sql);
   if ($result->num_rows > 0) 
   {
       while($data = $result->fetch_assoc()) 
       {
           $_SESSION['user']=$data['lUser'];
       }
   }
   ?>
<ul class="navbar-nav">
   <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
   </li>
   <div class="user-panel mt-1 d-flex">
      <div class="info">
         <a href="profile.php" class="d-block"><?php echo $_SESSION['user'] ?></a>
      </div>
   </div>
</ul>
<!-- Right navbar links -->
<ul class="navbar-nav ml-auto">
   <!-- Notifications Dropdown Menu -->
   <li class="nav-item dropdown">
      <a class="nav-link" data-toggle="dropdown" href="#">
      <i class="far fa-bell"></i>
      <span class="badge badge-warning navbar-badge"><?php echo $_SESSION['mail']; ?></span>
      </a>
      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
         <span class="dropdown-item dropdown-header"><?php echo $_SESSION['mail']; ?> New Messages</span>
         <div class="dropdown-divider"></div>
         <?php
            $sql = "SELECT * FROM mail WHERE mTrash=0 and mSeen=0 ORDER BY mId DESC LIMIT 5";
            
            $result = $conn->query($sql);
            if ($result->num_rows > 0) 
            {
                while($data = $result->fetch_assoc()) 
                {
                
                    $fullname = $data['mName'];
                    $splitname = explode(" ",$fullname);
                    $first = $splitname[0];
                    // $last = $splitname[1];
            
            ?>
         <!-- <script type="text/javascript">$(function() {
            $(document).Toasts('create', {
                class: 'bg-info', 
                title: '<?php echo $first; ?>',
                subtitle: '<?php 
               if(!file_exists("get_time.php")) 
               {
                   include("include/get_time.php");
               }
               
               else 
               {
                   include("get_time.php");
               }?>',
                body: '<?php echo substr($data['mBody'],0,50); ?>'
              })
            });
            </script> -->
         <a href="read-mail.php?edit=<?php echo $data['mId'];?>" class="dropdown-item">
         <i class="fas fa-envelope mr-2"></i><?php 
            echo $first;
             ?> 
         <span class="float-right text-muted text-sm">
         <?php if(!file_exists("get_time.php")) 
            {
                include("include/get_time.php");
            }
            
            else 
            {
                include("get_time.php");
            } ?> 
         </span><br></a>
         <?php
            }
            }
            ?>
         <div class="dropdown-divider"></div>
         <a href="inbox.php" class="dropdown-item dropdown-footer">See All Notifications</a>
      </div>
   </li>
</ul>