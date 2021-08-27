<?php
  require_once("../../db.php");

  $q = $_GET['q'];
  
  if($q=="Life Insurance")
  {
    $sql = "SELECT * FROM lifeinsurance";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) 
    {
      while($row = $result->fetch_assoc()) 
      {
        if($row['lSub']=='NON')
        {
          echo "<option value='" .$row['lMain'] ."'>" .$row['lMain'] ."</option>" ;
        }
        else
        {
          $pizza  =$row['lSub'];
          $pieces = explode(",", $pizza);
          foreach($pieces as $i =>$key) 
          {
            echo "<option value='" .$key."'>" .$key ."</option>" ;
          }
        }
      }
    }
  }
  elseif($q=="Health Insurance")
  {
    $sql = "SELECT * FROM healthinsurance";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) 
    {
      while($row = $result->fetch_assoc()) 
      {
        if($row['hSub']=='NON')
        {
          echo "<option value='" .$row['hMain'] ."'>" .$row['hMain'] ."</option>" ;
        }
        else
        {
          $pizza  =$row['hSub'];
          $pieces = explode(",", $pizza);
          foreach($pieces as $i =>$key) 
          {
            echo "<option value='" .$key."'>" .$key ."</option>" ;
          }
        }
      }
    }
  }
  elseif($q=="General Insurance")
  {
    $sql = "SELECT * FROM generalinsurance";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) 
    {
      while($row = $result->fetch_assoc()) 
      {
        if($row['gSub']=='NON')
        {
          echo "<option value='" .$row['gMain'] ."'>" .$row['gMain'] ."</option>" ;
        }
        else
        {
          $pizza  =$row['gSub'];
          $pieces = explode(",", $pizza);
          foreach($pieces as $i =>$key) 
          {
            echo "<option value='" .$key."'>" .$key ."</option>" ;
          }
        }
      }
    }
  }
?>