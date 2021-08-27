<?php
  
  if(!file_exists("../db.php")) 
  {
    require_once("../../db.php");
  }
  else 
  {
    require_once("../db.php");
  }

  $sql = "SELECT * FROM mail WHERE mTrash=0 ORDER BY mId DESC";
  $result = $conn->query($sql);
  $arr_data = [];
  if ($result->num_rows > 0) 
  {
  $arr_data = $result->fetch_all(MYSQLI_ASSOC);
  }
?>
<?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
<tr style="<?php if($data['mSeen']==0){echo 'background-color: rgba(0,0,0,.05)';} ?>">
    <td>
        <div class="icheck-primary">
        <input type="checkbox" name="checkdel[]" value="<?php echo $data['mId'] ?>" id="check1">
        <label for="check1"></label>
        </div>
    </td>

    <td class="mailbox-name">
        <a href="read-mail.php?edit=<?php echo $data['mId'] ?>"><?php echo $data['mName'] ?></a>
    </td>

    <td class="mailbox-subject">
        <b><?php echo $data['mSubject'] ?></b> 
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