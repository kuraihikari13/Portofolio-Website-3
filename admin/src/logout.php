<?php
  session_start();
  session_destroy();

  $email = $_COOKIE['email'];
  $password = $_COOKIE['password'];
  //menghilangkan cookies yang telah didaftar
  setcookie("email", "", time()-3600);
  setcookie("password", "", time()-3600);

  header('location:../loginadmin.php?msg=logout');
?>
