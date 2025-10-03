<?php

	include "connect.php";
	
	$id = $_POST['id'];
	
	$query = mysqli_query($con, "SELECT * FROM product_details WHERE type_id = '$id'");
	
	while($row = $query->fetch_array()){
		mysqli_query($con, "DELETE FROM sales_details WHERE product_id = '".$row['product_id']."'");
		mysqli_query($con, "DELETE FROM product_details WHERE product_id = '".$row['product_id']."'");
		mysqli_query($con, "DELETE FROM product_stock WHERE product_id = '".$row['product_id']."'");
		mysqli_query($con, "DELETE FROM cart WHERE product_id = '".$row['product_id']."'");
	}

	$delete = mysqli_query($con, "DELETE FROM product_type WHERE type_id = '$id'");

	if($delete)
		header("location:daftar_barang.php");

?>