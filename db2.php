<?php
	date_default_timezone_set('Asia/Kolkata');
	
    $servername = getenv('DB_HOST');
    $username = getenv('DB_USER');
    $password = getenv('DB_PASSWORD');
    $dbname = getenv('DB_NAME');

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) 
    {
        die("Connection failed: " . $conn->connect_error);
    }
    
    session_start();

    $query = mysqli_query($conn,"SELECT AVG(rating) as AVGRATE from rate");
    $row = mysqli_fetch_array($query);
    $AVGRATE=$row['AVGRATE'];

    $query = mysqli_query($conn,"SELECT count(rating) as Total from rate");
    $row = mysqli_fetch_array($query);
    $Total=$row['Total'];

    $query = mysqli_query($conn,"SELECT count(review) as Totalreview from  rate");
    $row = mysqli_fetch_array($query);
    $Total_review=$row['Totalreview'];

    $rating = mysqli_query($conn,"SELECT count(*) as Total,rating from rate group by rating order by rating desc");

?>
