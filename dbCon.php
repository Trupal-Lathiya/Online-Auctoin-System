<?php
date_default_timezone_set('Asia/Kolkata');
function connection($setup=false){
	if($setup){	
	$con=new mysqli("localhost", "root", "");

	}else{
		$con=new mysqli("localhost", "root", "","project");
	}
	return($con);	
}
?>

