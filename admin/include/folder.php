        <div class="card">      
            <div class="card-header">
              <h3 class="card-title">Folders</h3>

              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
                </button>
              </div>
            </div>
            <div class="card-body p-0">
              <ul class="nav nav-pills flex-column">
                <li class='nav-item'>
                  <a href="inbox.php" class="nav-link <?php if ($thisPage=="inbox"){ echo " act"; }?>">
                    <i class="fas fa-inbox"></i> Inbox
                    <span class="badge bg-primary float-right"><?php echo $_SESSION['all']; ?></span>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href="sent.php" class="nav-link <?php if ($thisPage=="sent"){ echo " act"; }?>">
                    <i class="far fa-paper-plane"></i> Sent <span class="badge bg-success float-right"><?php echo $_SESSION['sent']; ?></span>
                  </a>
                </li>
                <li class='nav-item'>
                  <a href="drafts.php" class="nav-link <?php if ($thisPage=="drafts"){ echo " act"; }?>">
                    <i class="far fa-file-alt"></i> Drafts <span class="badge bg-warning float-right"><?php echo $_SESSION['draft']; ?></span>
                  </a>
                </li>
                
                <li class='nav-item'>
                  <a href="trash.php" class="nav-link <?php if ($thisPage=="trash"){ echo " act"; }?>">
                    <i class="far fa-trash-alt"></i> Trash 
                    <span class="badge bg-danger float-right"><?php echo $_SESSION['trash']; ?></span>
                  </a>
                </li>
              </ul>
            </div>
            <!-- /.card-body -->
          </div>