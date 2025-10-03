<?php

	$file = "buy_cred.json";
	$usercred = file_get_contents($file);
	$userdata = json_decode($usercred, true);

	$buy_chk = 0;

	$userid = $_SESSION['id'];

	include "connect.php";

	foreach($userdata as $key => $d){
		if($d['user_id'] === $userid){
			$buy_chk = 1;
		}
	}

?>