<div class="card card-primary card-outline">
  <div class="card-header">
    <h3 class="card-title">Mobile Contact List</h3>
  </div>
  <div class="card-body p-2">
    <div class="mailbox-controls">
      <div class="float-right mt-1">
        <button type="button" class="btn btn-default btn-sm checkbox-toggle1">
            <i class="far fa-square"></i>
        </button>
      </div>
    </div>
    <table id="example4" class="table table-bordered table-hover mailbox-messages m-box">
      <thead>
        <tr>
          <th>Sr. No.</th>
          <th>Select</th>
          <th>Name</th>
          <th>Mobile</th>
          <th>Added On</tr>
        </tr>
      </thead>
      <tbody>
        <?php
          $sr=1;
          $sql = "SELECT * FROM contacts ORDER BY cId DESC";
          $result = $conn->query($sql);
          $arr_data = [];
          if ($result->num_rows > 0) 
          {
              $arr_data = $result->fetch_all(MYSQLI_ASSOC);
          }
        ?>
        <?php if(!empty($arr_data)) { foreach($arr_data as $data) { ?>
        <tr>
          <td><?php echo $sr; ?></td>
          <td>
            <div class="icheck-primary">
              <input type="checkbox" class="chkbx1" name="checkem1" value="<?php echo $data['cMobile'] ?>" id="check">
              <label for="check"></label>
            </div>
          </td>
          <td><?php echo $data['cName']; ?></td>
          <td><?php echo $data['cMobile']; ?></td>
          <td>
            <?php
              $phpdate = strtotime($data['receivedOn']);
              $mysqldate = date( 'jS F Y', $phpdate );

              echo $mysqldate;
            ?>
          </td>
          <?php $sr++ ?>
        </tr>
        <?php }} ?>
      </tbody>
    </table>
  </div>
</div>