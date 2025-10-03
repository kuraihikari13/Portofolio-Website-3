<?php

	session_start();

	include "connect.php";

	$a = count($_POST['id']);
	$user = $_SESSION['id'];
	

	for($b = 0; $b < $a; $b++){
		$product_id = $_POST['id'][$b];
		$quant = $_POST['quant'][$b];
		mysqli_query($con, "UPDATE cart SET quantity = '".$quant."' WHERE product_id = '".$product_id."' AND user_id = '".$user."'");
	}

	header("location:cart.php");

?>