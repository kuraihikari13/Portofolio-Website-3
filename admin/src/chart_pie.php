<?php

	header("Content-Type: application/json; charset=utf8");

	include "connect.php";

	$array = array();

	$query1 = mysqli_query($con, "SELECT name, sold, price FROM product_details, product_stock, sales_details, product_sales WHERE product_sales.sales_id = sales_details.sales_id AND sales_details.product_id = product_details.product_id AND product_stock.product_id = product_details.product_id");

	while($cek1 = mysqli_fetch_assoc($query1)){
		$array[] = $cek1;
	}

	echo json_encode($array);

?>