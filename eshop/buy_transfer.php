<?php

	$file = "user_cred.json";
	$usercred = file_get_contents($file);
	$userdata = json_decode($usercred, true);

	include "connect.php";

	$name = '';
	$email = '';
	$phone = '';
	$address = '';
	$postal = '';
	$delivery = '';
	$transfer = '';

	$userid = $_POST['userid'];
	$date = date('Y-m-d');
	$time = date('H:i:s');

	foreach($userdata as $row){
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

	$nama_file = $_FILES['image']['name'];
	$tipe_file = $_FILES['image']['type'];
	$tmp_file = $_FILES['image']['tmp_name'];

	$type_id = mysqli_query($con, "SELECT type_id FROM product_type WHERE name = '$type'");

	if($type_id)
		$id = mysqli_fetch_array($type_id);

	$path = "../admin/src/img_transfer/".$nama_file;

	if($tipe_file == "image/jpeg" || $tipe_file == "image/png"){
		if(move_uploaded_file($tmp_file, $path)){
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
			
			foreach($userdata as $key => $d){
				if($d['user_id'] == $userid){
					array_splice($userdata, $key, 1);
				}
			}
			$jsonfile = json_encode($userdata, JSON_PRETTY_PRINT);
		
		$usercred = file_put_contents($file, $jsonfile);

	header("location:user.php?get=berhasil");
			
			} else {
				header("location:user.php?get=error");
			}
	} else {
			header("location:user.php?get=foto");
		}
			

	

?>