<?php

	$file = "buy_cred.json";
	$usercred = file_get_contents($file);
	$userdata = json_decode($usercred, true);

	include "connect.php";

	$userid = $_POST['userid'];

	$nama_file = $_FILES['image']['name'];
	$tipe_file = $_FILES['image']['type'];
	$tmp_file = $_FILES['image']['tmp_name'];

	$path = "../admin/src/img_transfer/".$nama_file;

	if($tipe_file == "image/jpeg" || $tipe_file == "image/png"){
		if(move_uploaded_file($tmp_file, $path)){
	
			$userdata [] = array(
				'user_id' => $userid,
				'images' => $nama_file
			);
			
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