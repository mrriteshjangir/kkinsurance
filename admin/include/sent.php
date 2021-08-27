<?php
  $sql = "SELECT * FROM sent ORDER BY sId DESC";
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
      <input type="checkbox" name="checkdel[]" value="<?php echo $data['sId'] ?>" id="check1">
      <label for="check1"></label>
    </div>
  </td>
  <td class="mailbox-name">
    <a href="read-sent.php?edit=<?php echo $data['sId'] ?>&file=<?php echo $data['sAttach'] ?>"><?php echo $data['sEmail'] ?></a>
  </td>
  <td class="mailbox-subject">
    <b><?php echo $data['sSubject'] ?></b> 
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