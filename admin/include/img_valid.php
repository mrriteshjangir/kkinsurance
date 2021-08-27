<?php
    $target_dir = "img/" . $thisPage . "/";
    $target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
    
    // Check if image file is a actual image or fake image
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if($check == false) 
    {
        $img_error="File is not an image.";
    }
    
    // Check if file already exists
    if (file_exists($target_file)) 
    {
        $img_error="Sorry, file already exists.";
    }
    
    // Check file size
    if ($_FILES["fileToUpload"]["size"] > 2000000)
    {
        $img_error="Sorry, your file is too large.Only Max 2MB Allowed";
    }
    
    // Allow certain file formats
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
    && $imageFileType != "gif" ) 
    {
        $img_error="Sorry, only JPG, JPEG, PNG & GIF files are allowed.";
    }
    
    // Check if $uploadOk is set to 0 by an error
?>