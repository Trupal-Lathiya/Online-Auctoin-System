<?php
include("../dbCon.php");
$con = connection();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$check = false;
$sql = "SELECT * FROM `crop`";
$result = $con->query($sql);
if ($result->num_rows > 0) {
    foreach ($result as $row) {
?>

        <tr>
            <td style="cursor:pointer; color:#00008B; text-decoration:none;" onclick="location.href='../customer/cropdetail.php?id=<?php echo $row['ID'] ?>'"><?= $row["name"] ?></td>
            <td><?= $row["type"] ?></td>
            <td><?= $row["price"] ?></td>
            <td><?= $row["startDate"] ?></td>
            <td>
                <?php
                date_default_timezone_set("Asia/Kolkata");
                $nowDate = date("Y-m-d");
                $endDate = $row["EndDate"];
                if ($nowDate > $endDate) {
                ?>
                    <span style="background-color:"><?= $endDate ?></span>
                <?php
                } else {
                    echo ($endDate);
                }
                ?>
            </td>
            <td><img style="max-height: 140px; max-width: 140px;" alt="<?= $row["image"] ?>" src="<?= $_SESSION["directory"] ?>img/crop/<?= $row["image"] ?>"></td>
            <td>
                <?php
                if ($row["status"] == 1) {
                    echo ("Active");
                    $check = true;
                } else {
                    echo ("Deactive");
                    $check = false;
                }
                ?>
            </td>

            <td>
                <span>
                    <?php if ($check == true) { ?>
                        <button class="btn btn-danger" data-toggle="tooltip" title="Deactivate Item" onClick="remove(<?= $row["ID"] ?>)">
                            Deactivate
                        </button>
                    <?php } else { ?>
                        <button class="btn btn-success" data-toggle="tooltip" title="Activate Item" onClick="active(<?= $row["ID"] ?>)">
                            Activate
                        </button>
                    <?php } ?>
                </span>
            </td>

        </tr>
<?php
    }
}
?>
