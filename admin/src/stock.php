<?php

	include "connect.php";

	$id = $_POST["id"];
	$stock = $_POST["stock"];
	$date = date("Y-m-d H:i:s");

	$query = mysqli_query($con, "SELECT stock FROM product_stock WHERE product_id = '$id'");

	$a = 0;
	$b = 0;
	$c = (int)$stock;

	while($row = $query->fetch_array()){
		$a = $row['stock'];
		$b = $a + $c;
	}

	
	$cek = mysqli_query($con, "UPDATE product_stock SET stock = '".$b."', update_date = '".$date."' WHERE product_id = '".$id."'");

	if($cek)
		header("location:index.php");

?>