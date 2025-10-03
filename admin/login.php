<?php

	session_start();

  	include "src/connect.php";

  	$email = $_POST["email"];
  	$pwd = $_POST["password"];
	
	$login = mysqli_query($con, "SELECT * FROM admin_login WHERE email = '$email' AND password ='$pwd'");
	$check = mysqli_num_rows($login);
  	
	if($check > 0)
	{
		
		$row = mysqli_fetch_array($login);
		
		$_SESSION["id"] = $row["admin_id"];
		$_SESSION["name"] = $row["name"];
		$_SESSION["email"] = $row["email"];

		setcookie("email", $email, time()+3600);
		setcookie("password", $pwd, time()+3600);

		header("location:src/index.php");
	}
	else
	{
		header("location:loginadmin.php?msg=gagal");
	}
  
?>
