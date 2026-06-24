<?php 
// include header file and checking authenticity
 include("../header.php");
	if((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"]==false) || (isset($_SESSION["role"]) && $_SESSION["role"]!="1")){
	?>
<script>
	//alert("Please login first...");
	location.href="<?=$_SESSION["directory"]?>index.php";
</script>
	<?php
}
?>

<!-- main content -->
<div class="container mainbody" >
  <center>
  <h1>Farmer list</h1>
</center>      
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Name</th>
        <th>Username</th>
        <th>Phone</th>
        <th>Address</th>
		<th>State</th>
		<th>Pincode</th>
        <th>Action</th>
         
      </tr>
    </thead>
    <tbody id="tableBody">
      
    </tbody>
  </table>
</div>
<!-- include footer-->
<?php include("../footer.php"); ?>

<!-- javascript functions -->
<script>
setInterval(function(){$.get('farmerCheck.php',function(data){
						$("#tableBody").html(data);
					});},1000);
	
	function block(id){
				var r=confirm("do you want to unblock?");
				if(r==true){
					   
					$.get('farmerStatus.php',{ID:id},function(data){
						alert(data);
					});
				}
			}
	function unblock(id){
				var r=confirm("do you want to block?");
				if(r==true){
					   
					$.get('farmerStatus.php',{ActiveID:id},function(data){
						alert(data);
					});
				}
			}
</script>