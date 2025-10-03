<?php

	include "connect.php";
	
	$id = $_GET['id'];

	$delete = mysqli_query($con, "DELETE FROM product_details WHERE product_id = '$id'");

	if($delete)
		header("location:daftar_barang.php");

?>