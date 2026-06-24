<?php 
    include("../fheader.php");
    if(isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == false) {
?>
    <script>
        alert("Please login first...");
        location.href="<?= $_SESSION["directory"] ?>home.php";
    </script>
<?php
    }
?>
<?php
    $userid = $_SESSION["userid"];
    $sql = "SELECT * FROM `farmer` WHERE `admin` = 0 AND `ID` = $userid";
    $result = $con->query($sql);
    if($result->num_rows > 0) {
        foreach($result as $row) {
            $email = $row["email"];
        }
    }
?>

<div class="container mt-5">
    <h2>TOP BIDDERS</h2>
    <table id="status" class="table table-striped">
        <thead>
            <tr style="text-align-last: center;">
                <th>Bidder Name</th>
                <th>Bidder Username</th>
                <th>Crop Name</th>
                <th>Bidding End Date</th>
                <th>Base Price</th>
                <th>Top Bid Price</th>
                <th>Bid Time</th>
        </thead>
        <tbody style="text-align-last: center;">
        <?php
            $Sql = "SELECT user.ID, user.name as userName, user.email as uemail, crop.ID as VID, crop.name, crop.EndDate, crop.image, crop.price, bidder.price as bidprice, bidder.biddingTime as biddingTime, bidder.email FROM bidder INNER JOIN crop ON bidder.cropID=crop.ID INNER JOIN user ON bidder.userID=user.ID WHERE (bidder.cropID, bidder.price) IN (SELECT bidder.cropID, MAX(bidder.price) FROM bidder GROUP BY bidder.cropID) AND status=1 ORDER BY `bidder`.`price` DESC";

            $result1 = $con->query($Sql);
            if($result1->num_rows > 0) {
                foreach($result1 as $row) {
                    if($row["email"] == $email) {
        ?>
                        <tr>
                            <td><?= $row["userName"] ?></td>
                            <td><?= $row["uemail"] ?></td>
                            <td style="cursor:pointer; color:#00008B; text-decoration:none;" onclick="location.href='cropdetail.php?id=<?= $row['VID'] ?>'"><?= $row["name"] ?></td>
                            <td><?= $row["EndDate"] ?></td>
                            <td><?= $row["price"] ?></td>
                            <td><?= $row["bidprice"] ?></td>
                            <td><?= $row["biddingTime"] ?></td>
                        </tr>
        <?php 
                    } 
                } 
            } 
        ?>
        </tbody>
    </table>
</div>

<?php include("../footer.php"); ?>