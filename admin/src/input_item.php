<?php

	include "connect.php";

	$name = $_POST["name"];
	$type = $_POST["type"];
	$price = $_POST["price"];
	$stock = $_POST["stock"];
	$date = date('Y-m-d H:i:s');
	
	$nama_file = $_FILES['images']['name'];
	$tipe_file = $_FILES['images']['type'];
	$tmp_file = $_FILES['images']['tmp_name'];

	$type_id = mysqli_query($con, "SELECT type_id FROM product_type WHERE name = '$type'");

	if($type_id)
		$id = mysqli_fetch_array($type_id);

	$path = "img/".$nama_file;

	if($tipe_file == "image/jpeg" || $tipe_file == "image/png"){
		if(move_uploaded_file($tmp_file, $path)){
			mysqli_query($con, "INSERT INTO product_details(name, type_id, price, images) VALUES('".$name."','".$id['type_id']."','".$price."', '".$nama_file."')");
			
			$query = mysqli_query($con, "SELECT product_id FROM product_details WHERE name = '$name'");
			if($query){
				$product_id = mysqli_fetch_array($query);
				mysqli_query($con, "INSERT INTO product_stock VALUES ('".$product_id['product_id']."','".$stock."', '0', '".$date."')");
			}
			
			header("location:daftar_barang.php");
			
			} else {
				echo "Maaf, Terjadi kesalahan saat mencoba untuk menyimpan data ke database.";
        		echo "<br><a href='daftar_barang.php'>Kembali Ke Form</a>";
			}
	} else {
			echo "Maaf, Tipe gambar yang diupload harus JPG / JPEG / PNG.";
  			echo "<br><a href='daftar_barang.php'>Kembali Ke Form</a>";
		}
			
?>