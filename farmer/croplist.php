<?php
include("../fheader.php");

if ((isset($_SESSION["isLogedIn"]) && $_SESSION["isLogedIn"] == false) || (isset($_SESSION["role"]) && $_SESSION["role"] != "0")) {
    ?>
    <script>
        location.href="<?=$_SESSION["directory"]?>home.php";
    </script>
<?php
}
?>

<div class="container" style="margin-bottom: 150px; margin-top: 30px;">
    <h2>Crop List</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Name</th>
                <th>Type</th>
                <th>Base Price</th>
                <th>Start Date</th>
                <th>End Date</th>
                <!-- <th>Status</th> -->
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="tableBody">
            <?php
            $con = connection();
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
            $check = false;
            $email = $_SESSION["useremail"];
            $sql = "SELECT * FROM `crop` where `email`='$email' ORDER BY id DESC";
            $result = $con->query($sql);
            if ($result->num_rows > 0) {
                foreach ($result as $row) {
            ?>
                    <tr>
                        <td style="cursor:pointer; color:#00008B; text-decoration:none;" onclick="location.href='cropdetail.php?id=<?php echo $row['ID'] ?>'"><?=$row["name"]?></td>
                        <td><?=$row["type"]?></td>
                        <td><?=$row["price"]?></td>
                        <td><?=$row["startDate"]?></td>
                        <td>
                            <?php
                            date_default_timezone_set("Asia/Kolkata");
                            $nowDate = date("Y-m-d");
                            $enddate = $row["EndDate"];
                            if ($nowDate > $enddate) {
                            ?>
                                <span style="background-color: #BF585A"><?=$enddate?></span>
                            <?php
                            } else {
                                echo ($enddate);
                            }
                            ?>
                        </td>
                        <!-- <td>
                            <?php
                            if ($row["status"] == 0) {
                                echo ("Active");
                                $check = true;
                            } else {
                                echo ("Deactive");
                                $check = false;
                            }
                            ?>
                        </td> -->
                        <td>
                            <span><a href="Addcropdetail.php?id=<?=$row["ID"]?>" data-toggle="tooltip" title="Update Details"><h7>Update Details</h7></a></span>
                        </td>
                    </tr>
            <?php
                }
            }
            ?>
        </tbody>
    </table>
</div>

<?php
include("../footer.php");
?>


