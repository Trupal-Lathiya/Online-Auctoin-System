<?php
include("../header.php");
if (isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == false) {
    ?>
    <script>
        location.href="<?= $_SESSION["directory"] ?>index.php";
    </script>
    <?php
}
?>

<div class="container">
    <h2>My Bidding List</h2>
    <table class="table table-hover">
        <thead>
        <tr style="text-align-last: center;">
            <th>Crop Name</th>
            <th>Farmer Username</th>
            <th>Bidding End Date</th>
            <th>Base Price</th>
            <th>My Bid Price</th>
            <th>Bidding Time</th>
            <th>Status</th>
        </tr>
        </thead>
        <tbody id="myBid" style="text-align-last: center;">
        <?php
        $con = connection();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        date_default_timezone_set("Asia/Kolkata");
        $today = date("Y-m-d");

        $query = "SELECT email FROM user WHERE ID = '" . $_SESSION['userid'] . "'";
        $result2 = $con->query($query);
        if ($result2->num_rows > 0) {
            foreach ($result2 as $row) {
                $uemail = $row['email'];
            }
        }

        $userID = $_SESSION["userid"];
        $sql = "SELECT crop.ID as VID,crop.name,crop.email,crop.EndDate,crop.image,crop.price as `baseprice`, crop.status , bidder.biddingTime,MAX(bidder.price) as `bidprice`, bidder.confirmbid FROM `bidder` INNER JOIN crop ON crop.ID=bidder.cropID INNER JOIN user ON bidder.userID=user.ID WHERE user.ID='$userID' GROUP BY bidder.cropID ORDER BY `bidder`.`biddingTime` DESC";
        $result = $con->query($sql);
        if ($result->num_rows > 0) {
            foreach ($result as $row) {
                $active = '';
                $current_timestamp = strtotime(date("Y-m-d H:i:s") . '- 10 second');
                $current_timestamp = date('Y-m-d H:i:s', $current_timestamp);

                $enddate = $row["EndDate"];
                $bidprice = $row["bidprice"];
                $cropID = $row["VID"];
                $confirmbid = $row["confirmbid"];
                $status = $row["status"];
                ?>
                <tr style="text-align: center;">
                    <td style="cursor:pointer; color:#00008B; text-decoration:none;"
                        onclick="location.href='cropdetail.php?id=<?php echo $cropID ?>'"><?= $row["name"] ?></td>
                    <td><?= $row["email"] ?></td>

                    <td><?= $row["EndDate"] ?></td>
                    <td><?= $row["baseprice"] ?></td>
                    <td><?= $row["bidprice"] ?></td>
                    <td> <?= $row["biddingTime"] ?></td>
                    <td> <?php
                        $sql2 = "SELECT MAX(price) as 'topbidprice' FROM `bidder` WHERE cropID='$cropID'";
                        $result2 = $con->query($sql2);
                        if ($result2->num_rows > 0) {
                            foreach ($result2 as $row2) {
                                $topbidPrice = $row2["topbidprice"];
                            }
                        }
                        if ($today >= $enddate) {
                            if ($topbidPrice > $bidprice) {
                                echo ("Lose");
                            } elseif ($status == 0) {
                                echo ("Bidding closed by authority");
                            } else { ?> <a
                                    href="<?=$_SESSION["directory"]?>customer/winner.php?id=<?=$cropID?>"><?php echo ("Win");
                                    if ($confirmbid == 1) {
                                        echo ("(Confirmed)");
                                    } ?></a> <?php }
                        } elseif ($status == 0) {
                            echo ("Bidding closed by authority");
                        } else {
                            echo ("Bid in Progress");
                        } ?></td>
                </tr>
            <?php }
        } else {
            echo("......NO BIDDING DATA.......");
        }
        ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<?php
include("../footer.php");
?>
