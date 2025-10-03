<?php
	
	$file = "../../eshop/buy_cred.json";
	$usercred = file_get_contents($file);
	$userdata = json_decode($usercred, true);

	$id = $_GET['id'];

	foreach($userdata as $key => $d){
		if($d['user_id'] == $id){
			array_splice($userdata, $key, 1);
			}
	}

	$jsonfile = json_encode($userdata, JSON_PRETTY_PRINT);
	$usercred = file_put_contents($file, $jsonfile);

	header("location:daftar_konfirmasi.php");

?>