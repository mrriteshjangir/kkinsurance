<div class="col-lg-4">
    <div class="abt-block mb-lg-0 mb-5">
        <div class="serv_abs  serv_bottom">
            <i class="fas fa-car"></i>
        </div>
        <h3><a data-toggle="collapse" href="#general" role="button" aria-expanded="false" aria-controls="general">general insurance</a></h3>
        <div class="collapse" id="general">
            <hr style="height:2px;border-width:0;color:goldenrod;background-color:goldenrod">
            <ol class="list-group list-group-flush">
<?php
    $sr=1;
    $s=1;
    $sql = "SELECT * FROM generalinsurance";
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
            $pizza  =$data['gSub'];
            $pieces = explode(",", $pizza);
?>

<?php
    if($pieces[0]=="NON")
    {
?>
                <li class="list-group-item">
                    <p onclick="showDetails('<?php echo $data["gMain"]; ?>')" data-toggle="modal" data-target="#planModal">
                        <?php echo $sr.'. '.ucfirst($data['gMain']); ?>
                    </p>
                </li>
<?php
    }
    else
    {
?>
                <li class="list-group-item">
                    <a data-toggle="collapse" class="arow" style="color:goldenrod" href="#invest<?php echo $sr; ?>" role="button" aria-expanded="false" aria-controls="invest<?php echo $sr; ?>">
                        <?php echo $sr.'. '. ucfirst($data['gMain']); ?>
                        <i class="fas fa-angle-left right" style="font-size:16px;line-height: 0px;">
                            
                        </i>
                    </a>
                </li>
                <div class="collapse" id="invest<?php echo $sr; ?>">
                    <hr style="height:1px;border-width:0;color:goldenrod;background-color:goldenrod;margin-left:25px">
                    <ol class="list-group list-group-flush" style="margin-left:25px">
<?php
        foreach($pieces as $i =>$key) 
        {
?>
                        <li class="list-group-item" ><p onclick="showDetails('<?php echo $key; ?>')" data-toggle="modal" data-target="#planModal"><?php echo $sr.'.'.$s.'. '.$key; ?></p></li>
<?php
            $s++;
        }
?>
                    </ol>
                </div>
<?php

    }
?>
            
<?php $sr++; $s=1; }} ?>
            </ol>
        </div>
    </div>
</div>