<?php

	$file = "user_cred.json";
	$usercred = file_get_contents($file);
	$userdata = json_decode($usercred, true);

	$check = 0;

	$userid = $_SESSION['id'];

	include "connect.php";

	foreach($userdata as $key => $d){
		if($d['user_id'] === $userid){
			$check = 1;
		}
	}

	$jsonfile = json_encode($userdata, JSON_PRETTY_PRINT);
	$usercred = file_put_contents($file, $jsonfile);

?>