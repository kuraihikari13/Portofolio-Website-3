<?php

	header("Content-Type: application/json; charset=utf8");

	include "connect.php";

	$array = array();

	$query1 = mysqli_query($con, "SELECT name, stock, sold FROM product_details, product_stock WHERE product_details.product_id = product_stock.product_id");

	while($cek1 = mysqli_fetch_assoc($query1)){
		$array[] = $cek1;
	}

	echo json_encode($array);

?>