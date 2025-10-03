<?php

	include "connect.php";

	$product_id = $_POST["id"];
	$name = $_POST["name"];
	$type = $_POST["type"];
	$price = $_POST["price"];
	$stock = $_POST["stock"];
	$date = date('Y-m-d H:i:s');
	$img = $_POST["img"];
	
	$nama_file = $_FILES['images']['name'];
	$tipe_file = $_FILES['images']['type'];
	$tmp_file = $_FILES['images']['tmp_name'];

	$type_id = mysqli_query($con, "SELECT type_id FROM product_type WHERE name = '$type'");
	$id = mysqli_fetch_array($type_id);

	$path = "img/".$nama_file;

	$detail = mysqli_query($con, "SELECT * FROM product_details WHERE product_id = '$product_id'");
	$images = mysqli_fetch_array($detail);

	$stock_detail = mysqli_query($con, "SELECT stock FROM product_stock WHERE product_id = '$product_id'");
	$stock_check = mysqli_fetch_array($stock_detail);
		
	if($stock != $stock_check['stock']){
		mysqli_query($con, "UPDATE product_stock SET stock = '".$stock."', update_date = '".$date."' WHERE   product_id = '".$product_id."'");
	}

	if($nama_file == ''){
		mysqli_query($con, "UPDATE product_details SET name = '".$name."', type_id = '".$id['type_id']."', price = '".$price."', images = '".$img."' WHERE product_id = '".$product_id."'");
		header("location:daftar_barang.php");

	} else {

	if($tipe_file == "image/jpeg" || $tipe_file == "image/png"){
		if(move_uploaded_file($tmp_file, $path)){
			mysqli_query($con, "UPDATE product_details SET name = '".$name."', type_id = '".$id['type_id']."', price = '".$price."', images = '".$nama_file."' WHERE product_id = '".$product_id."'");
			
			header("location:daftar_barang.php");
			
			} else {
				echo "Maaf, Terjadi kesalahan saat mencoba untuk menyimpan data ke database.";
        		echo "<br><a href='daftar_barang.php'>Kembali Ke Form</a>";
			}
	} else {
			echo "Maaf, Tipe gambar yang diupload harus JPG / JPEG / PNG.";
  			echo "<br><a href='daftar_barang.php'>Kembali Ke Form</a>";
		}
	}
			
?>