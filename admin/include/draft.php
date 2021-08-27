<?php
  
  if(!file_exists("../db.php")) 
  {
    require_once("../../db.php");
  }
  else 
  {
    require_once("../db.php");
  }

  $sql = "SELECT * FROM draft";
  $result = $conn->query($sql);
  $arr_data = [];
  if ($result->num_rows > 0) 
  {
  $arr_data = $result->fetch_all(MYSQLI_ASSOC);
  }
?>
<?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
<tr>
    <td>
        <div class="icheck-primary">
        <input type="checkbox" name="checkdel[]" value="<?php echo $data['dId'] ?>" id="check1">
        <label for="check1"></label>
        </div>
    </td>

    <td class="mailbox-name">
        <a href="composeDraft.php?edit=<?php echo $data['dId'] ?>"><?php echo $data['dEmail'] ?></a>
    </td>

    <td class="mailbox-subject">
        <b><?php echo $data['dSubject'] ?></b> 
    </td>

    
    <td class="mailbox-date">
      <?php 
        if(!file_exists("get_time.php")) 
        {
            include("include/get_time.php");
        }

        else 
        {
            include("get_time.php");
        }
      ?>        
    </td>
</tr>
<?php }} ?>