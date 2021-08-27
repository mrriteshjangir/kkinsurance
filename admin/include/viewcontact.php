<div class="card card-primary card-outline">
    <div class="card-header">
        <h3 class="card-title">Contact List</h3>
    </div>
    <div class="card-body">
        <table id="example1" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Sr. No.</th>
                    <th>Name</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Edit</th>
                    <th>Delete</th>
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
                    <td><?php echo $data['cName']; ?></td>
                    <td><?php echo $data['cMobile']; ?></td>
                    <td><?php echo $data['cEmail']; ?></td>   
                    <td>
                        <button class="btn btn-info btn-sm" type="button" >
                            <a href="editcontacts.php?edit=<?php echo $data['cId']; ?>" onclick="return confirm('Do you want to Edit this Record?');">
                                <i class="fa fa-edit text-light" aria-hidden="true"></i>
                            </a>
                        </button>
                    </td>
                    <td>
                        <button class="delete btn btn-danger"
                            id="del_<?php echo $data['cId']; ?>"
                            data-id="<?php echo $data['cId']; ?>">
                            <i class="fa fa-trash" aria-hidden="true"></i>
                        </button>
                    </td>
                    <?php $sr++ ?>
                </tr>
                <?php }} ?>
            </tbody>
        </table>
    </div>
    <!-- /.card-body -->
</div>