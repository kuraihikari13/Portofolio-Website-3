<?php

	session_start();

	include "connect.php";
	
	$id = $_GET['id'];
	$userid = $_SESSION['id'];

	$delete = mysqli_query($con, "DELETE FROM cart WHERE product_id = '".$id."' AND user_id = '".$userid."'");

	if($delete)
		header("location:cart.php");

?>