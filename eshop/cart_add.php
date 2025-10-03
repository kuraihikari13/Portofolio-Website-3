<?php
	
	include "connect.php";

	$product = $_POST['product'];
	$user = $_POST['user'];
	$quantity = $_POST['quant'];

	echo "product:".$product;
	echo "user:".$user;
	echo "quantity:".$quantity;

	mysqli_query($con, "INSERT INTO cart(user_id, product_id, quantity) VALUES ('".$user."', '".$product."', '".$quantity."')");

	header("location:index.php");

?>