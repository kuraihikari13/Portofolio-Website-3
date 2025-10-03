<?php

	session_start();

  	include "connect.php";

  	$email = $_POST["email"];
  	$pwd = $_POST["pass"];
	
	$login = mysqli_query($con, "SELECT * FROM user_login WHERE email = '$email' AND password ='$pwd'");
	$check = mysqli_num_rows($login);
  	
	if($check > 0)
	{
		
		$row = mysqli_fetch_array($login);
		
		$_SESSION["id"] = $row["user_id"];
		$_SESSION["name"] = $row["name"];
		$_SESSION["email"] = $row["email"];

		setcookie("email", $email, time()+3600);
		setcookie("password", $pwd, time()+3600);

		header("location:index.php");
	}
	else
	{
		header("location:login.php");
	}
  
?>
