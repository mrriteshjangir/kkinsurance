<?php
  if(!file_exists("PHPMailer/PHPMailerAutoload.php")) 
  {
    require "admin/PHPMailer/PHPMailerAutoload.php";
  }
  
  else 
  {
    require "PHPMailer/PHPMailerAutoload.php";
  }
  
  
  function smtpmailer($to, $from, $from_name, $subject, $body)
  {
    $from_n="KK Insurance Services";

    $mail = new PHPMailer();
    $mail->IsSMTP();
    $mail->SMTPAuth = true; 

    $mail->SMTPSecure = 'ssl'; 
    $mail->Host = 'smtpout.secureserver.net';
    $mail->Port = 465;
    $mail->Username = 'key@kkinsuranceservices.com';
    $mail->Password = getenv('SMTP_PASSWORD');   

    $mail->IsHTML(true);
    $mail->From="key@kkinsuranceservices.com";
    $mail->FromName=$from_n;
    $mail->Sender=$from;
    $mail->AddReplyTo($from, $from_n);
    $mail->Subject = $subject;
    $mail->Body = $body;
    $mail->AddAddress($to);
    if(!$mail->Send())
    {
      $error =0;
      return $error; 
    }
    else 
    {
      $error = 1;  
      return $error;
    }
  }
  function attchmailer($to, $from, $from_name, $subject, $body,$path)
  {
    $from_n="KK Insurance Services";
    
    $mail = new PHPMailer();
    $mail->IsSMTP();
    $mail->SMTPAuth = true; 

    $mail->SMTPSecure = 'ssl'; 
    $mail->Host = 'smtpout.secureserver.net';
    $mail->Port = 465;
    $mail->Username = 'key@kkinsuranceservices.com';
    $mail->Password = getenv('SMTP_PASSWORD'); 
  
    if($path!="")
    {
      $pieces = explode(",", $path);
      foreach($pieces as $i =>$key) 
      {
        $mail->AddAttachment($key);
      }
    }
  
    $mail->IsHTML(true);
    $mail->From="key@kkinsuranceservices.com";
    $mail->FromName=$from_n;
    $mail->Sender=$from;
    $mail->AddReplyTo($from, $from_n);
    $mail->Subject = $subject;
    $mail->Body = $body;
    $mail->AddAddress($to);
    if(!$mail->Send())
    {
      $error =0;
      return $error; 
    }
    else 
    {
      $error = 1;  
      return $error;
    }
  }
?>