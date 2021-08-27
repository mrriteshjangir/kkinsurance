<?php       
   $sql = "SELECT * FROM sociallink";
   $result = $conn->query($sql);
   $arr_data = [];
   if ($result->num_rows > 0) 
   {
       $arr_data = $result->fetch_all(MYSQLI_ASSOC);
   }
   ?>
<?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
<li>
   <a href="<?php echo $data['sLink']; ?>" target="_blank">
   <span class="fab fa-<?php echo $data['sTitle']; ?> icon_<?php echo $data['sTitle'];  ?>"></span>
   </a>
</li>
<?php }} ?>