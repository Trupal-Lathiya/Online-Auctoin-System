<?php
include("../dbCon.php");
$con = connection();
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$check = false;
$sql = "SELECT * FROM user where admin = 0";
$result = $con->query($sql);
if ($result->num_rows > 0) {
    foreach ($result as $row) {
?>
        <tr>
            <td><?= $row["name"] ?></td>
            <td><?= $row["email"] ?></td>
            <td><?= $row["phone"] ?></td>
            <td><?= $row["address"] ?></td>

            <?php
            if ($row["active"] == 1) {
                echo ("Block");
                $check = true;
            } else {
                echo ("Unblock");
                $check = false;
            }
            ?>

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
<?php
    }
}
?>
