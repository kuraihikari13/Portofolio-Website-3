<?php
  session_start();
	if(empty($_SESSION['id'])){
		header('location:../loginadmin.php?msg=belum_login');
	}
?>