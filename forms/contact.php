<?php
  $to      = 'rezhap7890@gmail.com';
  $subject = $_POST['subject'];
  $message = $_POST['message'];
  $headers = array(
      'From' => $_POST['email'],
      'Reply-To' => $_POST['email'],
      'X-Mailer' => 'PHP/' . phpversion()
  );

  mail($to, $subject, $message, $headers);
?>