<?php

	$file = "user_cred.json";
	$usercred = file_get_contents($file);
	$userdata = json_decode($usercred, true);

	include "connect.php";

	$name = $_POST["name"];
	$email = $_POST["email"];
	$phone = $_POST["phone"];
	$address = $_POST["address"];
	$postal = $_POST["post"];
	$delivery = $_POST["delivery"];

	$payment = $_POST["bayar"];
	$transfer = $_POST["transfer"];

	$userid = $_POST["userid"];
	$date = date('Y-m-d');
	$time = date('H:i:s');

	if($payment == "cod"){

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
		
	mysqli_query($con, "INSERT INTO payment_details VALUES ('$last_id', '0', '0', '')");
	
	mysqli_query($con, "DELETE FROM cart WHERE user_id = '$userid'");

	header("location:user.php?get=berhasil");
	
	} else if ($payment == "transfer"){
		$userdata [] = array(
			'user_id' => $userid,
			'name' => $name,
			'email' => $email,
			'phone' => $phone,
			'address' => $address,
			'postal' => $postal,
			'delivery' => $delivery,
			'transfer' => $transfer
		);
		
		$jsonfile = json_encode($userdata, JSON_PRETTY_PRINT);
		
		$usercred = file_put_contents($file, $jsonfile);
		
		header("location:user.php?get=konfirmasi");
	}

?>