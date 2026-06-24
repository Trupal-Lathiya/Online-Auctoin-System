<?php include("../fheader.php");
	if(isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"]==false){
	?>
<script>
	alert("Please login first...");
	location.href="<?=$_SESSION["directory"]?>login.php";
</script>
	<?php
}
?>

<?php
    $userid=$_SESSION["userid"];
    $sql="SELECT * FROM `farmer` WHERE `admin`=0 AND `ID`=$userid";
    $result=$con->query($sql);
    if($result->num_rows>0){
    	foreach($result as $row){
    		$email=$row["email"];
    		$name=$row["name"];
            $address=$row["address"];
            $state=$row["state"];
            $pincode=$row["pincode"];
    		$phone=$row["phone"];
    		//echo($email);
    	}
    }
	


?>


<div class="container" style="margin-top: 100px; margin-bottom: 100px; width: 100%; padding: 20px;">
   <?php if(isset($_SESSION["ok"])){
	echo($_SESSION["ok"]);
	unset($_SESSION["ok"]);
} ?>
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="container">
            <div class="row my-2">

                  <form action="fprofileChecker.php?id=<?=$userid?>&&img=0" method="post" >
                    <div class="col-lg-8 order-lg-2">
                        <ul class="nav nav-tabs">
<h2>Account</h2>                            

                            
                        </ul>
                        <div class="tab-content py-4">
                            <div class="tab-pane active" id="profile">
                                
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label form-control-label">Name</label>
                                    <div class="col-lg-9">
                                        <input name="name" class="form-control" type="text" value="<?=$name?>">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label form-control-label">Username</label>
                                    <div class="col-lg-9">
                                        <input name="email" class="form-control" type="text" value="<?=$email?>">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label form-control-label">Address</label>
                                    <div class="col-lg-9">
                                        <input name="address" class="form-control" type="text" value="<?=$address?>"  >
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label form-control-label">State</label>
                                    <div class="col-lg-9">
                                        <input name="state" class="form-control" type="text" value="<?=$state?>"  >
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label form-control-label">PinCode</label>
                                    <div class="col-lg-9">
                                        <input name="pincode" class="form-control" type="text" value="<?=$pincode?>"  >
                                    </div>
                                </div>
                                
                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label form-control-label">phone</label>
                                    <div class="col-lg-9">
                                        <input class="form-control" type="number" value="<?=$phone?>" name="phone">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label form-control-label"></label>
                                    <div class="col-lg-9">
                                        <input type="reset" class="btn btn-secondary" value="Cancel">
                                        <input type="submit" class="btn btn-primary" value="Save Changes" name="Submit">
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>

                </form>

                
                <form action="fprofileChecker.php?id=<?=$userid?>&&img=2" method="post" >
                    <div class="col-lg-8 order-lg-2">
                        <ul class="nav nav-tabs">
                            <li class="nav-item active">
                                <a href="" data-target="#password" data-toggle="tab" class="nav-link active">Change Password</a>
                            </li>

                            
                        </ul>
                        <div class="tab-content py-4">
                            <div class="tab-pane active" id="password">
                                
                              
                            <div class="form-group row">
                                    <label class="col-lg-3 col-form-label form-control-label"> Change Password</label>
                                    <div class="col-lg-9">
                                        <input class="form-control" type="password" value="" name="pass">
                                    </div>
                                </div> 
                                  <div class="form-group row">
                                    <label class="col-lg-3 col-form-label form-control-label"> Repeat Password</label>
                                    <div class="col-lg-9">
                                        <input class="form-control" type="password" value="" name="repeatpass">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label class="col-lg-3 col-form-label form-control-label"></label>
                                    <div class="col-lg-9">
                                        <input type="reset" class="btn btn-secondary" value="Cancel">
                                        <input type="submit" class="btn btn-primary" value="Save Changes" name="Submit">
                                    </div>
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </form>
            
            </div>
        </div>
    </div>
</div>


 <!-- Footer Section -->
 <?php

 include( "../footer.php" );
 ?>
 <!-- Footer Section /- -->