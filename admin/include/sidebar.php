
<aside class="main-sidebar sidebar-dark-primary elevation-4">
   <!-- Brand Logo -->
   <a href="index.php" class="brand-link">
   <img src="/../images/logo/logo.png" alt="KK Insurance Logo" class="brand-image img-circle elevation-3"
      style="opacity: .8;width:90px">
   <span class="brand-text font-weight-light">KK Insurance</span>
   </a>
   <!-- Sidebar -->
   <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      
      <!-- Sidebar Menu -->
      <nav class="mt-2">
         <ul class="nav nav-pills nav-sidebar flex-column text-sm" data-widget="treeview" role="menu" data-accordion="false">
            <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
            <li class="nav-item has-treeview">
               <a href="index.php" class='nav-link <?php if ($thisPage=="dashboard"){ echo "active"; }?>'>
                  <i class="nav-icon fas fa-tachometer-alt"></i>
                  <p>
                     Dashboard
                  </p>
               </a>
            </li>
            
            <li class="nav-item has-treeview">
               <a href="#" class='nav-link <?php if ($thisPage=="banner" || $thisPage=="home detail"){ echo "active"; }?>'>
                  <i class="nav-icon fas fa-home"></i>
                  <p>
                     Home
                     <i class="fas fa-angle-left right"></i>
                     <span class="badge badge-info right">2</span>
                  </p>
               </a>
               <ul class="nav nav-treeview">
                  <li class="nav-item">
                     <a href="banner.php" class='nav-link <?php if ($thisPage=="home banner"){ echo "active"; }?>'>
                        <i class="far fa-clone nav-icon"></i>
                        <p>Home Banner</p>
                     </a>
                  </li>
                  <li class="nav-item">
                     <a href="home.php" class='nav-link <?php if ($thisPage=="home detail"){ echo "active"; }?>'>
                        <i class="far fa-address-card nav-icon"></i>
                        <p>Home Details</p>
                     </a>
                  </li>
               </ul>
            </li>
            <li class="nav-item has-treeview">
               <a href="#" class='nav-link <?php if ($thisPage=="life insurance" || $thisPage=="health insurance" || $thisPage=="general insurance"){ echo "active"; }?>'>
                  <i class="nav-icon fas fa-bookmark"></i>
                  <p>
                     Services
                     <i class="fas fa-angle-left right"></i>
                     <span class="badge badge-info right">3</span>
                  </p>
               </a>
               <ul class="nav nav-treeview">
                  <li class="nav-item">
                     <a href="lifeInsurance.php" class='nav-link <?php if ($thisPage=="life insurance"){ echo "active"; }?>'>
                        <i class="fa fa-child nav-icon"></i>
                        <p>Life Insurance</p>
                     </a>
                  </li>
                  <li class="nav-item">
                     <a href="healthInsurance.php" class='nav-link <?php if ($thisPage=="health insurance" ){ echo "active"; }?>'>
                        <i class="fa fa-hand-holding-heart nav-icon"></i>
                        <p>Health Insurance</p>
                     </a>
                  </li>
                  <li class="nav-item">
                     <a href="generalInsurance.php" class='nav-link <?php if ($thisPage=="general insurance"){ echo "active"; }?>'>
                        <i class="fa fa-car nav-icon"></i>
                        <p>General Insurance</p>
                     </a>
                  </li>
               </ul>
            </li>
            <li class="nav-item has-treeview">
               <a href="#" class='nav-link <?php if ($thisPage=="menu" || $thisPage=="heading"){ echo "active"; }?>'>
                  <i class="nav-icon fas fa-ellipsis-h"></i>
                  <p>
                     Menus
                     <i class="fas fa-angle-left right"></i>
                     <span class="badge badge-info right">2</span>
                  </p>
               </a>
               <ul class="nav nav-treeview">
                  <li class="nav-item">
                     <a href="menu.php" class='nav-link <?php if ($thisPage=="menu"){ echo "active"; }?>'>
                        <i class="fa fa-bars nav-icon"></i>
                        <p>Main Menu</p>
                     </a>
                  </li>
                  <li class="nav-item">
                     <a href="heading.php" class='nav-link <?php if ($thisPage=="heading" ){ echo "active"; }?>'>
                        <i class="fas fa-heading nav-icon"></i>
                        <p>Heading</p>
                     </a>
                  </li>
                  
               </ul>
            </li>
            <li class="nav-item has-treeview">
               <a href="aboutus.php" class='nav-link <?php if ($thisPage=="about us"){ echo "active"; }?>'>
                  <i class="nav-icon fas fa-info"></i>
                  <p>
                     About
                  </p>
               </a>
            </li>

            <li class="nav-item has-treeview">
               <a href="gallery.php" class='nav-link <?php if ($thisPage=="gallery"){ echo "active"; }?>'>
                  <i class="nav-icon fas fa-image"></i>
                  <p>
                     Gallery
                  </p>
               </a>
            </li>
            <li class="nav-item has-treeview">
               <a href="team.php" class='nav-link <?php if ($thisPage=="team"){ echo "active"; }?>'>
                  <i class="nav-icon fas fa-users"></i>
                  <p>
                     Our Team
                  </p>
               </a>
            </li>
            <li class="nav-item has-treeview">
               <a href="contactus.php" class='nav-link <?php if ($thisPage=="contact us"){ echo "active"; }?>'>
                  <i class="nav-icon fas fa-mobile"></i>
                  <p>
                     Contact
                  </p>
               </a>
            </li>
            <li class="nav-item has-treeview">
               <a href="inbox.php" class='nav-link <?php if ($thisPage=="inbox" || $thisPage=="sent" || $thisPage=="drafts" || $thisPage=="compose" || $thisPage=="tarsh" || $thisPage=="read" || $thisPage=="subscription"){ echo "active"; }?>'>
                  <i class="nav-icon fa fa-envelope"></i>
                  <p>
                     Mail Box
                  </p>
               </a>
            </li>
            <li class="nav-item has-treeview">
               <a href="sendbulk.php" class='nav-link <?php if ($thisPage=="Send Bulk Message"){ echo "active"; }?>'>
                  <i class="nav-icon fa fa-mail-bulk"></i>
                  <p>
                     Bulk Messages
                  </p>
               </a>
            </li>
            <li class="nav-item has-treeview">
               <a href="socialLink.php" class='nav-link <?php if ($thisPage=="social link"){ echo "active"; }?>'>
                  <i class="nav-icon fa fa-hashtag"></i>
                  <p>
                     Social Links
                  </p>
               </a>
            </li>
            <li class="nav-item">
               <a href="insurer.php" class="nav-link  <?php if ($thisPage=="insurer"){ echo "active"; }?>">
                  <i class="fa fa-building nav-icon"></i>
                  <p>Insurer </p>
               </a>
            </li>
            <li class="nav-item">
               <a href="testimonial.php" class="nav-link  <?php if ($thisPage=="testimonial"){ echo "active"; }?>">
                  <i class="fa fa-quote-left nav-icon"></i>
                  <p>Testimonial </p>
               </a>
            </li>
            <li class="nav-item has-treeview">
               <a href="stats.php" class='nav-link <?php if ($thisPage=="records"){ echo "active"; }?>'>
                  <i class="nav-icon far fa-star"></i>
                  <p>
                     Records
                  </p>
               </a>
            </li>
            <li class="nav-item has-treeview">
               <a href="#" class='nav-link <?php if ($thisPage=="update account" || $thisPage=="update password"){ echo "active"; }?>'>
                  <i class="nav-icon fas fa-cogs"></i>
                  <p>
                     Setting
                     <i class="fas fa-angle-left right"></i>
                     <span class="badge badge-info right">2</span>
                  </p>
               </a>
               <ul class="nav nav-treeview">
                  <li class="nav-item">
                     <a href="profile.php" class='nav-link <?php if ($thisPage=="profile"){ echo "active"; }?>'>
                        <i class="fa fa-user nav-icon"></i>
                        <p>Update Account</p>
                     </a>
                  </li>
                  
                  <li class="nav-item">
                     <a href="logout.php" class="nav-link">
                        <i class="fa fa-power-off nav-icon"></i>
                        <p>Logout </p>
                     </a>
                  </li>
               </ul>
            </li>
         </ul>
      </nav>
      <!-- /.sidebar-menu -->
   </div>
   <!-- /.sidebar -->
</aside>