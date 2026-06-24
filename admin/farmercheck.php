 

  <?php
//connect DB link
include("../dbCon.php");
		$con=connection();
	 if (session_status() == PHP_SESSION_NONE) {
    session_start();
	}
//checking user 
	$check=false;
		$sql="SELECT * FROM farmer where admin =0";
		$result = $con->query( $sql );
		if ( $result->num_rows > 0 ) {
			foreach ( $result as $row ) {
		 
	?>
      <tr>
        <td><?=$row["name"]?></td>
        <td><?=$row["email"]?></td>
        <td><?=$row["phone"]?></td>
        <td><?=$row["address"]?></td>
        <td><?=$row["state"]?></td>
        <td><?=$row["pincode"]?></td>
       
         
        <!-- <td><?php
			if($row["active"]==1){
				echo("Block");
				$check=true;
			}else{
				echo("Unblock");
				$check=false;
			}
			?></td> -->
    <!-- control user -->
	<td>
                <span>
                    <?php if ($check == true) { ?>
                        <button class="btn btn-danger" data-toggle="tooltip" title="Deactivate Item" onClick="block(<?= $row["ID"] ?>)">
                            Unblock
                        </button>
                    <?php } else { ?>
                        <button class="btn btn-success" data-toggle="tooltip" title="Activate Item" onClick="unblock(<?= $row["ID"] ?>)">
                            Block
                        </button>
                    <?php } ?>
                </span>
            </td>
      </tr>
     <?php }
		} ?>
 