<?php
	include "connect.php";

	$type = $_POST["type"];

	mysqli_query($con, "INSERT INTO product_type VALUES ('', '$type')");

	header("location:daftar_barang.php");
	
?>