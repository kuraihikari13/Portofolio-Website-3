<?php

	$file1 = "../../eshop/user_cred.json";
	$usercred1 = file_get_contents($file1);
	$userdata1 = json_decode($usercred1, true);

	$file2 = "../../eshop/buy_cred.json";
	$usercred2 = file_get_contents($file2);
	$userdata2 = json_decode($usercred2, true);

	include "connect.php";

	$name = '';
	$email = '';
	$phone = '';
	$address = '';
	$postal = '';
	$delivery = '';
	$transfer = '';
	$nama_file = '';

	$userid = $_GET['id'];
	$date = date('Y-m-d');
	$time = date('H:i:s');

	foreach($userdata1 as $row){
		if($row['user_id'] == $userid){
			$name = $row["name"];
			$email = $row["email"];
			$phone = $row["phone"];
			$address = $row["address"];
			$postal = $row["postal"];
			$delivery = $row["delivery"];
			$transfer = $row["transfer"];
		}
	}

	foreach($userdata2 as $row){
		if($row['user_id'] == $userid){
			
		}
	}

	$cart_copy = mysqli_query($con, "SELECT * FROM cart WHERE user_id = '$userid'");

	mysqli_query($con, "INSERT INTO product_sales (user_id, buy_date, buy_time) VALUES ('$userid', '$date', '$time')");

	$cart_buy = mysqli_query($con, "SELECT sales_id FROM product_sales WHERE user_id = '$userid'");

	$stock_check = mysqli_query($con, "SELECT * FROM product_stock");

	while($buy_id = $cart_buy->fetch_array()){
			$last_id = $buy_id['sales_id'];
	}
	
	while($copy = $cart_copy->fetch_array()){
		while($stocker = $stock_check->fetch_array()){
			if($copy['product_id'] == $stocker["product_id"])
			{
				$a = $stocker["stock"] - $copy['quantity'];
				$b = $stocker["sold"] + $copy['quantity'];
				mysqli_query($con, "UPDATE product_stock SET stock = '".$a."', sold = '".$b."' WHERE product_id = '".$stocker["product_id"]."'");
			}
		}
			
		mysqli_query($con, "INSERT INTO sales_details VALUES ('".$last_id."', '".$copy['product_id']."', '".$copy['quantity']."')");
	}

	mysqli_query($con, "INSERT INTO buy_details VALUES ('$last_id', '$name', '$email', '$phone', '$address', '$postal', '$delivery')");
		
	mysqli_query($con, "INSERT INTO payment_details VALUES ('$last_id', '1', '$transfer', '$nama_file')");
	
	mysqli_query($con, "DELETE FROM cart WHERE user_id = '$userid'");
			
			foreach($userdata1 as $key => $d){
				if($d['user_id'] == $userid){
					array_splice($userdata1, $key, 1);
				}
			}
		
		$jsonfile1 = json_encode($userdata1, JSON_PRETTY_PRINT);
		
		$usercred1 = file_put_contents($file1, $jsonfile1);

			foreach($userdata2 as $key => $d){
				if($d['user_id'] == $userid){
					array_splice($userdata2, $key, 1);
				}
			}
		
		$jsonfile2 = json_encode($userdata2, JSON_PRETTY_PRINT);
		
		$usercred2 = file_put_contents($file2, $jsonfile2);	

		header("location:daftar_konfirmasi.php");
			
			

	

?>