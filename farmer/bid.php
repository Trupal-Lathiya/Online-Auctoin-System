  <?php
 
include("../dbCon.php");
		$con=connection();
 if (session_status() == PHP_SESSION_NONE) {
    session_start();
	}

if(isset($_GET["id"])){
	$cropID=$_GET["id"];


$price=$_GET["bidprice"];
 $insertSQL=false;
 
$userid=$_SESSION["userid"];
date_default_timezone_set("Asia/Kolkata");
$nowtime=date("Y-m-d H:i:s");

$sql2="SELECT ID FROM `bidder` WHERE userID= '$userid' AND cropID='$cropID'";
	$result2 = $con->query( $sql2 );
	if ( $result2->num_rows > 0 ) {
		foreach ( $result2 as $row ) {
		$BidderID=($row["ID"]);
		$insertSQL=true;
		}
	}


    
$sql3="SELECT * FROM `crop` WHERE ID='$cropID'";
$result3=$con->query($sql3);
    if($result3->num_rows>0){

    	foreach($result3 as $row){
			$email=$row["email"];
			$crop= $row["name"];
		}
	}
echo $email;
echo $crop;

if($insertSQL==true){
	$sql="UPDATE `bidder` SET   `biddingTime`='$nowtime',`price`='$price' , `email`='$email' WHERE `ID`='$BidderID'";
	$subject="update bidding price";
}else{
	 $sql="INSERT INTO `bidder`(  `userID`, `cropID`, `biddingTime`, `price` ,`email`) VALUES ( '$userid','$cropID','$nowtime','$price','$email')";
	$subject="Bidding a $crop";
	}
$to=$_SESSION["useremail"];
$content="your bidding price is ₹".$price.".  Please stay with us to know your bidding result.<br> Thank you.";
$contentF="".$to." bid on your crop-".$crop.", ₹".$price.".  Please stay with us to know your bidding result.<br> Thank you.";

if($con->query($sql)){
	
		sendmail($to,$subject,$content);
		sendmail($email,$subject,$contentF);
	
		$_SESSION["bidmsg"]="Bidding successfully done";
		header("location:cropdetail.php?id=$cropID");
	}else{
		echo("error");
	}

//notification
	$sql5="INSERT INTO `notification`(  `cropID`, `userID`, `role`) VALUES ( '$cropID','$userid',0)";
	$con->query($sql5);
}







//Showing top bid in crop details page
 if(isset($_GET["VID"])){
	 $cropID=($_GET["VID"]);
	 $sql4="SELECT MAX(`price`) FROM `bidder` WHERE `cropID`=$cropID";
						$result4 = $con->query( $sql4 );
							if ( $result4->num_rows > 0 ) {
								foreach ( $result4 as $row ) {
									$topBid=$row["MAX(`price`)"];
									$_SESSION["topbid"]=$topBid;
									if(empty($topBid)){
										echo("NO Bidding Yet");
									}else{
										echo($topBid);
									}
								}
								 
							}
 }
							
						
							
						 






     
                                  









 ?>