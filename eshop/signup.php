<?php

	include "connect.php";

	$name = $_POST["name"];
	$email = $_POST["email"];
	$pass = $_POST["pass"];

	mysqli_query($con, "INSERT INTO user_login (name, email, password) VALUES ('".$name."', '".$email."', '".$pass."')");

	header("location:login.php");

?>